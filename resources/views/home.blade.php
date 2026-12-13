<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123f37">
    <title>مطبخ ایرانی سیرموک | منوی غذا</title>
    <style>
        @font-face {
            font-family: Peyda;
            src: url('{{ asset('home_files/fonts/woff2/PeydaWebFaNum-Regular.woff2') }}') format('woff2');
            font-style: normal;
            font-weight: 400;
            font-display: swap;
        }

        @font-face {
            font-family: Peyda;
            src: url('{{ asset('home_files/fonts/woff2/PeydaWebFaNum-Bold.woff2') }}') format('woff2');
            font-style: normal;
            font-weight: 700;
            font-display: swap;
        }

        :root {
            color-scheme: light;
            font-family: Peyda, sans-serif;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background: #f7f6f1;
            color: #1d2925;
            --green: #123f37;
            --green-light: #23594e;
            --gold: #efbd65;
            --muted: #79837d;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
        }

        a {
            color: inherit;
        }

        .shell {
            margin-inline: auto;
            max-width: 1160px;
            padding-inline: 24px;
            width: 100%;
        }

        .site-header {
            background: rgb(255 255 255 / 90%);
            border-bottom: 1px solid #e8e8e0;
            position: sticky;
            top: 0;
            z-index: 5;
            backdrop-filter: blur(14px);
        }

        .header-inner {
            align-items: center;
            display: flex;
            justify-content: space-between;
            min-height: 78px;
        }

        .brand {
            align-items: center;
            color: var(--green);
            display: inline-flex;
            gap: 12px;
            text-decoration: none;
        }

        .brand img {
            height: 48px;
            object-fit: contain;
            width: 48px;
        }

        .brand-name {
            font-size: 1.12rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .brand-caption {
            color: var(--muted);
            display: block;
            font-size: .78rem;
            font-weight: 400;
            margin-top: 2px;
        }

        .header-call,
        .hero-call {
            align-items: center;
            background: var(--green);
            border-radius: 999px;
            color: #fff;
            display: inline-flex;
            font-size: .9rem;
            font-weight: 700;
            gap: 9px;
            justify-content: center;
            padding: 11px 18px;
            text-decoration: none;
            transition: background .2s ease, transform .2s ease;
        }

        .header-call:hover,
        .hero-call:hover {
            background: var(--green-light);
            transform: translateY(-2px);
        }

        .header-call svg,
        .hero-call svg {
            height: 18px;
            width: 18px;
        }

        .hero {
            align-items: center;
            background:
                radial-gradient(ellipse at 82% 18%, rgb(240 195 113 / 12%), transparent 32%),
                linear-gradient(120deg, #123f37, #1d5147);
            border-radius: 28px;
            color: #fff;
            display: grid;
            gap: 36px;
            grid-template-columns: 1.05fr .95fr;
            margin-top: 28px;
            min-height: 360px;
            overflow: hidden;
            padding: 38px 44px;
            position: relative;
        }

        .hero::after {
            border: 1px solid rgb(255 255 255 / 8%);
            border-radius: 50%;
            content: "";
            height: 330px;
            inset-inline-start: -100px;
            position: absolute;
            top: -190px;
            width: 330px;
        }

        .hero-copy {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            align-items: center;
            color: #f4d28f;
            display: inline-flex;
            font-size: .9rem;
            gap: 8px;
            margin-bottom: 12px;
        }

        .eyebrow::before {
            background: var(--gold);
            border-radius: 50%;
            content: "";
            height: 7px;
            width: 7px;
        }

        .hero h1 {
            font-size: clamp(2rem, 4vw, 3.1rem);
            letter-spacing: -.04em;
            line-height: 1.35;
            margin: 0;
            max-width: 520px;
        }

        .hero-copy p {
            color: #d4e0db;
            font-size: 1.05rem;
            line-height: 1.9;
            margin: 12px 0 24px;
            max-width: 440px;
        }

        .hero-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-call {
            background: var(--gold);
            color: #27382f;
        }

        .hero-call:hover {
            background: #f5cf83;
        }

        .menu-link {
            color: #f1f5f2;
            font-size: .95rem;
            padding: 10px 12px;
            text-decoration: none;
        }

        .hero-photo {
            align-self: stretch;
            min-height: 280px;
            position: relative;
        }

        .hero-photo::before {
            border: 1px solid rgb(255 255 255 / 25%);
            border-radius: 22px;
            content: "";
            inset: 14px -14px -14px 14px;
            position: absolute;
        }

        .hero-photo img {
            border: 5px solid rgb(255 255 255 / 90%);
            border-radius: 22px;
            height: 100%;
            inset: 0;
            object-fit: cover;
            position: absolute;
            transform: rotate(-2deg);
            width: 100%;
        }

        .menu-section {
            padding-block: 54px 84px;
            scroll-margin-top: 96px;
        }

        .menu-heading {
            align-items: end;
            display: flex;
            gap: 24px;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .section-kicker {
            color: #9a7441;
            font-size: .87rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .menu-heading h2 {
            color: #1c3029;
            font-size: clamp(1.5rem, 3vw, 2rem);
            line-height: 1.4;
            margin: 0;
        }

        .menu-count {
            color: var(--muted);
            font-size: .92rem;
            margin: 5px 0 0;
        }

        .search {
            align-items: center;
            background: #fff;
            border: 1px solid #e7e7df;
            border-radius: 14px;
            color: #748078;
            display: flex;
            gap: 10px;
            max-width: 300px;
            padding: 0 14px;
            transition: border-color .2s ease, box-shadow .2s ease;
            width: 100%;
        }

        .search:focus-within {
            border-color: #83a89b;
            box-shadow: 0 0 0 3px rgb(18 63 55 / 8%);
        }

        .search svg {
            flex: 0 0 19px;
            height: 19px;
            width: 19px;
        }

        .search input {
            background: transparent;
            border: 0;
            color: #1d2925;
            font: inherit;
            outline: 0;
            padding: 13px 0;
            width: 100%;
        }

        .search input::placeholder {
            color: #98a09a;
        }

        .product-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .product {
            background: #fff;
            border: 1px solid #ecebe4;
            border-radius: 19px;
            box-shadow: 0 7px 22px rgb(40 49 43 / 4%);
            min-width: 0;
            overflow: hidden;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .product:hover {
            box-shadow: 0 14px 32px rgb(40 49 43 / 10%);
            transform: translateY(-4px);
        }

        .product-image {
            aspect-ratio: 1.45;
            background: #eee9dc;
            overflow: hidden;
            position: relative;
        }

        .product-image > img {
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
            width: 100%;
        }

        .product:hover .product-image > img {
            transform: scale(1.045);
        }

        .image-fallback {
            align-items: center;
            background:
                radial-gradient(ellipse at 25% 15%, rgb(255 255 255 / 80%), transparent 37%),
                linear-gradient(145deg, #eee9dc, #e1e9df);
            color: #53766a;
            display: flex;
            flex-direction: column;
            gap: 4px;
            height: 100%;
            justify-content: center;
        }

        .image-fallback svg {
            height: 80px;
            width: 80px;
        }

        .image-fallback span {
            font-size: .78rem;
        }

        .product-content {
            padding: 15px 16px 16px;
        }

        .product h3 {
            color: #25352e;
            font-size: 1.05rem;
            line-height: 1.5;
            margin: 0 0 14px;
            min-height: 1.5em;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .product-footer {
            align-items: center;
            border-top: 1px solid #f0efe9;
            display: flex;
            gap: 8px;
            justify-content: space-between;
            padding-top: 12px;
        }

        .price-label {
            color: #9a7441;
            display: block;
            font-size: .72rem;
            margin-bottom: 1px;
        }

        .price {
            color: var(--green);
            font-size: .98rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-link {
            align-items: center;
            background: #edf4ef;
            border-radius: 999px;
            color: var(--green);
            display: inline-flex;
            font-size: .8rem;
            font-weight: 700;
            gap: 5px;
            padding: 8px 11px;
            text-decoration: none;
            transition: background .2s ease;
            white-space: nowrap;
        }

        .order-link:hover {
            background: #dcebe1;
        }

        .order-link svg {
            height: 15px;
            width: 15px;
        }

        .empty-state {
            background: #fff;
            border: 1px dashed #d9ded5;
            border-radius: 20px;
            color: var(--muted);
            padding: 52px 20px;
            text-align: center;
        }

        .empty-state svg {
            color: #83a89b;
            height: 42px;
            margin-bottom: 9px;
            width: 42px;
        }

        .empty-state p {
            margin: 0;
        }

        .site-footer {
            background: #102f29;
            color: #d5e0db;
            padding-block: 24px;
            text-align: center;
        }

        .site-footer strong {
            color: #f2c878;
        }

        .site-footer a {
            color: #fff;
            font-weight: 700;
            margin-inline-start: 5px;
            text-decoration: none;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 900px) {
            .product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .hero {
                gap: 26px;
                padding: 32px;
            }
        }

        @media (max-width: 640px) {
            .shell {
                padding-inline: 17px;
            }

            .header-inner {
                min-height: 68px;
            }

            .brand img {
                height: 42px;
                width: 42px;
            }

            .brand-name {
                font-size: 1rem;
            }

            .brand-caption {
                font-size: .7rem;
            }

            .header-call {
                font-size: .82rem;
                padding: 9px 12px;
            }

            .header-call svg {
                display: none;
            }

            .hero {
                border-radius: 22px;
                gap: 22px;
                grid-template-columns: 1fr;
                margin-top: 17px;
                padding: 27px 23px 24px;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero-copy p {
                font-size: .98rem;
                margin-block: 9px 18px;
            }

            .hero-photo {
                height: 190px;
                min-height: 0;
                margin-inline: 7px;
            }

            .hero-photo::before {
                inset: 9px -9px -9px 9px;
            }

            .menu-section {
                padding-block: 39px 56px;
            }

            .menu-heading {
                align-items: stretch;
                flex-direction: column;
                gap: 14px;
                margin-bottom: 17px;
            }

            .search {
                max-width: none;
            }

            .product-grid {
                gap: 12px;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product {
                border-radius: 15px;
            }

            .product-image {
                aspect-ratio: 1.1;
            }

            .image-fallback svg {
                height: 66px;
                width: 66px;
            }

            .product-content {
                padding: 11px 11px 12px;
            }

            .product h3 {
                font-size: .95rem;
                margin-bottom: 11px;
            }

            .product-footer {
                align-items: flex-start;
                flex-direction: column;
                gap: 9px;
                padding-top: 10px;
            }

            .price {
                font-size: .95rem;
            }

            .order-link {
                justify-content: center;
                width: 100%;
            }
        }

        @media (max-width: 360px) {
            .shell {
                padding-inline: 12px;
            }

            .brand img {
                height: 36px;
                width: 36px;
            }

            .brand {
                gap: 8px;
            }

            .brand-name {
                font-size: .9rem;
            }

            .brand-caption {
                display: none;
            }

            .product-grid {
                gap: 9px;
            }

            .product-content {
                padding-inline: 9px;
            }

            .header-call {
                padding-inline: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="صفحه اصلی مطبخ سیرموک">
                <img src="{{ asset('home_files/logomenu.png') }}" alt="">
                <span class="brand-name">
                    مطبخ ایرانی سیرموک
                    <span class="brand-caption">غذای خوش‌طعم، حال خوب</span>
                </span>
            </a>
            <a class="header-call" href="tel:09991921100">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M7.2 3.8 9.5 7.5 7.9 9.2c1.1 2.2 2.8 3.9 5 5l1.7-1.6 3.7 2.3-.6 3a1.8 1.8 0 0 1-2 1.4C9.4 18.4 5.6 14.6 4.7 8.3a1.8 1.8 0 0 1 1.4-2l1.1-2.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                تماس و سفارش
            </a>
        </div>
    </header>

    <main>
        <div class="shell">
            <section class="hero" aria-labelledby="hero-title">
                <div class="hero-copy">
                    <span class="eyebrow">سفره‌ای از طعم‌های ایرانی</span>
                    <h1 id="hero-title">عطر غذای خانگی،<br>با حال‌وهوای سیرموک</h1>
                    <p>با عشق آماده می‌کنیم؛ تازه، خوش‌طعم و درست مثل یک غذای به‌یادماندنی.</p>
                    <div class="hero-actions">
                        <a class="hero-call" href="tel:09991921100">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M7.2 3.8 9.5 7.5 7.9 9.2c1.1 2.2 2.8 3.9 5 5l1.7-1.6 3.7 2.3-.6 3a1.8 1.8 0 0 1-2 1.4C9.4 18.4 5.6 14.6 4.7 8.3a1.8 1.8 0 0 1 1.4-2l1.1-2.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            سفارش تلفنی
                        </a>
                        <a class="menu-link" href="#menu">دیدن منو ↓</a>
                    </div>
                </div>
                <div class="hero-photo">
                    <img src="{{ asset('home_files/foods/kababtabei.jpg') }}" alt="کباب تابه‌ای تازه و خوش‌طعم">
                </div>
            </section>

            <section class="menu-section" id="menu" aria-labelledby="menu-title">
                <div class="menu-heading">
                    <div>
                        <div class="section-kicker">با عشق از آشپزخانه ما</div>
                        <h2 id="menu-title">منوی سیرموک</h2>
                        <p class="menu-count">{{ $products->count() }} انتخاب خوشمزه برای شما</p>
                    </div>
                    @if ($products->isNotEmpty())
                        <label class="search">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7" />
                                <path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                            </svg>
                            <input id="productSearch" type="search" placeholder="دنبال چه غذایی هستید؟"
                                autocomplete="off" aria-label="جست‌وجو در منو">
                        </label>
                    @endif
                </div>

                @forelse ($products as $product)
                    @if ($loop->first)
                        <div class="product-grid" id="productGrid">
                    @endif
                    <article class="product" data-product-name="{{ $product->name }}">
                        <div class="product-image">
                            @if ($product->image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}"
                                    alt="{{ $product->name }}" loading="lazy">
                            @else
                                <div class="image-fallback" role="img"
                                    aria-label="تصویری برای {{ $product->name }} ثبت نشده است">
                                    <svg viewBox="0 0 100 100" fill="none" aria-hidden="true">
                                        <circle cx="50" cy="48" r="34" fill="#fffdf7" stroke="#d4ddd1" stroke-width="2" />
                                        <circle cx="50" cy="48" r="27" stroke="#e1e6dc" stroke-width="2" />
                                        <ellipse cx="50" cy="49" rx="17" ry="12" fill="#e9c27a" />
                                        <path d="M42 49c5-7 12-6 16 0-5 5-11 6-16 0Z" fill="#8ca77c" />
                                        <path d="M50 46c1-8 7-11 13-9-1 7-6 11-13 9Z" fill="#7f9b70" />
                                        <path d="M50 46c-5-7-11-7-15-3 3 6 8 8 15 3Z" fill="#a5b789" />
                                    </svg>
                                    <span>تصویر این غذا به‌زودی</span>
                                </div>
                            @endif
                        </div>
                        <div class="product-content">
                            <h3>{{ $product->name }}</h3>
                            <div class="product-footer">
                                <div>
                                    <span class="price-label">قیمت</span>
                                    <span class="price">{{ number_format($product->price) }} تومان</span>
                                </div>
                                <a class="order-link" href="tel:09991921100"
                                    aria-label="سفارش {{ $product->name }} با تماس تلفنی">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M7.2 3.8 9.5 7.5 7.9 9.2c1.1 2.2 2.8 3.9 5 5l1.7-1.6 3.7 2.3-.6 3a1.8 1.8 0 0 1-2 1.4C9.4 18.4 5.6 14.6 4.7 8.3a1.8 1.8 0 0 1 1.4-2l1.1-2.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    سفارش
                                </a>
                            </div>
                        </div>
                    </article>
                    @if ($loop->last)
                        </div>
                    @endif
                @empty
                    <div class="empty-state">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 8h16l-1.5 11h-13L4 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            <path d="M8 8a4 4 0 0 1 8 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M9 12v3m6-3v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                        <p>فعلاً محصولی برای نمایش نداریم؛ به‌زودی با منوی تازه برمی‌گردیم.</p>
                    </div>
                @endforelse
                <p class="empty-state" id="noSearchResults" hidden>غذایی با این نام پیدا نشد.</p>
            </section>
        </div>
    </main>

    <footer class="site-footer">
        <div class="shell">
            برای سفارش با ما تماس بگیرید:
            <a href="tel:09991921100" dir="ltr"><strong>09991921100</strong></a>
        </div>
    </footer>

    <script>
        const productSearch = document.getElementById('productSearch');
        const productCards = Array.from(document.querySelectorAll('.product'));
        const noSearchResults = document.getElementById('noSearchResults');

        productSearch?.addEventListener('input', () => {
            const query = productSearch.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            productCards.forEach((card) => {
                const matches = card.dataset.productName.toLocaleLowerCase().includes(query);
                card.hidden = !matches;
                visibleCount += matches ? 1 : 0;
            });

            noSearchResults.hidden = visibleCount > 0;
        });
    </script>
</body>

</html>
