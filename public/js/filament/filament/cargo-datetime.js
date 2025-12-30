// Следим за изменением DOM (Filament / Livewire переписывает форму)
const observer = new MutationObserver(() => {
    initPickers();
    fillInitialValues();
});

observer.observe(document.body, {
    childList: true,
    subtree: true,
});

// =========================
// ИНИЦИАЛИЗАЦИЯ PICKER'ОВ
// =========================

function initPickers() {

    // LOAD UI picker
    document.querySelectorAll('.js-picker-load:not(.inited)').forEach(el => {
        el.classList.add('inited');

        $(el).datetimepicker({
            format: 'd.m.Y H:i',
            step: 30,
            onSelectDate: function(ct, $inp) {
                syncLoad($inp);
            },
            onSelectTime: function(ct, $inp) {
                syncLoad($inp);
            }
        });
    });

    // UNLOAD UI picker
    document.querySelectorAll('.js-picker-unload:not(.inited)').forEach(el => {
        el.classList.add('inited');

        $(el).datetimepicker({
            format: 'd.m.Y H:i',
            step: 30,
            onSelectDate: function(ct, $inp) {
                syncUnload($inp);
            },
            onSelectTime: function(ct, $inp) {
                syncUnload($inp);
            }
        });
    });

    document.querySelectorAll('.js-picker-free:not(.inited)').forEach(el => {
    el.classList.add('inited');

    $(el).datetimepicker({
        format: 'd.m.Y',
        timepicker:false,
        onSelectDate: function(ct, $inp) {
            syncFree($inp);
        }
    });
});
}

// =========================
// ПОДСТАНОВКА ТЕКУЩИХ ЗНАЧЕНИЙ (EDIT / VALIDATION ERRORS)
// =========================

function fillInitialValues() {

    // Подстановка для date_load
    const hiddenLoad = document.querySelector('input[wire\\:model="data.date_load"]');
    const uiLoad = document.querySelector('.js-picker-load');

    if (hiddenLoad && uiLoad && hiddenLoad.value && !uiLoad.value) {
        const dt = parseBackend(hiddenLoad.value);
        if (dt) uiLoad.value = formatDisplay(dt);
    }

    // Подстановка для date_unload
    const hiddenUnload = document.querySelector('input[wire\\:model="data.date_unload"]');
    const uiUnload = document.querySelector('.js-picker-unload');

    if (hiddenUnload && uiUnload && hiddenUnload.value && !uiUnload.value) {
        const dt = parseBackend(hiddenUnload.value);
        if (dt) uiUnload.value = formatDisplay(dt);
    }

    // Подстановка available_from → UI
const hiddenFree = document.querySelector('input[wire\\:model="data.available_from"]');
const uiFree = document.querySelector('.js-picker-free');

if (hiddenFree && uiFree && hiddenFree.value && !uiFree.value) {
    const dt = parseBackendDate(hiddenFree.value.split(' ')[0]);
    if (dt) uiFree.value = formatDisplayDate(dt);
}
}

// =========================
// СИНХРОНИЗАЦИЯ UI → HIDDEN
// =========================

function syncLoad($input) {
    let dt = $input.datetimepicker('getValue');
    if (!dt) return;

    const backend = formatBackend(dt);
    const hidden = document.querySelector('input[wire\\:model="data.date_load"]');

    $input.val(formatDisplay(dt));
    if (hidden) {
        hidden.value = backend;
        hidden.dispatchEvent(new Event('input'));
    }
}

function syncUnload($input) {
    let dt = $input.datetimepicker('getValue');
    if (!dt) return;

    const backend = formatBackend(dt);
    const hidden = document.querySelector('input[wire\\:model="data.date_unload"]');

    $input.val(formatDisplay(dt));
    if (hidden) {
        hidden.value = backend;
        hidden.dispatchEvent(new Event('input'));
    }
}

// =========================
// FORMATTERS
// =========================

function parseBackend(str) {
    // "2025-12-01 18:30"
    const [date, time] = str.split(' ');
    if (!date || !time) return null;

    const [y, m, d] = date.split('-');
    const [hh, mm] = time.split(':');

    return new Date(y, m - 1, d, hh, mm);
}

function formatBackend(dt) {
    return dt.getFullYear() + '-' +
        String(dt.getMonth()+1).padStart(2,'0') + '-' +
        String(dt.getDate()).padStart(2,'0') + ' ' +
        String(dt.getHours()).padStart(2,'0') + ':' +
        String(dt.getMinutes()).padStart(2,'0');
}

function formatDisplay(dt) {
    return String(dt.getDate()).padStart(2,'0') + '.' +
           String(dt.getMonth()+1).padStart(2,'0') + '.' +
           dt.getFullYear() + ' ' +
           String(dt.getHours()).padStart(2,'0') + ':' +
           String(dt.getMinutes()).padStart(2,'0');
}



// === подстановка ===
const hiddenFree = document.querySelector('input[wire\\:model="data.available_from"]');
const uiFree = document.querySelector('.js-picker-free');

if (hiddenFree && uiFree && hiddenFree.value && !uiFree.value) {
    const dt = parseBackendDate(hiddenFree.value.split(' ')[0]);
    if (dt) uiFree.value = formatDisplayDate(dt);
}

function syncFree($input) {
    let dt = $input.datetimepicker('getValue');
    if (!dt) return;

    const backend = formatBackendDate(dt);

    $input.val(formatDisplayDate(dt));

    // 🔥 ГЛАВНОЕ — напрямую в Livewire
    if (window.Livewire) {
        Livewire.find(
            document.querySelector('[wire\\:id]').getAttribute('wire:id')
        ).set('data.available_from', backend);
    }
}

// === formatters ===
function parseBackendDate(str) {
    const [y, m, d] = str.split('-');
    if (!y || !m || !d) return null;
    return new Date(y, m - 1, d);
}

function formatBackendDate(dt) {
    return dt.getFullYear() + '-' +
        String(dt.getMonth()+1).padStart(2,'0') + '-' +
        String(dt.getDate()).padStart(2,'0');
}

function formatDisplayDate(dt) {
    return String(dt.getDate()).padStart(2,'0') + '.' +
           String(dt.getMonth()+1).padStart(2,'0') + '.' +
           dt.getFullYear();
}
