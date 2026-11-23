@extends('layouts.site')

@section('title', 'Főoldal')

@section('content')

    {{-- ============ 1. HERO: cím + a négy kérdés ============ --}}
    <section class="lp-hero">

        {{-- lebegő alapanyagok (csak dísz) --}}
        <span class="lp-float lp-f1">🍅</span>
        <span class="lp-float lp-f2">🥕</span>
        <span class="lp-float lp-f3">🧄</span>
        <span class="lp-float lp-f4">🍳</span>
        <span class="lp-float lp-f5">🥦</span>

        <div class="lp-hero-inner">
            <span class="lp-pill">🍳 A családi konyha segítője</span>

            <h1 class="lp-hero-title">Mit főzzünk ma?</h1>

            <div class="lp-pains">
                <div class="lp-pain">
                    <span class="lp-pain-icon">🤯</span>
                    <p>Azért vagy itt, mert eleged van abból, hogy folyton-folyvást neked kell kitalálnod, hogy mit egyen a család?</p>
                </div>

                <div class="lp-pain">
                    <span class="lp-pain-icon">🛒</span>
                    <p>Már a Tesco parkolóban vagy, de még mindig nem tudod, mit főzz?</p>
                </div>

                <div class="lp-pain">
                    <span class="lp-pain-icon">👦</span>
                    <p>A kisfiad nem hajlandó megenni semmit a ketchupon kívül?</p>
                </div>

                <div class="lp-pain">
                    <span class="lp-pain-icon">👵</span>
                    <p>Esetleg az anyósod végeláthatatlan elvárásait szeretnéd teljesíteni valami lenyűgöző finomsággal?</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ 2. VÁLASZ: kártya + a három mini-banner ============ --}}
    <section class="lp-answer">
        <p class="lp-answer-lead">Nem kell aggódnod, mert én segítek Neked!</p>
        <p class="lp-answer-text">Kezdjünk is neki! Mit szeretnél? Válassz az alábbiakból:</p>

        <div class="lp-minis">

            {{-- Keresés --}}
            <a href="{{ route('recipes.index') }}" class="lp-mini lp-mini-search">
                <span class="lp-mini-art">🔍</span>
                <h3>Keresek magam</h3>
                <p>Tudod, mire vágysz? Böngéssz a receptek között, és keress név alapján.</p>
                <span class="lp-mini-btn">Keresés →</span>
            </a>

            {{-- Random --}}
            <a href="{{ route('recipes.random') }}" class="lp-mini lp-mini-random">
                <span class="lp-mini-art">🎲</span>
                <h3>Random</h3>
                <p>Nincs ötleted? Dobjon ki a konyhatündér egy meglepetésreceptet!</p>
                <span class="lp-mini-btn">Meglepetés! →</span>
            </a>

            {{-- Hűtő --}}
            <a href="{{ route('pantry.index') }}" class="lp-mini lp-mini-fridge">
                <span class="lp-mini-ribbon">Javaslat: hamarosan</span>
                <span class="lp-mini-art">🧊</span>
                <h3>A hűtőm alapján</h3>
                <p>Abból főzünk, ami itthon van. Állítsd be, mi van a hűtődben!</p>
                <span class="lp-mini-btn">Hűtőm →</span>
            </a>

        </div>

        <a href="#mire-jo" class="lp-more">vagy görgess lejjebb, és tudd meg, mire jó az oldal ↓</a>
    </section>

    {{-- ============ 3. MIRE JÓ AZ OLDALUNK? ============ --}}
    <section class="lp-section" id="mire-jo">
        <h2 class="lp-heading">Mire jó az oldalunk?</h2>
        <p class="lp-text">
            Ez az oldal arra a mindennapi kérdésre ad választ, hogy mit egyen ma a család.
            Receptek, ötletek és egy kis rendszer a konyhádba, hogy ne neked kelljen mindig
            mindent kitalálnod.
        </p>

        <div class="lp-benefits">
            <div class="lp-benefit">
                <span class="lp-benefit-icon">💡</span>
                <h3>Ötlet pillanatok alatt</h3>
                <p>Keress név szerint, vagy bízd a sorsra, és már van is vacsora.</p>
            </div>

            <div class="lp-benefit">
                <span class="lp-benefit-icon">🧊</span>
                <h3>Kevesebb kidobott étel</h3>
                <p>Add meg, mi van a hűtődben és mikor jár le. A lista kiemeli, ami hamarosan lejár.</p>
            </div>

            <div class="lp-benefit">
                <span class="lp-benefit-icon">📖</span>
                <h3>Érthető receptek</h3>
                <p>Hozzávalók mennyiségekkel és lépésről lépésre elkészítési útmutató.</p>
            </div>

            <div class="lp-benefit">
                <span class="lp-benefit-icon">❤️</span>
                <h3>Kéznél a kedvenceid</h3>
                <p>Egy kattintással elmented, amit a család megszeretett.</p>
            </div>
        </div>
    </section>

    {{-- ============ 4. HOGYAN KELL HASZNÁLNI? ============ --}}
    <section class="lp-section lp-panel" id="hogyan">
        <h2 class="lp-heading">Hogyan működik?</h2>

        <ol class="lp-steps">
            <li>
                <span class="lp-step-num">1</span>
                <div>
                    <h3>Lépj be, vagy regisztrálj</h3>
                    <p>A receptek böngészéséhez nem kell fiók, de a hűtőhöz és a kedvencekhez igen.
                       Bejelentkezés után a menüben a Profil alatt találod őket.</p>

                    @guest
                        <div class="lp-step-actions">
                            <a href="{{ route('register') }}" class="btn">Regisztráció</a>
                            <a href="{{ route('login') }}" class="btn btn-light">Bejelentkezés</a>
                        </div>
                    @endguest
                </div>
            </li>

            <li>
                <span class="lp-step-num">2</span>
                <div>
                    <h3>Válaszd ki, hogyan keresel</h3>
                    <p>Keress magad a receptek között, kérj egy random receptet, vagy (hamarosan)
                       főzzünk abból, ami a hűtődben van.</p>
                </div>
            </li>

            <li>
                <span class="lp-step-num">3</span>
                <div>
                    <h3>Nyisd meg a receptet</h3>
                    <p>Megkapod a hozzávalókat mennyiséggel, az elkészítés lépéseit, és azt is, mennyi ideig tart.</p>
                </div>
            </li>

            <li>
                <span class="lp-step-num">4</span>
                <div>
                    <h3>Mentsd el a kedvencet</h3>
                    <p>Kattints a 🤍 szívre, és a recept bekerül a Kedvencek közé.</p>
                </div>
            </li>
        </ol>
    </section>

@endsection