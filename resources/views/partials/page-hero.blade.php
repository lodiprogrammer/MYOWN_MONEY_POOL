@php
    $isDashboard = $isDashboard ?? false;
    $heroTitle = $heroTitle ?? ($title ?? 'MoneyPool');
    $heroSubtitle = $heroSubtitle ?? '';
    $backUrl = $backUrl ?? route('dashboard');
    $groupBadge = $groupBadge ?? 'HOUSE1';
    $showThemeBtn = $showThemeBtn ?? false;
    $initialThemeImg = asset('image_theme/theme-default.png');
@endphp

<header class="mp-hero {{ $isDashboard ? 'mp-hero--dashboard' : '' }}">
    <div class="mp-hero-inner">
        <div class="mp-banner-card {{ $isDashboard ? 'mp-banner-card--dashboard' : 'mp-banner-card--compact' }}">
            <div class="mp-banner-bg" aria-hidden="true"></div>

            <div class="mp-banner-left">
                @if ($isDashboard)
                    <div class="mp-logo-box">
                        <i class="fa fa-pie-chart"></i>
                    </div>
                    <div class="mp-banner-text-group">
                        <h1 class="mp-greeting">
                            <strong>{{ $heroTitle }}</strong>
                        </h1>
                        @if ($heroSubtitle !== '')
                            <p class="mp-app-subtitle">{{ $heroSubtitle }}</p>
                        @endif
                    </div>
                @else
                    <a href="{{ $backUrl }}" class="mp-back-link">
                        <i class="fa fa-arrow-left"></i>
                        <span>{{ $heroTitle }}</span>
                    </a>
                @endif
            </div>

            <div class="mp-banner-popout" aria-hidden="true">
                <img src="{{ $initialThemeImg }}"
                     alt=""
                     data-mp-theme-img
                     class="mp-banner-popout-img">
            </div>

            <div class="mp-banner-right {{ $isDashboard ? '' : 'mp-banner-right--row' }}">
                <span class="mp-badge-group">{{ $groupBadge }}</span>
                @if ($showThemeBtn)
                    <button type="button" class="mp-btn-outline-amber" data-open-theme-sheet>
                        <i class="fa fa-paint-brush"></i>
                        <span>Tema</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</header>