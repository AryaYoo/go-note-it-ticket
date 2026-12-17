import './bootstrap';
// App JS — Go-Note IT Ticketing

/**
 * Ubah elemen <select> panjang menjadi dropdown dengan kolom pencarian (combobox).
 */
window.initSearchableSelect = function (target, opts = {}) {
    const select = typeof target === 'string' ? document.getElementById(target) : target;
    if (!select || select.dataset.ssInitialized === '1') return;
    select.dataset.ssInitialized = '1';

    const placeholder = opts.placeholder || '— Pilih —';
    const searchPlaceholder = opts.searchPlaceholder || 'Ketik untuk mencari...';
    const emptyText = opts.emptyText || 'Tidak ditemukan';

    const wrap = document.createElement('div');
    wrap.className = 'ss-wrap';

    select.parentNode.insertBefore(wrap, select);
    wrap.appendChild(select);
    select.classList.add('ss-native-select');
    select.tabIndex = -1;

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'ss-trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    if (opts.triggerHeight) {
        trigger.style.minHeight = opts.triggerHeight;
        trigger.style.height = opts.triggerHeight;
    }

    const triggerText = document.createElement('span');
    triggerText.className = 'ss-trigger-text';
    trigger.appendChild(triggerText);

    trigger.insertAdjacentHTML(
        'beforeend',
        '<svg class="ss-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>'
    );

    const dropdown = document.createElement('div');
    dropdown.className = 'ss-dropdown';

    const searchBox = document.createElement('div');
    searchBox.className = 'ss-search-box';
    searchBox.innerHTML = '<svg class="ss-search-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>';

    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'ss-search-input';
    searchInput.placeholder = searchPlaceholder;
    searchInput.autocomplete = 'off';
    searchBox.appendChild(searchInput);

    const optionsList = document.createElement('div');
    optionsList.className = 'ss-options';
    optionsList.setAttribute('role', 'listbox');

    dropdown.appendChild(searchBox);
    dropdown.appendChild(optionsList);
    wrap.appendChild(trigger);
    wrap.appendChild(dropdown);

    let highlightedIndex = -1;

    function syncLabel() {
        const selectedOpt = select.options[select.selectedIndex];
        const hasVal = selectedOpt && selectedOpt.value !== '';
        triggerText.textContent = selectedOpt ? selectedOpt.textContent.trim() : placeholder;
        trigger.classList.toggle('is-placeholder', !hasVal);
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
            div.addEventListener('click', function () {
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
        closeDropdown();
        if (changed) {
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    function openDropdown() {
        document.querySelectorAll('.ss-wrap.open').forEach((other) => {
            if (other !== wrap) {
                other.classList.remove('open');
                other.querySelector('.ss-trigger')?.setAttribute('aria-expanded', 'false');
            }
        });
        wrap.classList.add('open');
        trigger.setAttribute('aria-expanded', 'true');
        searchInput.value = '';
        renderOptions('');
        setTimeout(() => {
            searchInput.focus();
            const selectedEl = optionsList.querySelector('.ss-option.is-selected');
            if (selectedEl) selectedEl.scrollIntoView({ block: 'nearest' });
        }, 10);
    }

    function closeDropdown() {
        wrap.classList.remove('open');
        trigger.setAttribute('aria-expanded', 'false');
    }

    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        if (wrap.classList.contains('open')) {
            closeDropdown();
        } else {
            openDropdown();
        }
    });

    searchInput.addEventListener('input', function () {
        renderOptions(this.value);
    });

    searchInput.addEventListener('keydown', function (e) {
        const visibleOpts = Array.from(optionsList.querySelectorAll('.ss-option'));
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (visibleOpts.length === 0) return;
            highlightedIndex = (highlightedIndex + 1) % visibleOpts.length;
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (visibleOpts.length === 0) return;
            highlightedIndex = (highlightedIndex - 1 + visibleOpts.length) % visibleOpts.length;
        } else if (e.key === 'Enter') {
            e.preventDefault();
            const targetOpt = visibleOpts[highlightedIndex >= 0 ? highlightedIndex : 0];
            if (targetOpt) chooseOption(targetOpt.dataset.value);
            return;
        } else if (e.key === 'Escape') {
            e.preventDefault();
            closeDropdown();
            trigger.focus();
            return;
        } else {
            return;
        }

        visibleOpts.forEach((el, idx) => el.classList.toggle('is-highlighted', idx === highlightedIndex));
        if (visibleOpts[highlightedIndex]) {
            visibleOpts[highlightedIndex].scrollIntoView({ block: 'nearest' });
        }
    });

    dropdown.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target)) {
            closeDropdown();
        }
    });

    select.addEventListener('change', syncLabel);
    select.addEventListener('invalid', function (e) {
        e.preventDefault();
        openDropdown();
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
