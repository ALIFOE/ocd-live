<?php

namespace Tests\Feature;

use App\Models\Actualite;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_render(): void
    {
        $urls = [
            '/', '/notre-eglise', '/nos-eglises', '/ministeres', '/ministeres/jeunesse-shalom',
            '/groupes-de-maison', '/formations', '/temoignages', '/servir', '/signalement',
            '/actualites', '/medias', '/evenements', '/predications', '/dons', '/faq', '/contact',
            '/inscription', '/connexion', '/conditions-generales', '/confidentialite', '/test-connexion',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/ministeres/inexistant')->assertNotFound();
    }

    public function test_actualites_are_listed_on_index_home_and_detail(): void
    {
        $actu = Actualite::query()->where('slug', 'culte-de-reconnaissance-et-baptemes')->firstOrFail();

        $this->get('/actualites')
            ->assertOk()
            ->assertSeeText($actu->title)
            ->assertSeeText($actu->category);

        $this->get('/')
            ->assertOk()
            ->assertSeeText($actu->title)
            ->assertSeeText('À la une');

        $this->get('/actualites/'.$actu->slug)
            ->assertOk()
            ->assertSeeText($actu->title)
            ->assertSeeText('actions de grâce');
    }

    public function test_unpublished_or_future_actualites_are_not_public(): void
    {
        $draft = Actualite::create([
            'title' => 'Brouillon interne', 'slug' => 'brouillon-interne', 'body' => 'Contenu brouillon',
            'published_at' => now()->subDay(), 'is_published' => false,
        ]);
        $future = Actualite::create([
            'title' => 'Annonce à venir', 'slug' => 'annonce-a-venir', 'body' => 'Contenu futur',
            'published_at' => now()->addDay(), 'is_published' => true,
        ]);

        $this->get('/actualites/'.$draft->slug)->assertNotFound();
        $this->get('/actualites/'.$future->slug)->assertNotFound();

        $this->get('/actualites')
            ->assertOk()
            ->assertDontSeeText($draft->title)
            ->assertDontSeeText($future->title);
    }

    public function test_actualite_body_is_escaped_and_formatted(): void
    {
        $actu = Actualite::create([
            'title' => 'Sécurité', 'slug' => 'securite', 'body' => "Premier paragraphe **en gras**.\n\n- Point un\n- Point deux\n\n<script>alert(1)</script>",
            'published_at' => now()->subHour(), 'is_published' => true,
        ]);

        $html = $actu->bodyHtml();

        $this->assertStringContainsString('<strong>en gras</strong>', $html);
        $this->assertStringContainsString('<ul><li>Point un</li><li>Point deux</li></ul>', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function test_admin_can_manage_actualites(): void
    {
        $admin = User::factory()->create(['role' => \App\Enums\UserRole::Admin]);

        $this->actingAs($admin)->get('/admin/actualites')->assertOk()->assertSeeText('Actualités');
        $this->actingAs($admin)->get('/admin/actualites/create')->assertOk();
    }
}
