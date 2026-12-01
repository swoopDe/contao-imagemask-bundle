<?php

namespace swoopde\ContaoImageMaskBundle\Brush;

/**
 * Liefert die mitgelieferten Brushes (Masken als SVG, PNG oder WebP) aus Resources/public/brushes.
 *
 * Contao verlinkt Resources/public bei composer install/update automatisch nach
 * public/bundles/contaoimagemask, die Dateien sind also unter PUBLIC_PATH erreichbar.
 *
 * Unterstützte Ablage:
 *   {größe}/{gruppe}/{name}-{gruppe}-{größe}.webp   z. B. 1024/black/brush-01-black-1024.webp
 *   {größe}/{gruppe}/{name}.webp                    z. B. 1024/black/brush-01.webp
 *   {gruppe}/{name}.svg                             z. B. black/brush-01.svg (ohne Größen)
 *
 * Alle Größen eines Brushes werden zu einem Brush mit mehreren Varianten zusammengefasst.
 * Gespeichert wird der Pfad der gewählten Variante relativ zum Brush-Ordner.
 *
 * Optionale Datei brushes.json legt Reihenfolge und Namen fest (Schlüssel: gruppe/name):
 * { "black/brush-01": { "de": "Schwarz 01", "en": "Black 01" } }
 * Mit "newRow": true beginnt der Brush im Backend eine neue Zeile.
 */
final class BrushRegistry
{
    public const PUBLIC_PATH = 'bundles/contaoimagemask/brushes';

    /** Erlaubte Dateiendungen (Masken brauchen Transparenz, daher kein JPG). */
    public const EXTENSIONS = ['svg', 'png', 'webp'];

    /** Bis zu zwei Ordnerebenen, keine Pfadangaben wie ../ */
    public const PATH_PATTERN = '/^(?:[A-Za-z0-9][A-Za-z0-9_-]*\/){0,2}[A-Za-z0-9][A-Za-z0-9._-]*\.(?:svg|png|webp)$/i';

    /**
     * @return array<string, array{label: string, group: string, newRow: bool, variants: array<string, string>}>
     *         Schlüssel "gruppe/name" => Brush; variants: Größe ("" = ohne) => Pfad, aufsteigend
     */
    public static function all(string $language = 'en'): array
    {
        $found = [];

        foreach (self::scan() as $path) {
            [$key, $group, $size] = self::parse($path);
            $found[$key]['group'] = $group;
            $found[$key]['variants'][$size] = $path;
        }

        foreach ($found as &$brush) {
            uksort($brush['variants'], static function ($a, $b): int {
                return (int) $a <=> (int) $b;
            });
        }
        unset($brush);

        $keys = array_keys($found);
        natcasesort($keys);

        $meta = self::readMeta();
        $order = array_merge(
            array_values(array_intersect(array_keys($meta), $keys)), // Reihenfolge aus brushes.json
            array_values(array_diff($keys, array_keys($meta)))        // danach alle übrigen
        );

        $brushes = [];

        foreach ($order as $key) {
            $labels = isset($meta[$key]) && \is_array($meta[$key]) ? $meta[$key] : [];
            $brushes[$key] = [
                'label' => self::labelFor($key, $labels, $language),
                'group' => $found[$key]['group'],
                'newRow' => !empty($labels['newRow']),
                'variants' => $found[$key]['variants'],
            ];
        }

        return $brushes;
    }

    /**
     * @return array<string, array<string, array{label: string, group: string, variants: array<string, string>}>>
     */
    public static function grouped(string $language = 'en'): array
    {
        $groups = [];

        foreach (self::all($language) as $key => $brush) {
            $groups[$brush['group']][$key] = $brush;
        }

        return $groups;
    }

    /**
     * Zerlegt einen Pfad in [Brush-Schlüssel, Gruppe, Größe].
     *
     * @return array{0: string, 1: string, 2: string}
     */
    public static function parse(string $path): array
    {
        $ext = '\.(?:svg|png|webp)$/i';

        // 1024/black/brush-01-black-1024.webp
        if (preg_match('/^(\d+)\/([^\/]+)\/(.+?)-\2-\1' . $ext, $path, $m)) {
            return [$m[2] . '/' . $m[3], $m[2], $m[1]];
        }

        // 1024/black/brush-01.webp
        if (preg_match('/^(\d+)\/([^\/]+)\/(.+)' . $ext, $path, $m)) {
            return [$m[2] . '/' . $m[3], $m[2], $m[1]];
        }

        // black/brush-01.svg
        if (preg_match('/^([^\/]+)\/(.+)' . $ext, $path, $m)) {
            return [$m[1] . '/' . $m[2], $m[1], ''];
        }

        // brush-01.svg
        return [preg_replace('/' . $ext, '', $path), '', ''];
    }

    public static function exists(string $path): bool
    {
        return 1 === preg_match(self::PATH_PATTERN, $path)
            && is_file(self::getDirectory() . '/' . $path);
    }

    public static function getDirectory(): string
    {
        return \dirname(__DIR__) . '/Resources/public/brushes';
    }

    public static function getPublicPath(string $path): string
    {
        return self::PUBLIC_PATH . '/' . $path;
    }

    /**
     * Alle gültigen Brush-Dateien bis zu zwei Ordnerebenen tief.
     *
     * @return list<string>
     */
    private static function scan(string $sub = '', int $depth = 0): array
    {
        $dir = self::getDirectory() . ('' === $sub ? '' : '/' . $sub);
        $paths = [];

        foreach (scandir($dir) ?: [] as $entry) {
            if ('.' === $entry[0]) {
                continue;
            }

            $path = '' === $sub ? $entry : $sub . '/' . $entry;

            if (is_dir($dir . '/' . $entry)) {
                if ($depth < 2) {
                    $paths = array_merge($paths, self::scan($path, $depth + 1));
                }
            } elseif (1 === preg_match(self::PATH_PATTERN, $path)) {
                $paths[] = $path;
            }
        }

        return $paths;
    }

    private static function readMeta(): array
    {
        $json = self::getDirectory() . '/brushes.json';

        if (!is_file($json)) {
            return [];
        }

        $data = json_decode((string) file_get_contents($json), true);

        return \is_array($data) ? $data : [];
    }

    private static function labelFor(string $key, array $labels, string $language): string
    {
        $language = strtolower(substr($language, 0, 2));

        if (isset($labels[$language]) && \is_string($labels[$language]) && '' !== $labels[$language]) {
            return $labels[$language];
        }

        if (isset($labels['en']) && \is_string($labels['en']) && '' !== $labels['en']) {
            return $labels['en'];
        }

        // Fallback: "black/brush-01" -> "Brush 01"
        return ucfirst(trim(str_replace(['-', '_'], ' ', basename($key))));
    }
}
