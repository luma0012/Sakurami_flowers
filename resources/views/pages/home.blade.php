@extends('layouts.site')

@section('title', 'Sakurami Flowers')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    html, body {
        margin: 0;
        padding: 0;
        min-height: 100%;
    }

    body {
        overflow: hidden;
    }

    .home {
        width: 100%;
        height: 100vh;
        display: grid;
        grid-template-columns: 38% 62%;
    }

    .left-panel {
        position: relative;
        background: #faf7f0;
        height: 100%;
    }

    .menu-button {
        position: absolute;
        top: 30px;
        left: 35px;
        width: 30px;
        height: 25px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 2px 0;
        border: none;
        background: transparent;
        cursor: pointer;
        z-index: 10;
    }

    .menu-button span {
        display: block;
        width: 27px;
        height: 1.5px;
        background: #806c60;
        transition: transform .35s ease, opacity .25s ease;
    }

    .menu-button.active span:first-child {
        transform: translateY(9px) rotate(45deg);
    }

    .menu-button.active span:nth-child(2) {
        opacity: 0;
    }

    .menu-button.active span:last-child {
        transform: translateY(-9px) rotate(-45deg);
    }

    .menu-dropdown {
        position: absolute;
        top: 72px;
        left: 30px;
        width: 210px;
        padding: 12px 0;
        background: rgba(255, 250, 246, .97);
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(80, 55, 45, .13);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-12px);
        transition: opacity .35s ease,
                    transform .35s ease,
                    visibility .35s ease;
        z-index: 9;
    }

    .menu-dropdown.open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .menu-dropdown a,
    .menu-dropdown button {
        display: block;
        width: 100%;
        padding: 13px 20px;
        color: #806c60;
        text-decoration: none;
        text-align: left;
        font-size: 14px;
        background: transparent;
        border: none;
        cursor: pointer;
        transition: background .2s ease;
    }

    .menu-dropdown a:hover,
    .menu-dropdown button:hover {
        background: #f5e7e5;
    }

    .menu-divider {
        height: 1px;
        background: #eee2dc;
        margin: 7px 15px;
    }

    .logo-container {
        position: absolute;
        bottom: 35px;
        left: 50%;
        transform: translateX(-50%);
        width: 260px;
        max-width: 85%;
        display: flex;
        justify-content: center;
    }

    .logo-container img {
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    /* Painel das flores */

    .right-panel {
        position: relative;
        height: 100%;
        background-image: url('{{ asset('images/fundo-sakura.png') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px;
    }

    .carousel-container {
        width: 100%;
        max-width: 570px;
        position: relative;
    }

    .carousel-heading {
        text-align: center;
        color: #fffaf5;
        margin-bottom: 25px;
        text-shadow: 0 2px 10px rgba(50, 30, 30, .45);
    }

    .carousel-heading h2 {
        font-family: Georgia, serif;
        font-size: 30px;
        font-weight: normal;
        margin: 0 0 8px;
    }

    .carousel-heading p {
        font-size: 13px;
        letter-spacing: 1px;
        margin: 0;
    }

    .flower-card {
        display: none;
        width: 100%;
        max-width: 350px;
        margin: 0 auto;
        overflow: hidden;
        border-radius: 17px;
        background: #fffaf5;
        box-shadow: 13px 16px 0 rgba(65, 35, 39, .28),
                    0 15px 40px rgba(40, 20, 25, .28);
        animation: appear .45s ease;
    }

    .flower-card.active {
        display: block;
    }

    @keyframes appear {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .flower-photo {
        width: 100%;
        height: 190px;
        background: linear-gradient(135deg, #ead3d1, #f8e9df);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .flower-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .flower-placeholder {
        width: 105px;
        height: 130px;
        opacity: .9;
    }

    .flower-information {
        padding: 22px 25px 25px;
        text-align: center;
    }

    .flower-information h3 {
        font-family: Georgia, serif;
        font-size: 27px;
        font-weight: normal;
        color: #76545a;
        margin: 0 0 7px;
    }

    .flower-information .scientific-name {
        font-family: Georgia, serif;
        font-style: italic;
        font-size: 14px;
        color: #a58b88;
        margin: 0 0 13px;
    }

    .flower-information .flower-description {
        font-size: 13px;
        color: #806f69;
        line-height: 1.6;
        margin: 0 auto 16px;
        max-width: 420px;
    }

    .flower-link {
        display: inline-block;
        padding: 10px 23px;
        border: 1px solid #c99ba0;
        border-radius: 30px;
        color: #986b72;
        text-decoration: none;
        font-size: 12px;
        letter-spacing: .5px;
        transition: .3s;
    }

    .flower-link:hover {
        background: #c99ba0;
        color: white;
    }

    .carousel-controls {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 25px;
        margin-top: 30px;
    }

    .carousel-arrow {
        width: 40px;
        height: 40px;
        border: 1px solid rgba(255, 255, 255, .8);
        border-radius: 50%;
        background: rgba(255, 250, 245, .2);
        color: white;
        font-size: 23px;
        cursor: pointer;
        transition: .3s;
    }

    .carousel-arrow:hover {
        background: #fffaf5;
        color: #986b72;
    }

    .carousel-counter {
        color: white;
        font-size: 13px;
        letter-spacing: 2px;
        text-shadow: 0 2px 8px rgba(40, 20, 25, .5);
    }

    .empty-flowers {
        width: 100%;
        padding: 55px 30px;
        border-radius: 17px;
        background: rgba(255, 250, 245, .94);
        text-align: center;
        box-shadow: 13px 16px 0 rgba(65, 35, 39, .28);
    }

    .empty-flowers .empty-icon {
        display: block;
        width: 75px;
        height: 75px;
        margin: 0 auto 15px;
        opacity: .9;
    }

    .empty-flowers h3 {
        font-family: Georgia, serif;
        font-size: 25px;
        font-weight: normal;
        color: #76545a;
    }

    .empty-flowers p {
        color: #927e77;
        font-size: 13px;
        line-height: 1.7;
    }

    .empty-flowers a {
        display: inline-block;
        margin-top: 12px;
        padding: 11px 22px;
        border-radius: 25px;
        background: #c99ba0;
        color: white;
        text-decoration: none;
        font-size: 13px;
    }

    @media (max-width: 700px) {
        body {
            overflow: auto;
        }

        .home {
            min-height: 100vh;
            height: auto;
            grid-template-columns: 1fr;
            grid-template-rows: 190px minmax(500px, 1fr);
        }

        .left-panel {
            min-height: 190px;
        }

        .menu-button {
            left: 18px;
        }

        .menu-dropdown {
            left: 15px;
            width: 175px;
        }

        .logo-container {
            width: 180px;
            bottom: 15px;
        }

        .right-panel {
            min-height: 500px;
            padding: 25px 20px;
        }

        .carousel-heading h2 {
            font-size: 25px;
        }

        .flower-photo {
            height: 230px;
        }

        .flower-information {
            padding: 18px;
        }

        .flower-information h3 {
            font-size: 23px;
        }
    }
</style>
@endpush

@section('content')

<div class="home">

    <section class="left-panel">

        <button class="menu-button"
                id="menuButton"
                type="button"
                aria-label="Abrir menu"
                aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="menu-dropdown" id="menuDropdown">

            <a href="{{ route('home') }}">Home</a>

            <a href="{{ route('flowers.index') }}">
                Jardim da Comunidade
            </a>

            @auth
                <div class="menu-divider"></div>

                <a href="{{ route('flowers.my-garden') }}">
                    Meu Jardim
                </a>

                <a href="{{ route('flowers.create') }}">
                    Cadastrar uma flor
                </a>

                @if (Auth::user()->is_admin)
                    <a href="{{ route('admin.index') }}">
                        Administração
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}">
                    Meu perfil
                </a>

                <div class="menu-divider"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit">
                        Sair da conta
                    </button>
                </form>
            @else
                <div class="menu-divider"></div>

                <a href="{{ route('login') }}">Entrar</a>
                <a href="{{ route('register') }}">Criar conta</a>
            @endauth

        </nav>

        <div class="logo-container">
            <img
                src="{{ asset('images/Logotipo_Sakurami_flowers.png') }}"
                alt="Sakurami Flowers"
            >
        </div>

    </section>

    <section class="right-panel">

        <div class="carousel-container">

            <div class="carousel-heading">
                <h2>Jardim da Comunidade</h2>
                <p>Um universo de flores para descobrir</p>
            </div>

            @forelse ($flowers as $flower)

                <article class="flower-card {{ $loop->first ? 'active' : '' }}">

                    <div class="flower-photo">

                        @if ($flower->photo_path)
                            <img
                                src="{{ asset('storage/' . $flower->photo_path) }}"
                                alt="{{ $flower->name }}"
                            >
                        @else
                            <svg
                                class="flower-placeholder"
                                viewBox="0 0 120 150"
                                xmlns="http://www.w3.org/2000/svg"
                                role="img"
                                aria-label="Ilustração botânica de uma flor"
                            >
                                <g
                                    fill="none"
                                    stroke="#b98288"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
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

                                <path
                                    d="M60 140 Q55 144 51 142 M60 140 Q65 144 69 142"
                                    fill="none"
                                    stroke="#b98288"
                                    stroke-width="1.5"
                                />
                            </svg>
                        @endif

                    </div>

                    <div class="flower-information">

                        <h3>{{ $flower->name }}</h3>

                        @if ($flower->scientific_name)
                            <p class="scientific-name">
                                {{ $flower->scientific_name }}
                            </p>
                        @endif

                        @if ($flower->description)
                            <p class="flower-description">
                                {{ \Illuminate\Support\Str::limit($flower->description, 130) }}
                            </p>
                        @endif

                        <a
                            href="{{ route('flowers.show', $flower->id) }}"
                            class="flower-link"
                        >
                            Conhecer esta flor
                        </a>

                    </div>

                </article>

            @empty

                <div class="empty-flowers">

                    <svg
                        class="empty-icon"
                        viewBox="0 0 120 120"
                        xmlns="http://www.w3.org/2000/svg"
                        role="img"
                        aria-label="Ilustração de uma flor"
                    >

                        <g
                            fill="none"
                            stroke="#b98288"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >

                            <path d="M60 62 C60 78 60 92 60 108"/>
                            <path d="M60 91 C42 75 30 86 40 95 C47 101 55 96 60 91Z"/>
                            <path d="M60 98 C77 82 90 91 80 100 C73 106 65 102 60 98Z"/>

                            <path d="M60 62 C44 58 39 43 49 38 C55 35 59 44 60 50"/>
                            <path d="M60 62 C76 58 81 43 71 38 C65 35 61 44 60 50"/>
                            <path d="M60 62 C45 70 34 62 39 53 C44 45 54 53 60 57"/>
                            <path d="M60 62 C75 70 86 62 81 53 C76 45 66 53 60 57"/>

                            <path d="M60 59 C50 49 51 32 60 27 C69 32 70 49 60 59Z"/>
                            <circle cx="60" cy="62" r="4"/>
                        </g>
                    </svg>

                    <h3>Nosso jardim está florescendo...</h3>

                    <p>
                        Ainda não existem flores cadastradas.
                        Seja a primeira pessoa a adicionar uma flor
                        à nossa comunidade!
                    </p>

                    @auth
                        <a href="{{ route('flowers.create') }}">
                            Cadastrar minha primeira flor
                        </a>
                    @else
                        <a href="{{ route('register') }}">
                            Criar minha conta
                        </a>
                    @endauth

                </div>

            @endforelse

            @if ($flowers->count() > 1)

                <div class="carousel-controls">

                    <button
                        type="button"
                        class="carousel-arrow"
                        id="previousFlower"
                        aria-label="Flor anterior"
                    >
                        ‹
                    </button>

                    <span class="carousel-counter" id="flowerCounter">
                        01 / {{ str_pad($flowers->count(), 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <button
                        type="button"
                        class="carousel-arrow"
                        id="nextFlower"
                        aria-label="Próxima flor"
                    >
                        ›
                    </button>

                </div>

            @endif

        </div>

    </section>

</div>

<script>
    // Menu lateral
    const menuButton = document.getElementById('menuButton');
    const menuDropdown = document.getElementById('menuDropdown');

    if (menuButton && menuDropdown) {
        menuButton.addEventListener('click', function () {
            menuDropdown.classList.toggle('open');
            menuButton.classList.toggle('active');

            const aberto = menuDropdown.classList.contains('open');

            menuButton.setAttribute('aria-expanded', aberto);
        });

        document.addEventListener('click', function (event) {
            if (
                !menuButton.contains(event.target) &&
                !menuDropdown.contains(event.target)
            ) {
                menuDropdown.classList.remove('open');
                menuButton.classList.remove('active');
                menuButton.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Carrossel de flores
    const flowerCards = document.querySelectorAll('.flower-card');
    const previousFlower = document.getElementById('previousFlower');
    const nextFlower = document.getElementById('nextFlower');
    const flowerCounter = document.getElementById('flowerCounter');

    let currentFlower = 0;

    function showFlower(index) {
        if (flowerCards.length === 0) return;

        flowerCards[currentFlower].classList.remove('active');

        currentFlower = (index + flowerCards.length) % flowerCards.length;

        flowerCards[currentFlower].classList.add('active');

        if (flowerCounter) {
            const atual = String(currentFlower + 1).padStart(2, '0');
            const total = String(flowerCards.length).padStart(2, '0');

            flowerCounter.textContent = `${atual} / ${total}`;
        }
    }

    if (previousFlower && nextFlower) {
        previousFlower.addEventListener('click', function () {
            showFlower(currentFlower - 1);
        });

        nextFlower.addEventListener('click', function () {
            showFlower(currentFlower + 1);
        });
    }
</script>

@endsection
