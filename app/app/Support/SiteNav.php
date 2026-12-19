<?php

namespace App\Support;

use App\Models\Setting;

/** Header menu: built-in sections plus external links, ordered and toggled from the admin (setting `nav_items`, JSON). */
final class SiteNav
{
    /** @var array<string, array{route: string, active: list<string>, label: string, name: string}> */
    public const SECTIONS = [
        'home' => ['route' => 'home', 'active' => ['home'], 'label' => 'INICIO', 'name' => 'Inicio'],
        'rituals' => ['route' => 'rituales.index', 'active' => ['rituales.*'], 'label' => 'RITUALES', 'name' => 'Rituales'],
        'concerts' => ['route' => 'conciertos.index', 'active' => ['conciertos.*'], 'label' => 'CONCIERTOS', 'name' => 'Conciertos'],
        'community' => ['route' => 'comunidad', 'active' => ['comunidad', 'tiendas.*'], 'label' => 'COMUNIDAD', 'name' => 'Comunidad'],
        'wall' => ['route' => 'muro', 'active' => ['muro'], 'label' => 'MURO', 'name' => 'Muro'],
        'fairs' => ['route' => 'ferias', 'active' => ['ferias'], 'label' => 'FERIAS', 'name' => 'Ferias'],
        'join' => ['route' => 'sumate', 'active' => ['sumate'], 'label' => 'SÚMATE', 'name' => 'Súmate'],
    ];

    /** Menu as stored by the admin, or the default one. @return list<array{type: string, section: ?string, label: string, url: ?string, visible: bool}> */
    public static function configured(): array
    {
        $decoded = json_decode((string) Setting::get('nav_items'), true);

        if (! is_array($decoded) || $decoded === []) {
            return self::defaults();
        }

        return array_values(array_filter(array_map(self::normalize(...), $decoded)));
    }

    /** @return list<array{type: string, section: ?string, label: string, url: ?string, visible: bool}> */
    public static function defaults(): array
    {
        return array_map(
            fn (string $key) => ['type' => 'section', 'section' => $key, 'label' => self::SECTIONS[$key]['label'], 'url' => null, 'visible' => true],
            array_keys(self::SECTIONS),
        );
    }

    /** Visible items ready for the header. @return list<array{label: string, href: string, active: bool, external: bool}> */
    public static function items(): array
    {
        $items = [];

        foreach (self::configured() as $item) {
            if (! $item['visible']) {
                continue;
            }

            if ($item['type'] === 'link') {
                $items[] = ['label' => $item['label'], 'href' => $item['url'], 'active' => false, 'external' => true];

                continue;
            }

            $section = self::SECTIONS[$item['section']];
            $items[] = [
                'label' => $item['label'] !== '' ? $item['label'] : $section['label'],
                'href' => route($section['route']),
                'active' => request()->routeIs(...$section['active']),
                'external' => false,
            ];
        }

        return $items;
    }

    /** @param array<string, mixed> $item */
    private static function normalize(mixed $item): ?array
    {
        if (! is_array($item)) {
            return null;
        }

        $type = ($item['type'] ?? 'section') === 'link' ? 'link' : 'section';
        $label = trim((string) ($item['label'] ?? ''));
        $url = trim((string) ($item['url'] ?? ''));
        $section = (string) ($item['section'] ?? '');

        if ($type === 'section' && ! isset(self::SECTIONS[$section])) {
            return null;
        }

        if ($type === 'link' && ($label === '' || ! preg_match('#^(https?://|mailto:)#i', $url))) {
            return null;
        }

        return [
            'type' => $type,
            'section' => $type === 'section' ? $section : null,
            'label' => $label,
            'url' => $type === 'link' ? $url : null,
            'visible' => filter_var($item['visible'] ?? true, FILTER_VALIDATE_BOOL),
        ];
    }
}
