<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use App\Models\Booking;
use App\Models\Package;
use App\Support\Faq;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $eglise = config('eglise');

        return view('pages.home', [
            'sermons' => collect($eglise['predications'])->sortByDesc('date')->take(3)->values(),
            'evenements' => collect($eglise['evenements'])->sortBy('date')->take(3)->values(),
            'actualites' => Actualite::query()->published()->latest('published_at')->take(3)->get(),
            'faq' => collect($eglise['faq'])->flatten(1)->take(5)->values()->all(),
        ]);
    }

    public function concept(): View
    {
        return view('pages.concept');
    }

    public function churches(): View
    {
        return view('pages.nos-eglises');
    }

    public function ministeres(): View
    {
        return view('pages.ministeres');
    }

    public function ministere(string $slug): View
    {
        $ministeres = collect(config('eglise.ministeres'));
        $ministere = $ministeres->firstWhere('slug', $slug);

        abort_if(! $ministere, 404);

        return view('pages.ministere', [
            'ministere' => $ministere,
            'autres' => $ministeres->reject(fn (array $m): bool => $m['slug'] === $slug)->take(3)->values(),
        ]);
    }

    public function groupes(): View
    {
        return view('pages.groupes');
    }

    public function formations(): View
    {
        return view('pages.formations');
    }

    public function temoignages(): View
    {
        return view('pages.temoignages');
    }

    public function servir(): View
    {
        return view('pages.servir');
    }

    public function signalement(): View
    {
        return view('pages.signalement');
    }

    public function actualites(): View
    {
        $actualites = Actualite::query()->published()->latest('published_at')->get();

        return view('pages.actualites', [
            'actualites' => $actualites,
            'featured' => $actualites->first(),
        ]);
    }

    public function actualite(Actualite $actualite): View
    {
        abort_unless($actualite->isVisible(), 404);

        return view('pages.actualite', [
            'actualite' => $actualite,
            'autres' => Actualite::query()->published()->whereKeyNot($actualite->getKey())->latest('published_at')->take(3)->get(),
        ]);
    }

    public function sermons(): View
    {
        $sermons = collect(config('eglise.predications'))->sortByDesc('date')->values();

        return view('pages.predications', [
            'sermons' => $sermons,
            'featured' => $sermons->first(),
        ]);
    }

    public function medias(): View
    {
        $sermons = collect(config('eglise.predications'))->sortByDesc('date')->take(3)->values();

        return view('pages.medias', ['sermons' => $sermons]);
    }

    public function giving(): View
    {
        return view('pages.dons');
    }

    public function pricing(): View
    {
        return view('pages.pricing', [
            'packagesByMode' => $this->packagesByMode(Package::query()->active()->get()),
            'faq' => Faq::items('inscriptions'),
            'evenements' => collect(config('eglise.evenements'))->sortBy('date')->values(),
        ]);
    }

    /**
     * Formules proposées pour chaque mode ; avec une limite, celles propres au mode passent en premier.
     *
     * @param  Collection<int, Package>  $packages
     * @return array<string, Collection<int, Package>>
     */
    private function packagesByMode(Collection $packages, ?int $limit = null): array
    {
        $byMode = [];

        foreach (['distance', 'presentiel'] as $mode) {
            $list = $packages
                ->filter(fn (Package $package): bool => in_array($mode, $package->modes ?? [], true))
                ->sortBy(fn (Package $package): array => [$limit && count($package->modes ?? []) === 1 ? 0 : 1, $package->sort_order])
                ->values();

            $byMode[$mode] = $limit ? $list->take($limit) : $list;
        }

        return $byMode;
    }

    public function faq(): View
    {
        return view('pages.faq', ['groups' => Faq::grouped()]);
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    /** Test caméra / micro / débit ; enregistré sur l'inscription si la clé est fournie. */
    public function connectionTest(Request $request): View
    {
        $booking = null;
        if ($request->filled('reservation')) {
            $candidate = Booking::query()->where('reference', strtoupper((string) $request->query('reservation')))->first();
            $user = $request->user();
            if ($candidate && (($user && ($user->id === $candidate->user_id || $user->isStaff())) || $candidate->canBeViewedWithKey($request->query('cle')))) {
                $booking = $candidate;
            }
        }

        return view('pages.connection-test', ['booking' => $booking, 'key' => $booking ? $request->query('cle') : null]);
    }
}
