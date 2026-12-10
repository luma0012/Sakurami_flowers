@extends('layouts.site')

@section('title', 'Jardim da Comunidade | Sakurami Flowers')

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
    }

    .community-page {
        min-height: 100vh;
        padding: 25px 35px 60px;
        background:
            linear-gradient(rgba(255, 248, 248, .30),
                            rgba(255, 248, 248, .40)),
            url('{{ asset('images/fundo-sakura.png') }}')
            center center / cover fixed;
    }

    /* MENU */

    .community-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 17px 30px;
        border: 1px solid rgba(255,255,255,.85);
        border-radius: 17px;
        background: rgba(255,250,250,.72);
        backdrop-filter: blur(15px);
        box-shadow: 0 5px 25px rgba(80,45,55,.10);
        animation: appearDown .8s ease both;
    }

    .community-nav a {
        color: #514448;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: color .3s;
    }

    .community-nav a:hover {
        color: #bd818c;
    }

    .community-nav .nav-home {
        padding: 10px 23px;
        border-radius: 25px;
        background: #c98f99;
        color: white;
    }

    .community-nav .nav-home:hover {
        background: #b97985;
        color: white;
    }

    /* CABEÇALHO */

    .community-header {
        max-width: 850px;
        margin: 65px auto 40px;
        padding: 38px 25px;
        text-align: center;
        border: 1px solid rgba(255,255,255,.85);
        border-radius: 22px;
        background: rgba(255,250,249,.76);
        backdrop-filter: blur(15px);
        box-shadow: 0 12px 35px rgba(90,55,60,.12);
        animation: appearUp .9s .15s ease both;
    }

    .community-header span {
        color: #b47f87;
        font-size: 12px;
        letter-spacing: 4px;
    }

    .community-header h1 {
        margin: 12px 0;
        color: #49383e;
        font-family: Georgia, serif;
        font-size: clamp(35px, 6vw, 53px);
        font-weight: normal;
    }

    .community-header p {
        margin: 0;
        color: #786a6d;
        font-size: 15px;
        line-height: 1.7;
    }

    /* GRADE DE FLORES */

    .flowers-grid {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
    }

    .flower-card {
        overflow: hidden;
        display: block;
        border: 1px solid rgba(255,255,255,.9);
        border-radius: 19px;
        background: rgba(255,250,249,.82);
        backdrop-filter: blur(13px);
        box-shadow: 0 8px 25px rgba(90,55,60,.11);
        text-decoration: none;
        transition: transform .4s ease, box-shadow .4s ease;
        animation: appearUp .8s ease both;
    }

    .flower-card:nth-child(2) {
        animation-delay: .12s;
    }

    .flower-card:nth-child(3) {
        animation-delay: .24s;
    }

    .flower-card:nth-child(4) {
        animation-delay: .36s;
    }

    .flower-card:hover {
        transform: translateY(-9px);
        box-shadow: 0 17px 32px rgba(90,55,60,.19);
    }

    .flower-image {
        width: 100%;
        height: 240px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #ead3d1, #f8e9df);
    }

    .flower-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s ease;
    }

    .flower-card:hover .flower-image img {
        transform: scale(1.06);
    }

    .flower-placeholder {
        width: 95px;
        height: 120px;
        opacity: .85;
    }

    .flower-info {
        padding: 22px;
        text-align: center;
    }

    .flower-info h2 {
        margin: 0 0 8px;
        color: #76545a;
        font-family: Georgia, serif;
        font-size: 25px;
        font-weight: normal;
    }

    .flower-info .scientific-name {
        margin: 0 0 13px;
        color: #a58b88;
        font-family: Georgia, serif;
        font-size: 14px;
        font-style: italic;
    }

    .flower-author {
        display: inline-block;
        margin-top: 5px;
        color: #927e77;
        font-size: 12px;
    }

    .flower-details {
        display: inline-block;
        margin-top: 17px;
        padding: 9px 21px;
        border: 1px solid #c99ba0;
        border-radius: 25px;
        color: #986b72;
        font-size: 12px;
        transition: .3s;
    }

    .flower-card:hover .flower-details {
        background: #c99ba0;
        color: white;
    }

    /* JARDIM VAZIO */

    .empty-garden {
        max-width: 620px;
        margin: 0 auto;
        padding: 55px 30px;
        text-align: center;
        border: 1px solid rgba(255,255,255,.9);
        border-radius: 22px;
        background: rgba(255,250,249,.82);
        backdrop-filter: blur(15px);
        box-shadow: 0 12px 35px rgba(90,55,60,.12);
        animation: appearUp .9s ease both;
    }

    .empty-garden h2 {
        color: #76545a;
        font-family: Georgia, serif;
        font-size: 27px;
        font-weight: normal;
    }

    .empty-garden p {
        color: #927e77;
        font-size: 14px;
        line-height: 1.8;
    }

    .empty-garden a {
        display: inline-block;
        margin-top: 15px;
        padding: 12px 25px;
        border-radius: 30px;
        background: #c98f99;
        color: white;
        text-decoration: none;
        transition: .3s;
    }

    .empty-garden a:hover {
        background: #b97985;
        transform: translateY(-3px);
    }

    /* ANIMAÇÕES */

    @keyframes appearDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes appearUp {
        from {
            opacity: 0;
            transform: translateY(25px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* RESPONSIVIDADE */

    @media (max-width: 850px) {
        .flowers-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .community-page {
            padding: 15px 13px 40px;
            background-attachment: scroll;
        }

        .community-nav {
            padding: 15px;
        }

        .community-header {
            margin: 40px auto 25px;
            padding: 30px 18px;
        }

        .flowers-grid {
            grid-template-columns: 1fr;
            max-width: 380px;
        }

        .flower-image {
            height: 230px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush

@section('content')

<main class="community-page">

    <header class="community-nav">

        <a href="{{ route('home') }}" class="nav-home">
            INÍCIO
        </a>

        <a href="{{ route('flowers.index') }}">
            JARDIM DA COMUNIDADE
        </a>

        @auth
            <a href="{{ route('flowers.my-garden') }}">
                MEU JARDIM
            </a>

            <a href="{{ route('flowers.create') }}">
                CADASTRAR FLOR
            </a>
        @else
            <a href="{{ route('login') }}">
                ENTRAR
            </a>
        @endauth

    </header>

    <section class="community-header">

        <span>SAKURAMI FLOWERS</span>

        <h1>Jardim da Comunidade</h1>

        <p>
            Um espaço onde cada flor tem sua própria história.
            Descubra espécies, conheça novas flores e explore
            as coleções compartilhadas pela comunidade.
        </p>

    </section>

    @if ($flowers->isEmpty())

        <section class="empty-garden">

            <h2>Nosso jardim ainda está florescendo...</h2>

            <p>
                Ainda não temos flores cadastradas.
                Que tal ser a primeira pessoa a compartilhar
                uma espécie com a comunidade?
            </p>

            @auth
                <a href="{{ route('flowers.create') }}">
                    Cadastrar uma flor
                </a>
            @else
                <a href="{{ route('register') }}">
                    Criar minha conta
                </a>
            @endauth

        </section>

    @else

        <section class="flowers-grid">

            @foreach ($flowers as $flower)

                <a href="{{ route('flowers.show', $flower) }}"
                   class="flower-card">

                    <div class="flower-image">

                        @if ($flower->photo_path)

                            <img
                                src="{{ asset('storage/' . $flower->photo_path) }}"
                                alt="{{ $flower->name }}"
                                loading="lazy"
                            >

                        @else

                            <svg class="flower-placeholder"
                                 viewBox="0 0 120 150"
                                 xmlns="http://www.w3.org/2000/svg"
                                 aria-label="Ilustração botânica de uma flor">

                                <g fill="none"
                                   stroke="#b98288"
                                   stroke-width="1.5"
                                   stroke-linecap="round"
                                   stroke-linejoin="round">

                                    <path d="M60 70 C60 95 59 120 60 140"/>
                                    <path d="M60 112 C43 92 25 100 35 113 C43 123 54 118 60 112Z"/>
                                    <path d="M60 126 C77 106 94 114 84 127 C77 135 66 132 60 126Z"/>
                                    <path d="M60 72 C44 67 35 51 46 43 C52 39 59 47 60 55"/>
                                    <path d="M60 72 C76 67 85 51 74 43 C68 39 61 47 60 55"/>
                                    <path d="M60 72 C45 79 30 72 34 61 C38 51 51 57 60 65"/>
                                    <path d="M60 72 C75 79 90 72 86 61 C82 51 69 57 60 65"/>
                                    <path d="M60 68 C49 58 50 40 60 34 C70 40 71 58 60 68Z"/>
                                    <circle cx="60" cy="69" r="5"/>

                                </g>

                            </svg>

                        @endif

                    </div>

                    <div class="flower-info">

                        <h2>{{ $flower->name }}</h2>

                        @if ($flower->scientific_name)
                            <p class="scientific-name">
                                {{ $flower->scientific_name }}
                            </p>
                        @endif

                        <span class="flower-author">
                            Compartilhada por {{ $flower->user->name }}
                        </span>

                        <br>

                        <span class="flower-details">
                            Conhecer esta flor
                        </span>

                    </div>

                </a>

            @endforeach

        </section>

    @endif

</main>

@endsection
