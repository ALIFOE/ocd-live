<?php

namespace App\Support;

/** Questions fréquentes de l'Église Baptiste SHALOM (config/eglise.php). */
final class Faq
{
    private const LABELS = [
        'cultes' => 'Cultes & horaires',
        'vie' => 'Vie d’église',
        'inscriptions' => 'Événements & inscriptions',
        'dons' => 'Dons',
    ];

    /** @return list<array{group: string, q: string, a: string}> */
    public static function all(): array
    {
        $items = [];

        foreach (config('eglise.faq', []) as $group => $entries) {
            foreach ($entries as $entry) {
                $items[] = ['group' => $group, 'q' => $entry['q'], 'a' => $entry['a']];
            }
        }

        return $items;
    }

    public static function items(?string $group = null): array
    {
        return array_values(array_filter(self::all(), fn ($i) => $group === null || $i['group'] === $group));
    }

    public static function grouped(): array
    {
        $groups = [];

        foreach (self::LABELS as $key => $label) {
            $items = self::items($key);
            if ($items !== []) {
                $groups[] = ['key' => $key, 'label' => $label, 'items' => $items];
            }
        }

        return $groups;
    }
}
