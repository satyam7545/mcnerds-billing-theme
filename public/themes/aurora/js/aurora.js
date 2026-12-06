/* ==========================================================================
   McNerds Aurora — Interactive Controls, Command Palette & Customizer
   ========================================================================== */
(function () {
  var STORAGE_KEY = 'aurora_color_mode';

  function getStoredMode() {
    try {
      return localStorage.getItem(STORAGE_KEY);
    } catch (e) {
      return null;
    }
  }

  function setStoredMode(mode) {
    try {
      localStorage.setItem(STORAGE_KEY, mode);
    } catch (e) {
      // Ignore storage errors when site data is restricted
    }
  }

  function resolveMode() {
    var stored = getStoredMode();
    if (stored === 'light' || stored === 'dark') {
      return stored;
    }
    var defaultMode = document.documentElement.dataset.auroraDefaultMode;
    return defaultMode === 'light' ? 'light' : 'dark';
  }

  function applyMode(mode) {
    var root = document.documentElement;
    root.dataset.auroraTheme = mode;
    var meta = document.querySelector('meta[name="color-scheme"]');
    if (meta) {
      meta.setAttribute('content', mode);
    }
    if (document.body) {
      document.body.classList.toggle('dark-mode', mode === 'dark');
    }
    document.querySelectorAll('[data-aurora-theme-toggle]').forEach(function (btn) {
      var isDark = mode === 'dark';
      btn.setAttribute('aria-pressed', String(!isDark));
      btn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
      var icon = btn.querySelector('i');
      if (icon) {
        icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
      }
      var label = btn.querySelector('[data-aurora-theme-label]');
      if (label) {
        label.textContent = isDark ? 'Light mode' : 'Dark mode';
      }
    });
  }

  function toggleThemeMode() {
    var nextMode = resolveMode() === 'dark' ? 'light' : 'dark';
    setStoredMode(nextMode);
    applyMode(nextMode);
  }

  function initThemeToggle() {
    applyMode(resolveMode());
    document.addEventListener('click', function (event) {
      if (event.target.closest('[data-aurora-theme-toggle]')) {
        toggleThemeMode();
      }
    });

    window.addEventListener('storage', function (event) {
      if (event.key === STORAGE_KEY) {
        applyMode(resolveMode());
      }
    });
  }

  function initDrawer() {
    var drawer = document.getElementById('auroraDrawer');
    var backdrop = document.getElementById('auroraDrawerBackdrop');
    if (!drawer || !backdrop) return;

    function setOpen(open) {
      drawer.classList.toggle('is-open', open);
      backdrop.classList.toggle('is-open', open);
      drawer.setAttribute('aria-hidden', String(!open));
      document.body.style.overflow = open ? 'hidden' : '';
    }

    document.addEventListener('click', function (event) {
      if (event.target.closest('[data-aurora-drawer-open]')) {
        event.preventDefault();
        setOpen(true);
      } else if (
        event.target.closest('[data-aurora-drawer-close]') ||
        event.target === backdrop
      ) {
        event.preventDefault();
        setOpen(false);
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
        setOpen(false);
      }
    });
  }

  function initPasswordToggles() {
    document.addEventListener('click', function (event) {
      var btn = event.target.closest('[data-aurora-toggle-password]');
      if (!btn) return;
      var targetId = btn.getAttribute('data-aurora-toggle-password');
      var input = targetId ? document.getElementById(targetId) : null;
      if (!input) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      var icon = btn.querySelector('i');
      if (icon) {
        icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
      }
    });
  }

  function initCommandPalette() {
    var backdrop = document.getElementById('auroraCmdkBackdrop');
    var input = document.getElementById('auroraCmdkInput');
    var list = document.getElementById('auroraCmdkList');
    var dataEl = document.getElementById('auroraCmdkData');
    if (!backdrop || !input || !list || !dataEl) return;

    var items = [];
    try {
      items = JSON.parse(dataEl.textContent || '[]');
    } catch (e) {
      items = [];
    }

    var filtered = items.slice();
    var selectedIdx = 0;

    function render() {
      list.innerHTML = '';
      if (!filtered.length) {
        var empty = document.createElement('div');
        empty.className = 'aurora-cmdk__empty';
        empty.textContent = 'No matching pages or actions.';
        list.appendChild(empty);
        return;
      }

      filtered.forEach(function (item, idx) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'aurora-cmdk__item' + (idx === selectedIdx ? ' is-selected' : '');
        btn.setAttribute('role', 'option');
        btn.setAttribute('aria-selected', String(idx === selectedIdx));

        var left = document.createElement('span');
        left.className = 'd-flex align-items-center';
        left.style.gap = '10px';

        var icon = document.createElement('i');
        icon.className = (item.icon || 'fas fa-arrow-right') + ' fa-fw text-muted';
        left.appendChild(icon);

        var title = document.createElement('span');
        title.textContent = item.label;
        left.appendChild(title);

        var group = document.createElement('span');
        group.className = 'small text-muted';
        group.textContent = item.group || '';

        btn.appendChild(left);
        btn.appendChild(group);

        btn.addEventListener('click', function () {
          executeItem(item);
        });
        list.appendChild(btn);
      });
    }

    function executeItem(item) {
      closePalette();
      if (item.action === 'toggle-theme') {
        toggleThemeMode();
      } else if (item.action === 'redeem-voucher' && window.jQuery) {
        window.jQuery('#redeemVoucherModal').modal('show');
      } else if (item.url) {
        window.location.href = item.url;
      }
    }

    function openPalette() {
      backdrop.classList.add('is-open');
      input.value = '';
      filtered = items.slice();
      selectedIdx = 0;
      render();
      setTimeout(function () {
        input.focus();
      }, 10);
    }

    function closePalette() {
      backdrop.classList.remove('is-open');
    }

    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      filtered = items.filter(function (item) {
        return (
          item.label.toLowerCase().includes(q) ||
          (item.group && item.group.toLowerCase().includes(q))
        );
      });
      selectedIdx = 0;
      render();
    });

    input.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown') {
        event.preventDefault();
        if (filtered.length) {
          selectedIdx = (selectedIdx + 1) % filtered.length;
          render();
        }
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (filtered.length) {
          selectedIdx = (selectedIdx - 1 + filtered.length) % filtered.length;
          render();
        }
      } else if (event.key === 'Enter') {
        event.preventDefault();
        if (filtered[selectedIdx]) {
          executeItem(filtered[selectedIdx]);
        }
      } else if (event.key === 'Escape') {
        event.preventDefault();
        closePalette();
      }
    });

    document.addEventListener('click', function (event) {
      if (event.target.closest('[data-aurora-cmdk-open]')) {
        event.preventDefault();
        openPalette();
      } else if (event.target === backdrop) {
        closePalette();
      }
    });

    document.addEventListener('keydown', function (event) {
      if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        if (backdrop.classList.contains('is-open')) {
          closePalette();
        } else {
          openPalette();
        }
      }
    });
  }

  function initStoreViewSwitch() {
    var cardsView = document.getElementById('auroraStoreCards');
    var tableView = document.getElementById('auroraStoreTable');
    var buttons = document.querySelectorAll('[data-aurora-store-view]');
    if (!cardsView || !tableView || !buttons.length) return;

    function setView(view) {
      var isTable = view === 'table';
      cardsView.style.display = isTable ? 'none' : '';
      tableView.style.display = isTable ? '' : 'none';
      buttons.forEach(function (btn) {
        var active = btn.getAttribute('data-aurora-store-view') === view;
        btn.classList.toggle('btn-primary', active);
        btn.classList.toggle('btn-secondary', !active);
      });
      try {
        localStorage.setItem('aurora_store_view', view);
      } catch (e) {}
    }

    var saved = 'cards';
    try {
      var v = localStorage.getItem('aurora_store_view');
      if (v === 'table' || v === 'cards') saved = v;
    } catch (e) {}
    setView(saved);

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        setView(btn.getAttribute('data-aurora-store-view'));
      });
    });
  }

  function initCustomizerPreview() {
    var form = document.getElementById('auroraCustomizerForm');
    if (!form) return;

    var previewTitle = document.getElementById('auroraPreviewBrand');
    var previewCard = document.getElementById('auroraPreviewCard');
    var previewBtn = document.getElementById('auroraPreviewBtn');

    function syncPreview() {
      var brandInput = form.querySelector('[name="brand_name"]');
      var primaryStart = form.querySelector('[name="primary_start"]');
      var primaryEnd = form.querySelector('[name="primary_end"]');
      var accent = form.querySelector('[name="accent_color"]');

      if (previewTitle && brandInput) {
        previewTitle.textContent = brandInput.value.trim() || 'McNerds Aurora';
      }
      if (previewBtn && primaryStart && primaryEnd) {
        previewBtn.style.background =
          'linear-gradient(135deg, ' + primaryStart.value + ' 0%, ' + primaryEnd.value + ' 100%)';
      }
      if (previewCard && accent) {
        previewCard.style.borderTop = '2px solid ' + accent.value;
      }
    }

    form.addEventListener('input', syncPreview);
    syncPreview();
  }

  document.addEventListener('DOMContentLoaded', function () {
    initThemeToggle();
    initDrawer();
    initPasswordToggles();
    initCommandPalette();
    initStoreViewSwitch();
    initCustomizerPreview();
  });
})();
