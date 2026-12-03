
@extends('web._layouts.main')

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="section-label">{!! ($home_settings['hero']['label'] ?? '') ?: $default['hero']['label'] !!}</span>

                <h1 class="hero-title editorial-heading mt-3 d-flex align-items center gap-2">
                    {!! ($home_settings['hero']['title'] ?? '') ?: $default['hero']['title'] !!}
                    <span class="text-accent">{!! ($home_settings['hero']['accent'] ?? '') ?: $default['hero']['accent'] !!}</span>
                </h1>

                <p class="hero-description ">
                    {!! ($home_settings['hero']['description'] ?? '') ?: $default['hero']['description'] !!}
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a href="{{ route('web.articles') }}"
                    class="btn btn-dark btn-lg">
                        Explore Aricles
                        <span class="ms-2">&rarr;</span>
                    </a>

                    <a href="{{ route('web.about') }}"
                    class="btn btn-outline-dark btn-lg">
                        About Us
                    </a>

                </div>

                <div class="hero-note mt-3">

                    <span class="hero-note-line"><hr></span>

                    <span>{!! ($home_settings['hero']['note'] ?? '') ?: $default['hero']['note'] !!}</span>

                </div>

            </div>

            <div class="col-lg-6">
                @if(isset($editor_choice_articles[0]))
                    <a href="{{ route('web.article', ['id' => $editor_choice_articles[0]['id']]) }}" class="hero-image-link">
                        <div class="hero-image-wrapper">
                            <img src="{{ $editor_choice_articles[0]['image'] }}" alt="{{ $editor_choice_articles[0]['title'] }}" class="img-fluid hero-image">
                            <div class="hero-image-caption">
                                <span>EDITOR'S CHOICE</span>
                                <h5>{{ $editor_choice_articles[0]['title'] }}</h5>
                                <span class="hero-read-more">Read Article <i class="bi bi-arrow-up-right"></i></span>
                            </div>
                        </div>
                    </a>
                @else
                    <div class="hero-image-wrapper hero-empty-state">
                        <div class="text-center p-4">
                            <span class="empty-state-icon"><i class="bi bi-bookmark-star"></i></span>
                            <h4>Editor's Choice</h4>
                            <p>Our editors are preparing their selected stories. Check back soon!</p>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

<section class="featured-section section-padding">
    <div class="container">
        <div class="section-header mb-4">
            <div>
                <span class="section-label">
                    {!! ($home_settings['featured']['label'] ?? '') ?: $default['featured']['label'] !!}
                </span>
                <h2 class="editorial-heading section-title mt-2">
                    {!! ($home_settings['featured']['title'] ?? '') ?: $default['featured']['title'] !!}
                </h2>
            </div>
        </div>

        @if(count($featured_articles) > 0)
            <div id="featuredCarousel" class="carousel slide featured-carousel" data-bs-ride="carousel" data-bs-interval="5000" data-bs-touch="true">
                @if(count($featured_articles) > 1)
                    <div class="carousel-indicators">
                        @foreach($featured_articles as $index => $article)
                            <button type="button" data-bs-target="#featuredCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" {{ $index === 0 ? 'aria-current=true' : '' }} aria-label="Slide {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="carousel-inner">
                    @foreach($featured_articles as $index => $article)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="featured-card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-lg-6">
                                        <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="featured-card-image">
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="featured-card-content">
                                            <span class="article-category">{{ $article['category'] }}</span>
                                            <h3 class="editorial-heading featured-title mt-3">{{ $article['title'] }}</h3>
                                            <p class="article-excerpt mt-3">{{ $article['excerpt'] }}</p>
                                            <div class="article-meta mt-4">
                                                By {{ $article['author'] }}
                                                <span class="mx-2">·</span>
                                                {{ $article['date'] }}
                                            </div>
                                            <a href="{{ route('web.article', ['id' => $article['id']]) }}" class="read-more-link mt-4 d-inline-block">
                                                Read Full Story <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if(count($featured_articles) > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                @endif
            </div>
        @else
            <div class="featured-empty-state">
                <div class="featured-empty-content">
                    <span class="empty-state-icon"><i class="bi bi-stars"></i></span>
                    <span class="section-label">COMING SOON</span>
                    <h3 class="editorial-heading mt-3">Stories Worth Highlighting</h3>
                    <p>We haven't selected any featured articles yet. In the meantime, explore our latest stories and discover something interesting to read.</p>
                    <a href="{{ route('web.articles') }}" class="btn btn-dark mt-3">
                        Explore Articles <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>


<section class="latest-section section-padding">
    <div class="container">

        <div class="d-flex flex-column flex-md-row
                    justify-content-between align-items-md-end mb-5">

            <div>
                <span class="section-label">
                    {!! ($home_settings['latest']['label'] ?? '') ?: $default['latest']['label'] !!}
                </span>

                <h2 class="editorial-heading section-title mt-2">
                    {!! ($home_settings['latest']['title'] ?? '') ?: $default['latest']['title'] !!}
                </h2>

                <p class="section-description mb-0">
                    {!! ($home_settings['latest']['description'] ?? '') ?: $default['latest']['description'] !!}
                </p>
            </div>

            <a href="{{ route('web.articles') }}"
               class="view-all-link mt-3 mt-md-0">
                View All Articles &rarr;
            </a>

        </div>

        <div class="row g-4">

            @forelse(array_slice($articles, 0, 6) as $article) 

                <div class="col-md-6 col-lg-4">

                    <article class="article-card h-100">

                        <a href="{{ route('web.article', ['id' => $article['id']]) }}">
                            <div class="article-image-wrapper">
                                <img
                                    src="{{ $article['image'] }}"
                                    alt="{{ $article['title'] }}"
                                    class="article-image"
                                    loading="lazy"
                                >
                                <span class="image-overlay">
                                    <i class="bi bi-arrow-up-right"></i>
                                </span>
                            </div>
                        </a>

                        <div class="article-card-body">

                            <span class="article-category">
                                {{ $article['category'] }}
                            </span>

                            <h3 class="article-card-title mt-2">
                                <a href="{{ route('web.article', ['id' => $article['id']]) }}">
                                    {{ $article['title'] }}
                                </a>
                            </h3>

                            <p class="article-excerpt mt-2">
                                {{ $article['excerpt'] }}
                            </p>

                            <div class="article-card-footer">
                                <a href="{{ route('web.article', ['id' => $article['id']]) }}"class="article-read-more">
                                     Read Article
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>

                        </div>

                    </article>

                </div>

                @empty
                    <div class="col-12">
                        <p class="text-center py-4">
                            No articles available yet. Check back soon!
                        </p>
                    </div>

            @endforelse

        </div>

    </div>
</section>

<section class="newsletter-section">
    <div class="container">

        <div class="newsletter-content text-center">

            <span class="section-label">
                {!! ($home_settings['newsletter']['label'] ?? '') ?: $default['newsletter']['label'] !!}
            </span>

            <h2 class="editorial-heading mt-3">
                {!! ($home_settings['newsletter']['title'] ?? '') ?: $default['newsletter']['title'] !!}
            </h2>

            <p class="newsletter-description mt-3">
                {!! ($home_settings['newsletter']['description'] ?? '') ?: $default['newsletter']['description'] !!}
            </p>

            <a href="{{ route('web.articles') }}"
               class="btn btn-dark mt-3">
                Start Reading &rarr;
            </a>

        </div>

    </div>
</section>

@endsection

@section('page-styles')
<style>
    .hero-image-wrapper {
    position: relative !important;
    width: 100%;
    height: 480px;
    overflow: hidden;
    border-radius: 8px;
    }

    .hero-image-wrapper img.hero-image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .hero-image-link {
        display: block;
        text-decoration: none;  
    }

    .hero-image-caption {
        position: absolute !important;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 2;
        padding: 35px 25px 25px;
        color: #FFFFFF;
        background: linear-gradient(
            to bottom,
            transparent,
            rgba(0, 0, 0, 0.9)
        );
    }

    .hero-image-caption span {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }

    .hero-image-caption h5 {
        font-size: 1.4rem;
        line-height: 1.4;
    }

    .hero-read-more {
        margin-top: 12px;
        color: #fff;
    }

    .hero-read-more {
        margin-top: 12px;
        color: #fff;
    }

    .hero-empty-state {
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f4f1eb, #e8e2d8);
        color: var(--primary-color);
        padding: 30px;
    }

    .hero-empty-state h4 {
        font-family: Georgia, serif;
        font-size: 1.6rem;
        margin: 18px 0 10px;
    }

    .hero-empty-state p {
        max-width: 320px;
        margin: 0 auto;
        color: var(--muted-color);
        line-height: 1.7;
    }

    .empty-state-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.85);
        color: var(--accent-color);
        font-size: 1.6rem;
    }

    .featured-empty-state {
        min-height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 25px;
        text-align: center;
        border: 1px solid var(--border-color);
        border-radius: 14px;
        background: linear-gradient(135deg, #f8f7f4, #eeeae2);
    }

    .hero-section{
        margin-bottom: 60px;
    }

    .featured-section {
        background-color: #fff;
    }

    .featured-empty-content {
        max-width: 550px;
    }

    .featured-empty-content .section-label {
        display: block;
        margin-top: 20px;
    }

    .featured-empty-content h3 {
        color: var(--primary-color);
        font-size: clamp(1.7rem, 4vw, 2.5rem);
    }

    .featured-empty-content p {
        margin: 15px auto 0;
        max-width: 480px;
        color: var(--muted-color);
        line-height: 1.8;
    }

    .featured-carousel .carousel-indicators {
        bottom: 12px;
    }

    .featured-carousel .carousel-control-prev,
    .featured-carousel .carousel-control-next {
        width: 8%;
    }

    .featured-card {
        width: 100%;
        overflow: hidden;
        background-color: #FFFFFF;
        border: 2px solid var(--border-color);
        border-radius: 8px;
    }

    .featured-card .row {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
    }

    .featured-card .row > .col-lg-6 {
        flex: 0 0 50%;
        width: 50%;
        max-width: 50%;
    }

    .featured-card-image {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 430px;
        max-height: 430px;
        object-fit: cover;
        object-position: center;
    }

    .featured-card-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 100%;
        min-height: 430px;
        padding: 40px;
        background-color: #FFFFFF;
    }

    .featured-title {
        color: var(--primary-color);
    }

    .featured-card-content .article-excerpt {
        max-width: 450px;
    }

    .latest-section .row {
    align-items: stretch;
    }

    .latest-section .row > [class*="col-"] {
        display: flex;
        min-width: 0;
    }

    .article-card {
        display: flex;
        flex-direction: column;
        width: 100%;
        min-width: 0;
        height: 100%;
        overflow: hidden;
        border: 1px solid var(--border-color);
        border-radius: 14px;
        background: #ffffff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .article-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.09);
    }

    .article-image-link {
        display: block;
        overflow: hidden;
        text-decoration: none;
    }

    .article-image-wrapper {
        position: relative;
        width: 100%;
        height: 240px;
        flex-shrink: 0;
        overflow: hidden;
        background: #f1f2f4;
    }

    .article-excerpt {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 1;
        min-height: 5.1em;
    }

    .article-image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.5s ease;
    }

    .article-card:hover .article-image {
        transform: scale(1.07);
    }

    .image-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.25);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .image-overlay i {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--primary-color);
        font-size: 1.2rem;
    }

    .article-card:hover .image-overlay {
        opacity: 1;
    }

    .article-card-body {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        min-width: 0;
        padding: 25px;
    }
    .article-category {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 13px;
        color: var(--accent-color);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .article-card-title {
        margin-bottom: 12px;
        font-size: 1.2rem;
        font-weight: 700;
        line-height: 1.4;
    }

    .article-card-title a {
        color: var(--primary-color);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .article-card-title a:hover {
        color: var(--accent-color);
    }

    .article-card-description {
        flex-grow: 1;
        margin-bottom: 25px;
        color: var(--muted-color);
        font-size: 0.9rem;
        line-height: 1.7;
    }

    .article-card-footer {
        margin-top: auto;
        padding-top: 18px;
        border-top: 1px solid var(--border-color);
    }

    .article-read-more {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--primary-color);
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .article-read-more:hover {
        gap: 15px;
        color: var(--accent-color);
    }

    .newsletter-section{
        background-color: #fff;
        padding: 90px 0;
    }

    @media (max-width: 768px) {
        .hero-image-wrapper {
            height: 350px;
        }

        .featured-card .row > .col-lg-6 {
            flex: 0 0 100%;
            width: 100%;
            max-width: 100%;
        }

        .featured-card-image {
            height: 300px;
            min-height: 300px;
            max-height: 300px;
        }

        .featured-card-content {
            min-height: auto;
            padding: 30px 25px;
        }

        .hero-empty-state {
            height: 300px;
        }

        .featured-empty-state {
            min-height: 300px;
            padding: 40px 20px;
        }

    }

    @media (min-width: 768px) and (max-width: 992px) {

        .hero-image-wrapper {
            height: 400px;
        }

        .featured-card-image {
            min-height: 400px;
            max-height: 400px;
        }

        .featured-card-content {
            min-height: 400px;
            padding: 25px;
        }

        @media (max-width: 576px) {
        .article-image-wrapper,
        .article-card img.article-image {
            height: 210px;
        }
    }
}

    </style>
@endsection