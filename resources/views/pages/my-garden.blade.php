@extends('layouts.site')

@section('title', 'Meu Jardim | Sakurami Flowers')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: 'Figtree', sans-serif;
        background: #faf7f0;
    }

    .my-garden-page {
        min-height: 100vh;
        padding: 55px 25px;
        background:
            linear-gradient(
                rgba(250, 247, 240, .48),
                rgba(250, 247, 240, .48)
            ),
            url('{{ asset('images/fundo-sakura.png') }}')
            center / cover fixed;
    }

    .garden-container {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
    }

    .garden-header {
        position: relative;
        padding: 40px 35px;
        margin-bottom: 35px;
        border: 1px solid rgba(255, 255, 255, .85);
        border-radius: 30px;
        background: rgba(250, 247, 240, .88);
        box-shadow: 0 12px 35px rgba(65, 45, 40, .12);
        text-align: center;
        backdrop-filter: blur(12px);
        animation: appear .8s ease both;
    }

    .garden-header h1 {
        margin: 0 0 12px;
        color: #76545a;
        font-family: Georgia, serif;
        font-size: clamp(35px, 6vw, 52px);
        font-weight: normal;
    }

    .garden-header p {
        margin: 0;
        color: #927e77;
        font-size: 15px;
        letter-spacing: .4px;
    }

    .garden-decoration {
        margin-top: 15px;
        color: #ce91a6;
        font-family: Georgia, serif;
        font-size: 22px;
        letter-spacing: 8px;
    }

    .garden-actions {
        display: flex;
        justify-content: center;
        margin-top: 25px;
    }

    .add-flower-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 13px 27px;
        border-radius: 30px;
        background: #c9909b;
        color: white;
        text-decoration: none;
        font-size: 14px;
        transition: .3s ease;
        box-shadow: 0 6px 15px rgba(150, 95, 110, .2);
    }

    .add-flower-button:hover {
        transform: translateY(-4px);
        background: #b77d8a;
        box-shadow: 0 10px 20px rgba(150, 95, 110, .25);
    }

    .success-message {
        padding: 15px 20px;
        margin-bottom: 25px;
        border: 1px solid #e6c4cf;
        border-radius: 15px;
        background: rgba(255, 250, 246, .95);
        color: #986b72;
        text-align: center;
        font-size: 14px;
        animation: appear .6s ease both;
    }

    .garden-section-title {
        margin: 35px 0 22px;
        color: #76545a;
        font-family: Georgia, serif;
        font-size: 25px;
        font-weight: normal;
        text-align: center;
    }

    .flowers-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 28px;
    }

    .flower-card {
        overflow: hidden;
        display: block;
        border: 1px solid rgba(255, 255, 255, .9);
        border-radius: 23px;
        background: rgba(250, 247, 240, .94);
        text-decoration: none;
        box-shadow: 0 10px 25px rgba(65, 45, 40, .13);
        transition: transform .35s ease, box-shadow .35s ease;
        animation: cardAppear .7s ease both;
    }

    .flower-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 35px rgba(65, 45, 40, .2);
    }

    .flower-photo {
        width: 100%;
        height: 230px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #ead3d1, #f8e9df);
    }

    .flower-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s ease;
    }

    .flower-card:hover .flower-photo img {
        transform: scale(1.06);
    }

    .flower-placeholder {
        width: 95px;
        height: 120px;
        opacity: .85;
    }

    .flower-information {
        padding: 23px 20px 25px;
        text-align: center;
    }

    .flower-information h2 {
        margin: 0 0 9px;
        color: #76545a;
        font-family: Georgia, serif;
        font-size: 24px;
        font-weight: normal;
    }

    .flower-information p {
        margin: 0;
        color: #a58b88;
        font-family: Georgia, serif;
        font-size: 14px;
        font-style: italic;
    }

    .flower-details {
        display: inline-block;
        margin-top: 17px;
        padding: 8px 18px;
        border: 1px solid #d6a7ae;
        border-radius: 25px;
        color: #986b72;
        font-size: 12px;
        transition: .3s ease;
    }

    .flower-card:hover .flower-details {
        background: #c9909b;
        color: white;
    }

    .empty-garden {
        padding: 55px 25px;
        border: 1px solid rgba(255, 255, 255, .9);
        border-radius: 25px;
        background: rgba(250, 247, 240, .92);
        text-align: center;
        box-shadow: 0 10px 30px rgba(65, 45, 40, .12);
        animation: appear .8s ease both;
    }

    .empty-garden svg {
        width: 95px;
        height: 120px;
        margin-bottom: 15px;
    }

    .empty-garden h2 {
        color: #76545a;
        font-family: Georgia, serif;
        font-size: 26px;
        font-weight: normal;
    }

    .empty-garden p {
        max-width: 440px;
        margin: 0 auto;
        color: #927e77;
        font-size: 14px;
        line-height: 1.8;
    }

    .empty-garden .add-flower-button {
        margin-top: 23px;
    }

    .community-link {
        display: block;
        width: fit-content;
        margin: 35px auto 0;
        color: #986b72;
        font-size: 13px;
        text-decoration: none;
        transition: .3s ease;
    }

    .community-link:hover {
        color: #bd8292;
        transform: translateY(-2px);
    }

    @keyframes appear {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes cardAppear {
        from {
            opacity: 0;
            transform: translateY(25px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 800px) {
        .flowers-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 550px) {
        .my-garden-page {
            padding: 25px 14px;
            background-attachment: scroll;
        }

        .garden-header {
            padding: 30px 18px;
            border-radius: 23px;
        }

        .flowers-grid {
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .flower-photo {
            height: 250px;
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

<main class="my-garden-page">

    <div class="garden-container">

        <header class="garden-header">

            <h1>Meu Jardim</h1>

            <p>
                Um cantinho especial para guardar suas flores.
            </p>

            <div class="garden-decoration">✿ ❀ ✿</div>

            <div class="garden-actions">
                <a
                    href="{{ route('flowers.create') }}"
                    class="add-flower-button"
                >
                    <span>＋</span>
                    Cadastrar nova flor
                </a>
            </div>

        </header>

        @if (session('success'))
            <div class="success-message">
                ✿ {{ session('success') }}
            </div>
        @endif

        @if ($flowers->isEmpty())

            <section class="empty-garden">

                <svg viewBox="0 0 120 150"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none"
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
                </svg>

                <h2>Seu jardim está esperando para florescer...</h2>

                <p>
                    Você ainda não cadastrou nenhuma flor.
                    Comece sua coleção e crie um espaço especial
                    para guardar suas descobertas botânicas.
                </p>

                <a
                    href="{{ route('flowers.create') }}"
                    class="add-flower-button"
                >
                    Cadastrar minha primeira flor
                </a>

            </section>

        @else

            <h2 class="garden-section-title">
                Minha coleção de flores
            </h2>

            <div class="flowers-grid">

                @foreach ($flowers as $flower)

                    <a
                        href="{{ route('flowers.show', $flower) }}"
                        class="flower-card"
                        style="animation-delay: {{ min($loop->index * 0.1, 0.6) }}s"
                    >

                        <div class="flower-photo">

                            @if ($flower->photo_path)

                                <img
                                    src="{{ asset('storage/' . $flower->photo_path) }}"
                                    alt="{{ $flower->name }}"
                                >

                            @else

                                <svg class="flower-placeholder"
                                     viewBox="0 0 120 150"
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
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
                                </svg>

                            @endif

                        </div>

                        <div class="flower-information">

                            <h2>{{ $flower->name }}</h2>

                            @if ($flower->scientific_name)
                                <p>{{ $flower->scientific_name }}</p>
                            @endif

                            <span class="flower-details">
                                Conhecer esta flor
                            </span>

                        </div>

                    </a>

                @endforeach

            </div>

        @endif

        <a href="{{ route('flowers.index') }}" class="community-link">
            ← Descobrir flores da comunidade
        </a>

    </div>

</main>

@endsection
