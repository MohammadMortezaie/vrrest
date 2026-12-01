@extends('layouts.app')

@section('header')
    {!! seo($SEOData) !!}
    <link rel="stylesheet" href="{{ asset('css/local-service-detail.css') }}">
    <script>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: '{{ app()->getLocale() === 'zh' ? 'zh-CN' : 'en' }}'
            }, 'google_translate_element');
        }
    </script>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async></script>
@endsection

@section('content')
@php
    $isChinese = app()->getLocale() === 'zh';
    $title = $isChinese ? $localService->title_zh : $localService->title_en;
    $subtitle = $isChinese ? $localService->subtitle_zh : $localService->subtitle_en;
    $content = $isChinese ? $localService->desc_zh : $localService->desc_en;
    $city = $localService->address_locality ?: \Illuminate\Support\Str::headline($localService->city);
    $heroImage = $localService->image ?: 'img/water-damage/emergency-water-damage-drying-vancouver.webp';
    $heroImageUrl = str_starts_with($heroImage, 'http') ? $heroImage : asset($heroImage);
    $relatedServices = collect(method_exists($latestPost, 'items') ? $latestPost->items() : $latestPost)
        ->reject(fn ($service) => $service->id === $localService->id)
        ->take(3);
    $addressParts = array_filter([
        $localService->street_address,
        $localService->address_locality,
        $localService->address_region,
        $localService->postal_code,
    ]);
    $fullAddress = implode(', ', $addressParts);
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($fullAddress);
@endphp

<div class="local-service-page">
    <section class="ls-hero">
        <div class="container">
            <nav class="ls-breadcrumb" aria-label="{{ __('Local Service Breadcrumb Label') }}">
                <a href="{{ route('home2', ['lang' => app()->getLocale()]) }}">{{ __('Home') }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('localServices', ['lang' => app()->getLocale()]) }}">{{ __('localServices') }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $city }}</span>
            </nav>

            <div class="ls-hero-grid">
                <div class="ls-hero-copy">
                    <p class="ls-eyebrow"><span aria-hidden="true"></span>{{ __('Local Service Emergency') }}</p>
                    <h1>{{ $title }}</h1>
                    <p class="ls-hero-lead">{{ $subtitle }}</p>
                    <div class="ls-hero-actions">
                        <a class="ls-button ls-button-primary" href="tel:+16048003900">
                            <i class="bi bi-telephone-fill" aria-hidden="true"></i>{{ __('HP Call') }}
                        </a>
                        <a class="ls-button ls-button-secondary" href="#contact-form-section">
                            <i class="bi bi-chat-square-text" aria-hidden="true"></i>{{ __('Local Service Request Help') }}
                        </a>
                    </div>
                    <ul class="ls-hero-trust" aria-label="{{ __('Local Service Trust Label') }}">
                        <li><i class="bi bi-clock-history" aria-hidden="true"></i>{{ __('Local Service Trust 1') }}</li>
                        <li><i class="bi bi-patch-check-fill" aria-hidden="true"></i>{{ __('Local Service Trust 2') }}</li>
                        <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{{ __('Local Service Trust 3', ['city' => $city]) }}</li>
                    </ul>
                </div>

                <figure class="ls-hero-visual">
                    <img src="{{ $heroImageUrl }}" alt="{{ $title }}" fetchpriority="high" loading="eager" decoding="async">
                </figure>
            </div>
        </div>
    </section>

    @include('partials.restoration-credentials')

    <nav class="ls-jumpnav" aria-label="{{ __('Local Service Page Navigation') }}">
        <div class="container">
            <span>{{ __('Local Service On This Page') }}</span>
            <a href="#service-overview">{{ __('Local Service Overview Link') }}</a>
            <a href="#service-guide">{{ __('Local Service Guide Link') }}</a>
            <a href="#google-reviews">{{ __('Local Service Reviews Link') }}</a>
            <a href="#contact-form-section">{{ __('Local Service Contact Link') }}</a>
        </div>
    </nav>

    <section class="ls-overview" id="service-overview" aria-labelledby="local-service-answer-title">
        <div class="container ls-overview-grid">
            <div class="ls-overview-heading">
                <p class="ls-section-label">{{ __('Local Service Quick Answer') }}</p>
                <h2 id="local-service-answer-title">{{ __('Local Service Quick Answer Title', ['city' => $city]) }}</h2>
            </div>
            <div class="ls-answer-card">
                <p>{{ $subtitle }}</p>
                <div>
                    <span><i class="bi bi-telephone-fill" aria-hidden="true"></i>{{ __('Local Service Direct Line') }}</span>
                    <a href="tel:+16048003900">604-800-3900</a>
                </div>
            </div>
        </div>
    </section>

    <section class="ls-content-section" id="service-guide">
        <div class="container ls-content-grid">
            <article class="ls-main-content" aria-label="{{ $title }}">
                <div class="ls-content-intro">
                    <p class="ls-section-label">{{ __('Local Service Local Guide') }}</p>
                    <span>{{ __('Local Service Updated') }} <time datetime="{{ $localService->updated_at->toDateString() }}">{{ $localService->updated_at->translatedFormat('F j, Y') }}</time></span>
                </div>
                <div class="ls-richtext">
                    {!! $content !!}
                </div>

                <aside class="ls-inline-cta" aria-label="{{ __('Local Service Help CTA Label') }}">
                    <div>
                        <span>{{ __('Local Service Emergency') }}</span>
                        <h2>{{ __('Local Service Bottom CTA Title', ['city' => $city]) }}</h2>
                    </div>
                    <div class="ls-inline-actions">
                        <a class="ls-button ls-button-dark" href="tel:+16048003900"><i class="bi bi-telephone-fill" aria-hidden="true"></i>604-800-3900</a>
                        <a class="ls-text-link" href="#contact-form-section">{{ __('Local Service Request Help') }}</a>
                    </div>
                </aside>

                <div class="ls-share" aria-label="{{ __('Local Service Share Label') }}">
                    <strong>{{ __('Local Service Share Label') }}</strong>
                    <div>
                        <button type="button" onclick="shareOnFacebook()" aria-label="{{ __('Share on Facebook') }}"><i class="bi bi-facebook" aria-hidden="true"></i></button>
                        <button type="button" onclick="shareOnWhatsApp()" aria-label="{{ __('Share on WhatsApp') }}"><i class="bi bi-whatsapp" aria-hidden="true"></i></button>
                        <button type="button" onclick="shareOnTwitter()" aria-label="{{ __('Share on Twitter') }}"><i class="bi bi-twitter-x" aria-hidden="true"></i></button>
                    </div>
                </div>
            </article>

            <aside class="ls-sidebar" aria-label="{{ __('Local Service Sidebar Label') }}">
                <div class="ls-sidebar-inner">
                    <section class="ls-sidebar-card ls-help-card">
                        <span>{{ __('Local Service Emergency') }}</span>
                        <h2>{{ __('Local Service Sidebar CTA Title') }}</h2>
                        <p>{{ __('Local Service Sidebar CTA Text', ['city' => $city]) }}</p>
                        <a href="tel:+16048003900"><i class="bi bi-telephone-fill" aria-hidden="true"></i>{{ __('HP Call') }}</a>
                        <a href="#contact-form-section"><i class="bi bi-chat-square-text" aria-hidden="true"></i>{{ __('Local Service Request Help') }}</a>
                    </section>

                    @if ($fullAddress)
                        <section class="ls-sidebar-card ls-location-card">
                            <div class="ls-sidebar-title"><span>{{ __('Local Service Local Presence') }}</span><h2>{{ $city }}</h2></div>
                            <address><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span>{{ $fullAddress }}</span></address>
                            <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">{{ __('Local Service View Map') }}</a>
                        </section>
                    @endif

                    @if ($relatedServices->isNotEmpty())
                        <section class="ls-sidebar-card">
                            <div class="ls-sidebar-title"><span>{{ __('Local Service More Local Help') }}</span><h2>{{ __('Local Service Related Title') }}</h2></div>
                            <div class="ls-related-list">
                                @foreach ($relatedServices as $relatedService)
                                    @php
                                        $relatedTitle = $isChinese ? $relatedService->title_zh : $relatedService->title_en;
                                        $relatedCity = $relatedService->address_locality ?: \Illuminate\Support\Str::headline($relatedService->city);
                                    @endphp
                                    <a href="{{ route('localservicesDetail', ['lang' => app()->getLocale(), 'city' => $relatedService->city, 'slug' => $relatedService->slug]) }}">
                                        <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span><strong>{{ $relatedTitle }}</strong><small>{{ $relatedCity }}</small></span>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <section class="ls-sidebar-card ls-language-card">
                        <div class="ls-sidebar-title"><span>{{ __('Blog Language Kicker') }}</span><h2>{{ __('Change Language') }}</h2></div>
                        <div id="google_translate_element"></div>
                    </section>
                </div>
            </aside>
        </div>
    </section>

    @include('partials.google-reviews', [
        'reviewKeys' => ['garnik-giloyan', 'nozar-kh', 'calzoner'],
        'reviewSectionTitle' => __('Local Service Review Title', ['city' => $city]),
        'reviewSectionLead' => __('Local Service Review Lead'),
        'reviewSectionClass' => 'ls-reviews',
    ])

    @include('partials.contact-form', [
        'source' => __('Local Service Contact Source', ['service' => $title]),
        'title' => __('Local Service Contact Title', ['city' => $city]),
        'subtitle' => __('Local Service Contact Subtitle'),
    ])

    @include('partials.ai-trust-links')
</div>
@endsection
