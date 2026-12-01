/*
 * Brush-Auswahl im Backend:
 * - Ändert man Größe oder Modus einer Kachel, wird dieser Brush ausgewählt.
 * - Die Kopfzeile zeigt sofort die aktuelle Auswahl.
 *
 * Läuft über Event-Delegation am document, funktioniert also auch nach
 * Turbo-Seitenwechseln im Contao-Backend und wird nur einmal registriert.
 */
(function () {
    if (window.imagemaskBrushPickerInit) {
        return;
    }

    window.imagemaskBrushPickerInit = true;

    function selectedText(select) {
        return select && select.selectedIndex >= 0 ? select.options[select.selectedIndex].text : '';
    }

    function updateSummary(picker) {
        var current = picker.querySelector('.imagemask-brush-picker__current');
        var radio = picker.querySelector('input[type="radio"]:checked');

        if (!current) {
            return;
        }

        current.textContent = '';

        if (!radio || radio.value === '') {
            current.textContent = picker.getAttribute('data-none-label') || '';
            return;
        }

        var tile = radio.closest('.imagemask-brush');
        var preview = tile.querySelector('.imagemask-brush__preview img');
        var label = tile.querySelector('.imagemask-brush__label');
        var parts = [label ? label.textContent : radio.value];

        var size = selectedText(tile.querySelector('.imagemask-brush__size'));
        var mode = selectedText(tile.querySelector('.imagemask-brush__mode'));

        if (size) {
            parts.push(size);
        }

        if (mode) {
            parts.push(mode);
        }

        if (preview) {
            var img = document.createElement('img');
            img.src = preview.getAttribute('src');
            img.alt = '';
            current.appendChild(img);
        }

        current.appendChild(document.createTextNode(parts.join(' · ')));
    }

    document.addEventListener('change', function (event) {
        var target = event.target;
        var picker = target.closest && target.closest('.imagemask-brush-picker');

        if (!picker) {
            return;
        }

        // Größe/Modus geändert: Brush dieser Kachel auswählen
        if (target.classList.contains('imagemask-brush__select')) {
            var radio = target.closest('.imagemask-brush').querySelector('input[type="radio"]');

            if (radio) {
                radio.checked = true;
            }
        }

        updateSummary(picker);
    });
})();
