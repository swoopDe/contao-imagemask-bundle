<?php

namespace swoopde\ContaoImageMaskBundle\Widget;

use Contao\Input;
use Contao\StringUtil;
use Contao\System;
use Contao\Widget;
use swoopde\ContaoImageMaskBundle\Brush\BrushRegistry;

/**
 * Backend-Feld: zeigt die mitgelieferten Brushes als Kacheln mit Vorschau.
 * Gibt es einen Brush in mehreren Größen, steht unter der Kachel eine Auswahl der Größe.
 *
 * Unter jeder Kachel wird außerdem der Modus gewählt: normal oder invertiert.
 *
 * Gespeichert wird der Pfad der gewählten Variante relativ zum Brush-Ordner,
 * bei invertiert mit Zusatz, z. B. "1024/black/brush-01-black-1024.webp|invert".
 *
 * eval-Optionen:
 * - alternativeField: Name eines anderen Feldes (z. B. "rsce_field_maskSvg").
 *   Ist weder ein Brush noch dieses Feld gesetzt, gibt es einen Fehler.
 */
class BrushPicker extends Widget
{
    /** Zusatz am gespeicherten Wert für "invertiert" */
    public const INVERT_SUFFIX = '|invert';

    protected $blnSubmitInput = true;

    protected $strTemplate = 'be_widget';

    /** @var array<string, array>|null */
    private $brushes;

    public function validate(): void
    {
        $key = $this->getPost($this->strName);
        $key = \is_string($key) ? trim($key) : '';

        System::loadLanguageFile('tl_imagemask');
        $lang = $GLOBALS['TL_LANG']['tl_imagemask'] ?? [];
        $value = '';

        if ('' !== $key) {
            $brush = $this->getBrushes()[$key] ?? null;

            if (null === $brush) {
                $this->addError($lang['brushInvalid'] ?? 'Invalid brush.');
            } else {
                $size = Input::post($this->sizeFieldName($key));
                $size = \is_string($size) ? $size : '';

                // Unbekannte Größe: größte Variante verwenden
                $value = $brush['variants'][$size] ?? end($brush['variants']);

                if ('invert' === Input::post($this->modeFieldName($key))) {
                    $value .= self::INVERT_SUFFIX;
                }
            }
        } elseif ($this->alternativeField) {
            $alternative = Input::post($this->alternativeField);

            if (null === $alternative || '' === trim((string) $alternative)) {
                $this->addError($lang['brushRequired'] ?? 'Please select a brush or a custom mask.');
            }
        }

        if (!$this->hasErrors()) {
            $this->varValue = $value;
        }
    }

    public function generate(): string
    {
        $GLOBALS['TL_CSS'][] = 'bundles/contaoimagemask/backend/brush-picker.css|static';
        $GLOBALS['TL_JAVASCRIPT'][] = 'bundles/contaoimagemask/backend/brush-picker.js|static';

        System::loadLanguageFile('tl_imagemask');
        $lang = $GLOBALS['TL_LANG']['tl_imagemask'] ?? [];
        $groupLabels = \is_array($lang['brushGroups'] ?? null) ? $lang['brushGroups'] : [];

        // Aktuelle Auswahl aus dem gespeicherten Pfad ermitteln
        $current = (string) $this->varValue;
        $currentInvert = self::INVERT_SUFFIX === substr($current, -\strlen(self::INVERT_SUFFIX));
        $currentPath = $currentInvert ? substr($current, 0, -\strlen(self::INVERT_SUFFIX)) : $current;
        [$currentKey, , $currentSize] = '' !== $currentPath ? BrushRegistry::parse($currentPath) : ['', '', ''];

        $groups = [];

        foreach ($this->getBrushes() as $key => $brush) {
            $groups[$brush['group']][$key] = $brush;
        }

        // Aufklappbereich: zugeklappt nur Kopfzeile mit aktueller Auswahl, bei Fehlern offen
        $html = '<details id="ctrl_' . $this->strId . '" class="imagemask-brush-picker'
            . ($this->strClass ? ' ' . $this->strClass : '') . '"'
            . ' data-none-label="' . StringUtil::specialchars($lang['brushNone'] ?? 'No brush') . '"'
            . ($this->hasErrors() ? ' open' : '') . '>'
            . '<summary class="imagemask-brush-picker__toggle">'
            . '<span class="imagemask-brush-picker__title">' . StringUtil::specialchars($lang['brushToggle'] ?? 'Select bundled brush') . '</span>'
            . $this->renderSummary($currentKey, $currentPath, $currentSize, $currentInvert, $lang)
            . '</summary>'
            . '<div class="imagemask-brush-picker__body">';

        // "Kein Brush"
        $html .= '<div class="imagemask-brush-grid">'
            . $this->renderTile('', ['label' => $lang['brushNone'] ?? 'No brush', 'group' => '', 'variants' => []], '' === $currentKey, '', false, $lang)
            . '</div>';

        foreach ($groups as $group => $brushes) {
            $group = (string) $group;
            // Überschrift nur, wenn es mehr als eine Gruppe gibt
            $title = \count($groups) > 1 ? ($groupLabels[$group] ?? ('' === $group ? '' : ucfirst($group))) : '';

            $html .= '<div class="imagemask-brush-group imagemask-brush-group--' . StringUtil::specialchars('' === $group ? 'default' : $group) . '">';

            if ('' !== $title) {
                $html .= '<h4 class="imagemask-brush-group__title">' . StringUtil::specialchars($title) . '</h4>';
            }

            $html .= '<div class="imagemask-brush-grid">';

            foreach ($brushes as $key => $brush) {
                $selected = (string) $key === $currentKey;
                $html .= $this->renderTile((string) $key, $brush, $selected, $selected ? $currentSize : '', $selected && $currentInvert, $lang);
            }

            $html .= '</div></div>';
        }

        $html .= '</div></details>';

        if (!$groups) {
            $html .= '<p class="tl_help tl_tip">' . StringUtil::specialchars($lang['brushEmpty'] ?? 'No brushes available.') . '</p>';
        }

        return $html;
    }

    /**
     * Aktuelle Auswahl für die Kopfzeile: kleines Vorschaubild + "Schwarz 05 · 1024 px · Invertiert".
     */
    private function renderSummary(string $key, string $path, string $size, bool $invert, array $lang): string
    {
        $brush = '' !== $key ? ($this->getBrushes()[$key] ?? null) : null;

        if (null === $brush) {
            return '<span class="imagemask-brush-picker__current">'
                . StringUtil::specialchars($lang['brushNone'] ?? 'No brush') . '</span>';
        }

        $parts = [$brush['label']];

        if ('' !== $size) {
            $parts[] = $size . ' px';
        }

        $parts[] = $invert ? ($lang['brushModeInvert'] ?? 'Inverted') : ($lang['brushModeNormal'] ?? 'Normal');

        $src = System::getContainer()->get('assets.packages')->getUrl(BrushRegistry::getPublicPath(reset($brush['variants'])));

        return '<span class="imagemask-brush-picker__current">'
            . '<img src="' . StringUtil::specialchars($src) . '" alt="">'
            . StringUtil::specialchars(implode(' · ', $parts))
            . '</span>';
    }

    private function renderTile(string $key, array $brush, bool $checked, string $currentSize, bool $invert, array $lang): string
    {
        static $i = 0;
        $id = 'opt_' . $this->strId . '_' . $i++;
        $label = (string) $brush['label'];
        $variants = $brush['variants'];

        if ('' === $key) {
            $preview = '<span class="imagemask-brush__none">–</span>';
        } else {
            // Vorschau: kleinste Variante
            $src = System::getContainer()->get('assets.packages')->getUrl(BrushRegistry::getPublicPath(reset($variants)));
            $preview = '<img src="' . StringUtil::specialchars($src) . '" alt="" loading="lazy">';
        }

        // Helle Brushes brauchen eine dunkle Vorschau
        $class = 'imagemask-brush' . ('white' === $brush['group'] ? ' imagemask-brush--light' : '');

        // brushes.json: "newRow": true -> Kachel beginnt eine neue Zeile
        if (!empty($brush['newRow'])) {
            $class .= ' imagemask-brush--new-row';
        }

        $html = '<div class="' . $class . '">'
            . '<label for="' . $id . '" title="' . StringUtil::specialchars($label) . '">'
            . '<input type="radio" class="tl_radio" name="' . $this->strName . '" id="' . $id . '"'
            . ' value="' . StringUtil::specialchars($key) . '"'
            . ($checked ? ' checked' : '')
            . $this->getAttributes() . '>'
            . '<span class="imagemask-brush__preview">' . $preview . '</span>'
            . '<span class="imagemask-brush__label">' . StringUtil::specialchars($label) . '</span>'
            . '</label>';

        // Größenauswahl, wenn es mehrere Größen gibt
        $sizes = array_filter(array_keys($variants), static function ($size): bool {
            return '' !== (string) $size;
        });

        if (\count($sizes) > 1) {
            $selectedSize = \in_array($currentSize, array_map('strval', $sizes), true) ? $currentSize : (string) end($sizes);

            // Größe ändern wählt automatisch diesen Brush aus (brush-picker.js)
            $html .= '<select class="imagemask-brush__select imagemask-brush__size" name="' . $this->sizeFieldName($key) . '"'
                . ' aria-label="' . StringUtil::specialchars(($lang['brushSize'] ?? 'Size') . ' ' . $label) . '">';

            foreach ($sizes as $size) {
                $size = (string) $size;
                $html .= '<option value="' . StringUtil::specialchars($size) . '"' . ($size === $selectedSize ? ' selected' : '') . '>'
                    . StringUtil::specialchars($size) . ' px</option>';
            }

            $html .= '</select>';
        }

        // Modus: normal oder invertiert (nicht bei "Kein Brush")
        if ('' !== $key) {
            $html .= '<select class="imagemask-brush__select imagemask-brush__mode" name="' . $this->modeFieldName($key) . '"'
                . ' aria-label="' . StringUtil::specialchars(($lang['brushMode'] ?? 'Mode') . ' ' . $label) . '">'
                . '<option value="normal"' . ($invert ? '' : ' selected') . '>' . StringUtil::specialchars($lang['brushModeNormal'] ?? 'Normal') . '</option>'
                . '<option value="invert"' . ($invert ? ' selected' : '') . '>' . StringUtil::specialchars($lang['brushModeInvert'] ?? 'Inverted') . '</option>'
                . '</select>';
        }

        return $html . '</div>';
    }

    private function modeFieldName(string $key): string
    {
        return $this->strName . '__mode_' . substr(md5($key), 0, 10);
    }

    private function sizeFieldName(string $key): string
    {
        return $this->strName . '__size_' . substr(md5($key), 0, 10);
    }

    private function getBrushes(): array
    {
        if (null === $this->brushes) {
            $this->brushes = BrushRegistry::all((string) ($GLOBALS['TL_LANGUAGE'] ?? 'en'));
        }

        return $this->brushes;
    }
}
