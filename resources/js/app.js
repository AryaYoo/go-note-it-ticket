import './bootstrap';
// App JS — Go-Note IT Ticketing

/**
 * Ubah elemen <select> panjang menjadi satu kotak input search + dropdown langsung (inline autocomplete).
 */
window.initSearchableSelect = function (target, opts = {}) {
    const select = typeof target === 'string' ? document.getElementById(target) : target;
    if (!select || select.dataset.ssInitialized === '1') return;
    select.dataset.ssInitialized = '1';

    const searchPlaceholder = opts.searchPlaceholder || opts.placeholder || 'Cari & pilih...';
    const emptyText = opts.emptyText || 'Tidak ditemukan';

    const wrap = document.createElement('div');
    wrap.className = 'ss-wrap';

    select.parentNode.insertBefore(wrap, select);
    wrap.appendChild(select);
    select.classList.add('ss-native-select');
    select.tabIndex = -1;

    const inputWrap = document.createElement('div');
    inputWrap.className = 'ss-input-wrap';
    inputWrap.innerHTML =
        '<svg class="ss-input-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>';

    const input = document.createElement('input');
    input.type = 'text';
    input.className = 'ss-input';
    input.placeholder = searchPlaceholder;
    input.autocomplete = 'off';
    input.setAttribute('role', 'combobox');
    input.setAttribute('aria-autocomplete', 'list');
    input.setAttribute('aria-expanded', 'false');
    if (opts.triggerHeight) {
        input.style.minHeight = opts.triggerHeight;
        input.style.height = opts.triggerHeight;
    }

    const clearBtn = document.createElement('button');
    clearBtn.type = 'button';
    clearBtn.className = 'ss-clear-btn';
    clearBtn.title = 'Bersihkan pilihan';
    clearBtn.textContent = '✕';

    inputWrap.appendChild(input);
    inputWrap.appendChild(clearBtn);
    inputWrap.insertAdjacentHTML(
        'beforeend',
        '<svg class="ss-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>'
    );

    const dropdown = document.createElement('div');
    dropdown.className = 'ss-dropdown';

    const optionsList = document.createElement('div');
    optionsList.className = 'ss-options';
    optionsList.setAttribute('role', 'listbox');

    dropdown.appendChild(optionsList);
    wrap.appendChild(inputWrap);
    wrap.appendChild(dropdown);

    let highlightedIndex = -1;
    let isTyping = false;

    function syncLabel() {
        const selectedOpt = select.options[select.selectedIndex];
        const hasVal = Boolean(selectedOpt && selectedOpt.value !== '');
        wrap.classList.toggle('has-value', hasVal);
        input.value = hasVal ? selectedOpt.textContent.trim() : '';
        isTyping = false;
    }

    function renderOptions(query = '') {
        const q = query.toLowerCase().trim();
        optionsList.innerHTML = '';
        highlightedIndex = -1;

        const items = [];
        Array.from(select.options).forEach((opt) => {
            const label = opt.textContent.trim();
            if (q && opt.value === '') return;
            if (q && !label.toLowerCase().includes(q)) return;

            const div = document.createElement('div');
            div.className = 'ss-option';
            if (opt.value === '') div.classList.add('is-empty-opt');
            if (opt.value === select.value) div.classList.add('is-selected');
            div.dataset.value = opt.value;
            div.textContent = label;
            div.addEventListener('mousedown', function (e) {
                e.preventDefault();
                chooseOption(opt.value);
            });
            optionsList.appendChild(div);
            items.push(div);
        });

        if (items.length === 0) {
            const emptyEl = document.createElement('div');
            emptyEl.className = 'ss-empty';
            emptyEl.textContent = emptyText;
            optionsList.appendChild(emptyEl);
        }
    }

    function chooseOption(val) {
        const changed = select.value !== val;
        select.value = val;
        syncLabel();
        closeDropdown(false);
        if (changed) {
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    function openDropdown(showAll = true) {
        document.querySelectorAll('.ss-wrap.open').forEach((other) => {
            if (other !== wrap) {
                other.classList.remove('open');
                other.querySelector('.ss-input')?.setAttribute('aria-expanded', 'false');
            }
        });
        wrap.classList.add('open');
        input.setAttribute('aria-expanded', 'true');
        renderOptions(showAll ? '' : input.value);
        const selectedEl = optionsList.querySelector('.ss-option.is-selected');
        if (selectedEl) selectedEl.scrollIntoView({ block: 'nearest' });
    }

    function closeDropdown(restore = true) {
        wrap.classList.remove('open');
        input.setAttribute('aria-expanded', 'false');
        if (restore) {
            syncLabel();
        }
    }

    input.addEventListener('focus', function () {
        openDropdown(true);
        if (input.value) {
            input.select();
        }
    });

    input.addEventListener('click', function (e) {
        e.stopPropagation();
        if (!wrap.classList.contains('open')) {
            openDropdown(true);
            if (input.value) input.select();
        }
    });

    input.addEventListener('input', function () {
        isTyping = true;
        if (!wrap.classList.contains('open')) {
            wrap.classList.add('open');
            input.setAttribute('aria-expanded', 'true');
        }
        renderOptions(this.value);
    });

    input.addEventListener('keydown', function (e) {
        const visibleOpts = Array.from(optionsList.querySelectorAll('.ss-option'));
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (!wrap.classList.contains('open')) openDropdown(!isTyping);
            if (visibleOpts.length === 0) return;
            highlightedIndex = (highlightedIndex + 1) % visibleOpts.length;
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (!wrap.classList.contains('open')) openDropdown(!isTyping);
            if (visibleOpts.length === 0) return;
            highlightedIndex = (highlightedIndex - 1 + visibleOpts.length) % visibleOpts.length;
        } else if (e.key === 'Enter') {
            if (wrap.classList.contains('open')) {
                e.preventDefault();
                const targetOpt = visibleOpts[highlightedIndex >= 0 ? highlightedIndex : 0];
                if (targetOpt) chooseOption(targetOpt.dataset.value);
            }
            return;
        } else if (e.key === 'Escape') {
            e.preventDefault();
            closeDropdown(true);
            input.blur();
            return;
        } else {
            return;
        }

        visibleOpts.forEach((el, idx) => el.classList.toggle('is-highlighted', idx === highlightedIndex));
        if (visibleOpts[highlightedIndex]) {
            visibleOpts[highlightedIndex].scrollIntoView({ block: 'nearest' });
        }
    });

    clearBtn.addEventListener('mousedown', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const hadValue = select.value !== '';
        select.value = '';
        syncLabel();
        openDropdown(true);
        input.focus();
        if (hadValue && select.hasAttribute('onchange')) {
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

    dropdown.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target) && wrap.classList.contains('open')) {
            closeDropdown(true);
        }
    });

    select.addEventListener('change', syncLabel);
    select.addEventListener('invalid', function (e) {
        e.preventDefault();
        input.focus();
        openDropdown(true);
    });

    if (select.form) {
        select.form.addEventListener('reset', function () {
            setTimeout(syncLabel, 0);
        });
    }

    select._syncSearchableSelect = syncLabel;
    syncLabel();
};

window.syncSearchableSelect = function (target) {
    const select = typeof target === 'string' ? document.getElementById(target) : target;
    if (select && typeof select._syncSearchableSelect === 'function') {
        select._syncSearchableSelect();
    }
};
