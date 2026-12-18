@php
    $themeConfig = [
        'gojo-young' => [
            'src'   => asset('image_theme/GojoSatoruYoung.png'),
            'scale' => 1.1,
            'x'     => '0px',
            'y'     => '0px',
            'pos'   => 'center bottom',
        ],
        'gojo' => [
            'src'   => asset('image_theme/SatoruGojo.png'),
            'scale' => 1.0,
            'x'     => '0px',
            'y'     => '0px',
            'pos'   => 'center bottom',
        ],
        'eren' => [
            'src'   => asset('image_theme/ErenYeager.png'),
            'scale' => 1.1,
            'x'     => '0px',
            'y'     => '0px',
            'pos'   => 'center bottom',
        ],
        'cyber-red' => [
            'src'   => asset('image_theme/CyberRed.png'),
            'scale' => 1.0,
            'x'     => '0px',
            'y'     => '0px',
            'pos'   => 'center bottom',
        ],
        'zenitsu' => [
            'src'   => asset('image_theme/Zenitsu.png'),
            'scale' => 1.1,
            'x'     => '0px',
            'y'     => '0px',
            'pos'   => 'center bottom',
        ],
        'zoro' => [
            'src'   => asset('image_theme/Zoro.png'),
            'scale' => 1.3,
            'x'     => '0px',
            'y'     => '0px',
            'pos'   => 'center bottom',
        ],
    ];
    $defaultThemeImage = asset('image_theme/theme-default.png');
@endphp

<div id="mpThemeBackdrop" class="mp-backdrop" style="display:none; z-index:1085;"></div>

<div id="mpThemeSheet" class="mp-sheet" role="dialog" aria-modal="true" aria-labelledby="mpThemeSheetTitle" style="z-index:1090;">
    <div class="mp-sheet-handle"></div>
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
        <div>
            <h6 id="mpThemeSheetTitle" style="margin:0; font-size:16px; font-weight:800; color:var(--mp-text);">Pilih Tema</h6>
            <small style="color:var(--mp-text-muted);">Langsung diterapkan &amp; disimpan di browser</small>
        </div>
        <button type="button" class="mp-close-btn" id="btnCloseMpThemeSheet" aria-label="Tutup">
            <i class="fa fa-times"></i>
        </button>
    </div>

    <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:8px; margin-top:12px;">
        <button type="button" class="mp-chip-btn mp-theme-option" data-theme-choice="gojo-young" style="height:44px; justify-content:flex-start; padding:0 12px;">
            <span style="width:14px; height:14px; border-radius:999px; background:#A83E2C; border:1px solid #2B2623; display:inline-block; flex-shrink:0;"></span>
            <span>Gojo Young</span>
        </button>

        <button type="button" class="mp-chip-btn mp-theme-option" data-theme-choice="gojo" style="height:44px; justify-content:flex-start; padding:0 12px;">
            <span style="width:14px; height:14px; border-radius:999px; background:#8B64F0; border:1px solid #312E55; display:inline-block; flex-shrink:0;"></span>
            <span>Gojo</span>
        </button>

       <button type="button" class="mp-chip-btn mp-theme-option" data-theme-choice="eren" style="height:44px; justify-content:flex-start; padding:0 12px;">
            <span style="width:14px; height:14px; border-radius:999px; background:#3A3430; border:1px solid #23201D; display:inline-block; flex-shrink:0;"></span>
            <span>Eren Yeager</span>
        </button>

       <button type="button" class="mp-chip-btn mp-theme-option" data-theme-choice="cyber-red" style="height:44px; justify-content:flex-start; padding:0 12px;">
            <span style="width:14px; height:14px; border-radius:999px; background:#D93B4A; border:1px solid #1F2024; display:inline-block; flex-shrink:0;"></span>
            <span>Cyber Red</span>
        </button>

       <button type="button" class="mp-chip-btn mp-theme-option" data-theme-choice="zenitsu" style="height:44px; justify-content:flex-start; padding:0 12px;">
            <span style="width:14px; height:14px; border-radius:999px; background:#E6911C; border:1px solid #1E1D1B; display:inline-block; flex-shrink:0;"></span>
            <span>Zenitsu</span>
        </button>

       <button type="button" class="mp-chip-btn mp-theme-option" data-theme-choice="zoro" style="height:44px; justify-content:flex-start; padding:0 12px;">
            <span style="width:14px; height:14px; border-radius:999px; background:#33563B; border:1px solid #1C241E; display:inline-block; flex-shrink:0;"></span>
            <span>Zoro</span>
        </button>
    </div>
</div>

<script>
(function () {
    var VALID_THEMES = ['gojo-young', 'gojo','eren','cyber-red','zenitsu','zoro'];
    var THEME_CONFIG = @json($themeConfig);
    var DEFAULT_THEME_IMAGE = @json($defaultThemeImage);

    var backdrop = document.getElementById('mpThemeBackdrop');
    var sheet = document.getElementById('mpThemeSheet');
    var closeTimer = null;

    function getCurrentTheme() {
        var cur = (document.body && document.body.getAttribute('data-mp-theme')) ||
                  document.documentElement.getAttribute('data-mp-theme');
        return VALID_THEMES.indexOf(cur) !== -1 ? cur : 'gojo-young';
    }

    function getThemeMeta(theme) {
        var cfg = (THEME_CONFIG && THEME_CONFIG[theme]) ? THEME_CONFIG[theme] : {};
        return {
            src: cfg.src || DEFAULT_THEME_IMAGE,
            scale: (typeof cfg.scale === 'number' && !isNaN(cfg.scale)) ? cfg.scale : 1,
            x: cfg.x || '0px',
            y: cfg.y || '0px',
            pos: cfg.pos || 'center bottom'
        };
    }

    function syncThemeImages(theme) {
        var meta = getThemeMeta(theme);
        var root = document.documentElement;

        root.style.setProperty('--mp-theme-banner-img', 'url("' + meta.src + '")');
        root.style.setProperty('--mp-art-scale', String(meta.scale));
        root.style.setProperty('--mp-art-x', meta.x);
        root.style.setProperty('--mp-art-y', meta.y);

        document.querySelectorAll('[data-mp-theme-img]').forEach(function (img) {
            img.dataset.fallbackApplied = '';
            img.style.objectPosition = meta.pos;
            img.style.transform = 'translate3d(' + meta.x + ', ' + meta.y + ', 0) scale(' + meta.scale + ')';

            img.onerror = function () {
                if (this.dataset.fallbackApplied === '1') return;
                this.dataset.fallbackApplied = '1';
                if (this.getAttribute('src') !== DEFAULT_THEME_IMAGE) {
                    this.setAttribute('src', DEFAULT_THEME_IMAGE);
                }
            };

            if (img.getAttribute('src') !== meta.src) {
                img.setAttribute('src', meta.src);
            }
        });
    }

    function syncActiveButtons() {
        var current = getCurrentTheme();
        document.querySelectorAll('.mp-theme-option').forEach(function (btn) {
            var choice = btn.getAttribute('data-theme-choice');
            btn.classList.toggle('is-active', choice === current);
        });
    }

    function applyTheme(theme) {
        var next = VALID_THEMES.indexOf(theme) !== -1 ? theme : 'gojo-young';
        document.documentElement.setAttribute('data-mp-theme', next);
        if (document.body) {
            document.body.setAttribute('data-mp-theme', next);
        }
        try {
            localStorage.setItem('mp_theme', next);
        } catch (e) {}
        syncThemeImages(next);
        syncActiveButtons();
        document.dispatchEvent(new CustomEvent('mp:theme-changed', { detail: { theme: next } }));
    }

    function openSheet() {
        if (!backdrop || !sheet) return;
        if (closeTimer) {
            clearTimeout(closeTimer);
            closeTimer = null;
        }
        syncActiveButtons();
        backdrop.style.display = 'block';
        backdrop.classList.add('is-open');
        requestAnimationFrame(function () {
            sheet.classList.add('is-open');
        });
    }

    function closeSheet() {
        if (!backdrop || !sheet) return;
        sheet.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        closeTimer = setTimeout(function () {
            backdrop.style.display = 'none';
        }, 220);
    }

    window.mpTheme = Object.assign({}, window.mpTheme || {}, {
        get: getCurrentTheme,
        set: applyTheme,
        getImage: function (theme) { return getThemeMeta(theme).src; },
        openSheet: openSheet,
        closeSheet: closeSheet
    });

    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-open-theme-sheet], #btnOpenThemeSheet');
        if (trigger) {
            e.preventDefault();
            openSheet();
            return;
        }

        var choiceBtn = e.target.closest('.mp-theme-option');
        if (choiceBtn) {
            var theme = choiceBtn.getAttribute('data-theme-choice');
            if (theme) {
                applyTheme(theme);
            }
            return;
        }

        if (e.target.closest('#btnCloseMpThemeSheet') || e.target === backdrop) {
            closeSheet();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(getCurrentTheme());
    });
})();
</script>