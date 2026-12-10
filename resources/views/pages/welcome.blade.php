@extends('layouts.site')

@section('title', 'Sakurami Flowers | Um universo de flores')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        margin: 0;
        font-family: 'Figtree', sans-serif;
        background: #faf7f0;
        overflow-x: hidden;
    }

    /* FUNDO */

    .welcome-page {
        min-height: 100vh;
        position: relative;
        padding: 18px 20px 60px;
        overflow: hidden;
        background:
            linear-gradient(
                rgba(255, 248, 248, .24),
                rgba(255, 248, 248, .30)
            ),
            url('{{ asset('images/fundo-sakura.png') }}')
            center center / cover fixed;
    }

    /* PÉTALAS */

    .petals {
        position: fixed;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 5;
    }

    .petal {
        position: absolute;
        top: -30px;
        width: 13px;
        height: 17px;
        background: rgba(239, 180, 195, .75);
        border-radius: 2px 80% 2px 80%;
        animation: falling linear infinite;
        filter: blur(.3px);
    }

    .petal:nth-child(1) {
        left: 5%;
        animation-duration: 13s;
        animation-delay: 0s;
    }

    .petal:nth-child(2) {
        left: 16%;
        animation-duration: 17s;
        animation-delay: 3s;
    }

    .petal:nth-child(3) {
        left: 29%;
        animation-duration: 14s;
        animation-delay: 6s;
    }

    .petal:nth-child(4) {
        left: 43%;
        animation-duration: 19s;
        animation-delay: 1s;
    }

    .petal:nth-child(5) {
        left: 57%;
        animation-duration: 15s;
        animation-delay: 5s;
    }

    .petal:nth-child(6) {
        left: 70%;
        animation-duration: 18s;
        animation-delay: 2s;
    }

    .petal:nth-child(7) {
        left: 83%;
        animation-duration: 14s;
        animation-delay: 7s;
    }

    .petal:nth-child(8) {
        left: 95%;
        animation-duration: 20s;
        animation-delay: 4s;
    }

    @keyframes falling {
        0% {
            transform: translate3d(0, -30px, 0) rotate(0deg);
            opacity: 0;
        }

        10% {
            opacity: .8;
        }

        50% {
            transform: translate3d(45px, 50vh, 0) rotate(180deg);
        }

        90% {
            opacity: .7;
        }

        100% {
            transform: translate3d(-35px, 105vh, 0) rotate(360deg);
            opacity: 0;
        }
    }

    /* MENU */

    .welcome-nav {
        width: 100%;
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 35px;
        border: 1px solid rgba(255, 255, 255, .8);
        border-radius: 17px;
        background: rgba(255, 250, 250, .68);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        box-shadow: 0 5px 25px rgba(80, 45, 55, .09);
        position: relative;
        z-index: 10;
        animation: navAppear .9s ease both;
    }

    @keyframes navAppear {
        from {
            opacity: 0;
            transform: translateY(-25px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 42px;
    }

    .nav-links a {
        color: #40383b;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        position: relative;
        transition: color .3s;
    }

    .nav-links a::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 0;
        height: 2px;
        background: #c98f99;
        transition: width .3s ease;
    }

    .nav-links a:hover {
        color: #b97985;
    }

    .nav-links a:hover::after {
        width: 100%;
    }

    .nav-enter {
        padding: 12px 34px;
        border-radius: 30px;
        background: #c98f99;
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: .3s;
        box-shadow: 0 5px 13px rgba(125, 70, 80, .18);
    }

    .nav-enter:hover {
        background: #b97985;
        transform: translateY(-3px);
        box-shadow: 0 9px 18px rgba(125, 70, 80, .25);
    }

    /* APRESENTAÇÃO */

    .welcome-main {
        width: 100%;
        max-width: 1050px;
        margin: 45px auto 0;
        position: relative;
        z-index: 2;
    }

    .hero-card {
        padding: 48px 55px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, .85);
        border-radius: 23px;
        background: rgba(255, 250, 249, .70);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        box-shadow:
            0 12px 35px rgba(90, 55, 60, .12),
            inset 0 0 25px rgba(255, 255, 255, .35);
        animation: heroAppear 1s .2s ease both;
    }

    @keyframes heroAppear {
        from {
            opacity: 0;
            transform: translateY(35px) scale(.97);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .hero-eyebrow {
        display: inline-block;
        margin-bottom: 12px;
        color: #a87980;
        font-size: 12px;
        letter-spacing: 4px;
        text-transform: uppercase;
        animation: textAppear .8s .6s both;
    }

    .hero-title {
        margin: 0;
        color: #29252a;
        font-family: Georgia, serif;
        font-size: clamp(42px, 7vw, 72px);
        font-weight: normal;
        letter-spacing: 2px;
        animation: textAppear .8s .8s both;
    }

    .hero-subtitle {
        margin: 10px 0 18px;
        color: #55474b;
        font-size: clamp(19px, 3vw, 27px);
        font-weight: 500;
        animation: textAppear .8s 1s both;
    }

    .hero-description {
        max-width: 700px;
        margin: 0 auto;
        color: #66595c;
        font-size: 16px;
        line-height: 1.8;
        animation: textAppear .8s 1.2s both;
    }

    @keyframes textAppear {
        from {
            opacity: 0;
            transform: translateY(18px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 17px;
        margin-top: 32px;
        animation: textAppear .8s 1.4s both;
    }

    .hero-button {
        min-width: 190px;
        padding: 14px 25px;
        border-radius: 35px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: transform .3s, box-shadow .3s, background .3s;
    }

    .hero-button.primary {
        background: #c98f99;
        color: white;
        box-shadow: 0 7px 15px rgba(125, 70, 80, .20);
    }

    .hero-button.secondary {
        background: rgba(255, 255, 255, .95);
        color: #b47f87;
        box-shadow: 0 6px 15px rgba(80, 50, 50, .12);
    }

    .hero-button:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 22px rgba(100, 55, 65, .20);
    }

    .hero-button.primary:hover {
        background: #b97985;
    }

    /* CARTÕES */

    .features {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 23px;
        max-width: 850px;
        margin: 23px auto 0;
    }

    .feature-card {
        min-height: 185px;
        padding: 25px 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, .85);
        border-radius: 20px;
        background: rgba(255, 250, 249, .73);
        backdrop-filter: blur(13px);
        -webkit-backdrop-filter: blur(13px);
        box-shadow: 0 8px 25px rgba(90, 55, 60, .10);
        transition: transform .4s ease, box-shadow .4s ease;
        opacity: 0;
        animation: featureAppear .8s ease forwards;
    }

    .feature-card:nth-child(1) {
        animation-delay: 1.1s;
    }

    .feature-card:nth-child(2) {
        animation-delay: 1.35s;
    }

    .feature-card:nth-child(3) {
        animation-delay: 1.6s;
    }

    @keyframes featureAppear {
        from {
            opacity: 0;
            transform: translateY(35px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .feature-card:hover {
        transform: translateY(-9px);
        box-shadow: 0 16px 30px rgba(90, 55, 60, .17);
    }

    .feature-icon {
        width: 58px;
        height: 58px;
        margin-bottom: 12px;
        color: #80666a;
        transition: transform .4s ease, color .3s;
    }

    .feature-card:hover .feature-icon {
        transform: translateY(-5px) rotate(-7deg);
        color: #c17f8b;
    }

    .feature-card h3 {
        margin: 0 0 7px;
        color: #40383b;
        font-size: 16px;
        font-weight: 600;
    }

    .feature-card p {
        margin: 0;
        color: #786a6d;
        font-size: 13px;
        line-height: 1.5;
    }

    /* SOBRE */

    .about-section {
        max-width: 850px;
        margin: 100px auto 20px;
        padding: 45px 35px;
        text-align: center;
        border-radius: 22px;
        border: 1px solid rgba(255, 255, 255, .8);
        background: rgba(255, 250, 249, .75);
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 25px rgba(90, 55, 60, .10);
        opacity: 0;
        transform: translateY(30px);
        transition: opacity .8s ease, transform .8s ease;
    }

    .about-section.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .about-section h2 {
        margin: 0 0 15px;
        font-family: Georgia, serif;
        font-size: 32px;
        font-weight: normal;
        color: #76545a;
    }

    .about-section p {
        max-width: 650px;
        margin: 0 auto;
        color: #786a6d;
        font-size: 15px;
        line-height: 1.9;
    }

    /* RODAPÉ */

    .welcome-footer {
        position: relative;
        z-index: 2;
        padding: 40px 15px 10px;
        text-align: center;
        color: #66575a;
        font-size: 13px;
    }

    .welcome-footer span {
        color: #b97985;
    }

    /* RESPONSIVIDADE */

    @media (max-width: 700px) {
        .welcome-page {
            padding: 12px 12px 35px;
            background-attachment: scroll;
        }

        .welcome-nav {
            min-height: 65px;
            padding: 12px 17px;
        }

        .nav-links {
            gap: 15px;
        }

        .nav-links a {
            font-size: 12px;
        }

        .nav-enter {
            padding: 10px 17px;
            font-size: 12px;
        }

        .welcome-main {
            margin-top: 35px;
        }

        .hero-card {
            padding: 38px 20px;
        }

        .hero-description {
            font-size: 14px;
        }

        .features {
            grid-template-columns: 1fr;
            max-width: 350px;
        }

        .feature-card {
            min-height: 150px;
        }

        .about-section {
            margin-top: 60px;
            padding: 35px 20px;
        }
    }

    @media (max-width: 420px) {
        .nav-links {
            gap: 10px;
        }

        .nav-links a {
            font-size: 11px;
        }

        .nav-enter {
            padding: 9px 12px;
        }

        .hero-title {
            font-size: 39px;
        }

        .hero-button {
            width: 100%;
        }
    }

    /* ACESSIBILIDADE */

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }

        .petals {
            display: none;
        }

        .feature-card,
        .about-section {
            opacity: 1;
            transform: none;
        }
    }
</style>
@endpush

@section('content')

<main class="welcome-page">

    <!-- Pétalas animadas -->
    <div class="petals" aria-hidden="true">
        <span class="petal"></span>
        <span class="petal"></span>
        <span class="petal"></span>
        <span class="petal"></span>
        <span class="petal"></span>
        <span class="petal"></span>
        <span class="petal"></span>
        <span class="petal"></span>
    </div>

    <!-- Menu -->
    <header class="welcome-nav">

        <nav class="nav-links">
            <a href="#inicio">INÍCIO</a>
            <a href="#sobre">SOBRE</a>
            <a href="{{ route('flowers.index') }}">EXPLORAR</a>
        </nav>

        <a href="{{ route('login') }}" class="nav-enter">
            ENTRAR
        </a>

    </header>

    <!-- Apresentação -->
    <div class="welcome-main" id="inicio">

        <section class="hero-card">

            <span class="hero-eyebrow">
                BEM-VINDA AO SEU UNIVERSO BOTÂNICO
            </span>

            <h1 class="hero-title">
                MEU JARDIM
            </h1>

            <h2 class="hero-subtitle">
                Um pequeno universo de flores cultivado por você
            </h2>

            <p class="hero-description">
                Descubra a beleza da sua coleção. Crie um catálogo
                pessoal das suas flores favoritas, explore novas espécies
                e descubra um espaço especial para cultivar seu amor
                pela natureza.
            </p>

            <div class="hero-actions">

                <a href="{{ route('register') }}" class="hero-button primary">
                    COMEÇAR AGORA
                </a>

                <a href="{{ route('flowers.index') }}" class="hero-button secondary">
                    EXPLORAR FLORES
                </a>

            </div>

        </section>

        <!-- Recursos -->
        <section class="features">

            <article class="feature-card">

                <svg class="feature-icon" viewBox="0 0 64 64"
                     fill="none" stroke="currentColor"
                     stroke-width="1.5" stroke-linecap="round">

                    <path d="M32 57V28"/>
                    <path d="M32 43C18 40 13 29 18 23C25 17 31 25 32 32"/>
                    <path d="M32 43C46 40 51 29 46 23C39 17 33 25 32 32"/>
                    <path d="M32 30C19 27 19 14 27 12C31 11 32 18 32 22"/>
                    <path d="M32 30C45 27 45 14 37 12C33 11 32 18 32 22"/>

                </svg>

                <h3>CATÁLOGO PESSOAL</h3>
                <p>Organize suas flores favoritas</p>

            </article>

            <article class="feature-card">

                <svg class="feature-icon" viewBox="0 0 64 64"
                     fill="none" stroke="currentColor"
                     stroke-width="1.5" stroke-linecap="round">

                    <path d="M32 57V30"/>
                    <path d="M32 45C18 40 14 30 19 25C25 20 31 28 32 34"/>
                    <path d="M32 45C46 40 50 30 45 25C39 20 33 28 32 34"/>
                    <path d="M32 32C19 28 20 14 28 12C32 11 32 20 32 24"/>
                    <path d="M32 32C45 28 44 14 36 12C32 11 32 20 32 24"/>
                    <path d="M23 57H41"/>

                </svg>

                <h3>GUIA BOTÂNICO</h3>
                <p>Conheça novas espécies de flores</p>

            </article>

            <article class="feature-card">

                <svg class="feature-icon" viewBox="0 0 64 64"
                     fill="none" stroke="currentColor"
                     stroke-width="1.5" stroke-linecap="round">

                    <path d="M32 57V35"/>
                    <path d="M32 45C21 41 17 34 21 30C26 26 31 33 32 38"/>
                    <path d="M32 45C43 41 47 34 43 30C38 26 33 33 32 38"/>
                    <circle cx="32" cy="19" r="5"/>
                    <circle cx="32" cy="8" r="4"/>
                    <circle cx="43" cy="14" r="4"/>
                    <circle cx="43" cy="26" r="4"/>
                    <circle cx="21" cy="14" r="4"/>
                    <circle cx="21" cy="26" r="4"/>

                </svg>

                <h3>INSPIRAÇÃO DIÁRIA</h3>
                <p>Novas ideias para seu jardim</p>

            </article>

        </section>

        <!-- Sobre -->
        <section class="about-section" id="sobre">

            <h2>Um lugar para florescer</h2>

            <p>
                O Sakurami Flowers nasceu para transformar o encanto
                pelas flores em uma experiência especial. Aqui, cada
                espécie pode ganhar sua própria história, cada coleção
                pode crescer no seu ritmo e cada descoberta pode ser
                guardada com carinho.
            </p>

        </section>

    </div>

    <footer class="welcome-footer">
        Feito com <span>♥</span> para quem encontra beleza nas flores.
        <br>
        Sakurami Flowers
    </footer>

</main>

<script>
    // Animação da seção Sobre ao aparecer na tela
    const aboutSection = document.querySelector('.about-section');

    if (aboutSection && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15
        });

        observer.observe(aboutSection);
    } else if (aboutSection) {
        aboutSection.classList.add('visible');
    }
</script>

@endsection
