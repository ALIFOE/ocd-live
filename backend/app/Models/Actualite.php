<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Actualité / nouvelle publiée sur le site (administrable dans Filament).
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $category
 * @property string|null $excerpt
 * @property string $body
 * @property string|null $cover_image
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property bool $is_featured
 * @property bool $is_published
 */
class Actualite extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'excerpt', 'body', 'cover_image',
        'published_at', 'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Actualités publiées et dont la date de publication est passée. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function isVisible(): bool
    {
        return $this->is_published && ($this->published_at === null || $this->published_at->isPast());
    }

    /** URL de l'image de couverture (fichier téléversé ou image du thème). */
    public function coverUrl(): string
    {
        $path = trim((string) $this->cover_image);

        if ($path === '') {
            return asset('assets/img/blog/blog-2-1.jpg');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, ['assets/', 'images/', '/'])) {
            return asset(ltrim($path, '/'));
        }

        return Storage::disk('public')->url($path);
    }

    /** Contenu mis en forme simplement (paragraphes, listes, emphase, citations). */
    public function bodyHtml(): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", trim($this->body));
        $blocks = preg_split('/\n{2,}/', $text) ?: [];
        $html = '';

        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }

            $lines = array_values(array_filter(array_map('trim', explode("\n", $block)), fn ($l) => $l !== ''));

            if ($lines === []) {
                continue;
            }

            $isList = collect($lines)->every(fn ($l) => Str::startsWith($l, ['- ', '* ', '• ']));
            if ($isList) {
                $html .= '<ul>';
                foreach ($lines as $line) {
                    $html .= '<li>'.$this->inline(mb_substr($line, 2)).'</li>';
                }
                $html .= '</ul>';

                continue;
            }

            if (Str::startsWith($block, '> ')) {
                $quote = trim(implode(' ', array_map(fn ($l) => ltrim($l, '> '), $lines)));
                $html .= '<blockquote><p>'.$this->inline($quote).'</p></blockquote>';

                continue;
            }

            $html .= '<p>'.$this->inline(implode("\n", $lines), true).'</p>';
        }

        return $html;
    }

    private function inline(string $text, bool $nl2br = false): string
    {
        $safe = e($text);
        $safe = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $safe) ?? $safe;
        $safe = preg_replace('/\*(.+?)\*/su', '<em>$1</em>', $safe) ?? $safe;

        return $nl2br ? nl2br($safe) : $safe;
    }

    public function readingTime(): int
    {
        $words = str_word_count(strip_tags($this->body), 0, 'àâäçéèêëîïôöùûüÿœÀÂÄÇÉÈÊËÎÏÔÖÙÛÜŸŒ');

        return max(1, (int) ceil($words / 200));
    }

    public function formattedDate(): string
    {
        return ($this->published_at ?? $this->created_at)?->copy()->locale('fr')->translatedFormat('j F Y') ?? '';
    }
}
