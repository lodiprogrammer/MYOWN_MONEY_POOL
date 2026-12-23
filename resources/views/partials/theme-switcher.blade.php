@php
    $themeConfig = (isset($themeConfig) && is_array($themeConfig) && count($themeConfig) > 0)
        ? $themeConfig
        : [
            'gojo-young' => [
                'label'  => 'Gojo Young',
                'src'    => asset('image_theme/GojoSatoruYoung.png'),
                'scale'  => 1.7,
                'x'      => '0px',
                'y'      => '0px',
                'pos'    => 'center bottom',
                'swatch' => 'var(--mp-primary-strong)',
                'border' => 'var(--mp-text)',
            ],
            'gojo' => [
                'label'  => 'Gojo',
                'src'    => asset('image_theme/SatoruGojo.png'),
                'scale'  => 1.6,
                'x'      => '0px',
                'y'      => '0px',
                'pos'    => 'center bottom',
                'swatch' => 'var(--mp-primary)',
                'border' => 'var(--mp-primary-ink)',
            ],
            'eren' => [
                'label'  => 'Eren Yeager',
                'src'    => asset('image_theme/ErenYeager.png'),
                'scale'  => 1.8,
                'x'      => '0px',
                'y'      => '0px',
                'pos'    => 'center bottom',
                'swatch' => 'var(--mp-text-soft)',
                'border' => 'var(--mp-text)',
            ],
            'cyber-red' => [
                'label'  => 'Cyber Red',
                'src'    => asset('image_theme/CyberRed.png'),
                'scale'  => 1.2,
                'x'      => '0px',
                'y'      => '0px',
                'pos'    => 'center bottom',
                'swatch' => 'var(--mp-danger-ink)',
                'border' => 'var(--mp-text)',
            ],
            'cyber-green' => [
                'label'  => 'Cyber Green',
                'src'    => asset('image_theme/CyberGreen.png'),
                'scale'  => 1.2,
                'x'      => '0px',
                'y'      => '0px',
                'pos'    => 'center bottom',
                'swatch' => 'var(--mp-primary-start)',
                'border' => 'var(--mp-text)',
            ],
            'zoro' => [
                'label'  => 'Zoro',
                'src'    => asset('image_theme/Zoro.png'),
                'scale'  => 2.1,
                'x'      => '0px',
                'y'      => '0px',
                'pos'    => 'center bottom',
                'swatch' => 'var(--mp-accent-lime-ink)',
                'border' => 'var(--mp-text)',
            ],
        ];

    $defaultThemeImage = asset('image_theme/theme-default.png');
    $themeKeys = array_keys($themeConfig);
    $defaultThemeKey = in_array('gojo-young', $themeKeys, true) ? 'gojo-young' : ($themeKeys[0] ?? 'default');
@endphp

<style>
    .mp-theme-backdrop {
        display: none;
        z-index: 1085;
    }

    .mp-theme-sheet {
        z-index: 1090;
    }

    .mp-theme-sheet-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }

    .mp-theme-sheet-title {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: var(--mp-text);
    }

    .mp-theme-sheet-sub {
        color: var(--mp-text-muted);
    }

    .mp-theme-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-top: 12px;
    }

    @media (max-width: 420px) {
        .mp-theme-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .mp-theme-option {
        appearance: none;
        font-family: inherit;
        height: 44px;
        justify-content: flex-start;
        padding: 0 11px;
        gap: 8px;
        border-radius: 14px;
        border: 1px solid var(--mp-border);
        background: var(--mp-surface-soft);
        color: var(--mp-text);
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        min-width: 0;
        transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
    }

    .mp-theme-option span:last-child {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mp-theme-option.is-active {
        background: var(--mp-primary-soft-bg);
        border-color: var(--mp-primary-strong);
        color: var(--mp-primary-ink);
        box-shadow: 0 0 0 2px var(--mp-focus-ring);
    }

    .mp-theme-swatch {
        width: 14px;
        height: 14px;
        border-radius: 999px;
        display: inline-block;
        flex-shrink: 0;
        border: 1.5px solid var(--mp-border);
        background: var(--mp-primary);
    }
</style>

<div id="mpThemeBackdrop" class="mp-backdrop mp-theme-backdrop"></div>

<div id="mpThemeSheet" class="mp-sheet mp-theme-sheet" role="dialog" aria-modal="true" aria-labelledby="mpThemeSheetTitle">
    <div class="mp-sheet-handle"></div>
    <div class="mp-theme-sheet-head">
        <div>
            <h6 id="mpThemeSheetTitle" class="mp-theme-sheet-title">Pilih Tema</h6>
            <small class="mp-theme-sheet-sub">Langsung diterapkan &amp; disimpan di browser</small>
        </div>
        <button type="button" class="mp-close-btn" id="btnCloseMpThemeSheet" aria-label="Tutup">
            <i class="fa fa-times"></i>
        </button>
    </div>

    <div class="mp-theme-grid">
        @foreach ($themeConfig as $key => $cfg)
            @php
                $label = $cfg['label'] ?? $key;
                $swatch = $cfg['swatch'] ?? 'var(--mp-primary)';
                $border = $cfg['border'] ?? 'var(--mp-text)';
            @endphp
            <button type="button" class="mp-chip-btn mp-theme-option" data-theme-choice="{{ $key }}">
                <span class="mp-theme-swatch"
                    data-mp-theme="{{ $key }}"
                    style="background: {{ $swatch }}; border-color: {{ $border }};"></span>
                <span>{{ $label }}</span>
            </button>
        @endforeach
    </div>
</div>

<script>
(function () {
    'use strict';

    var THEME_CONFIG = @json($themeConfig);
    var VALID_THEMES = Object.keys(THEME_CONFIG || {});
    var DEFAULT_THEME = @json($defaultThemeKey);
    var DEFAULT_THEME_IMAGE = @json($defaultThemeImage);

    var backdrop = document.getElementById('mpThemeBackdrop');
    var sheet = document.getElementById('mpThemeSheet');
    var closeTimer = null;

    function resolveThemeKey(theme) {
        if (theme && VALID_THEMES.indexOf(theme) !== -1) {
            return theme;
        }
        return DEFAULT_THEME;
    }

    function getCurrentTheme() {
        var cur = (document.body && document.body.getAttribute('data-mp-theme')) ||
                  document.documentElement.getAttribute('data-mp-theme');
        if (cur && VALID_THEMES.indexOf(cur) !== -1) {
            return cur;
        }
        try {
            var saved = localStorage.getItem('mp_theme');
            if (saved && VALID_THEMES.indexOf(saved) !== -1) {
                return saved;
            }
        } catch (e) {}
        return DEFAULT_THEME;
    }

    function getThemeMeta(theme) {
        var key = resolveThemeKey(theme);
        var cfg = (THEME_CONFIG && THEME_CONFIG[key]) ? THEME_CONFIG[key] : {};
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
        var next = resolveThemeKey(theme);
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