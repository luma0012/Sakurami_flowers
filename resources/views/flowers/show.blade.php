@extends('layouts.site')

@section('title', $flower->name . ' | Sakurami Flowers')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        background: #faf7f0;
        color: #514044;
    }

    .flower-details-page {
        min-height: 100vh;
        padding: 45px 20px 70px;
        background:
            linear-gradient(rgba(250, 247, 240, .80), rgba(250, 247, 240, .91)),
            url('{{ asset('images/fundo-sakura.png') }}') center / cover fixed;
    }

    .details-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin: 0 auto 28px;
        max-width: 1050px;
        width: 100%;
        color: #936b72;
        text-decoration: none;
        font-size: 14px;
        transition: .25s;
    }

    .details-back:hover {
        color: #c07883;
        transform: translateX(-4px);
    }

    .details-book {
        max-width: 1050px;
        margin: 0 auto;
        background: #fffdf8;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(91, 57, 62, .13);
        border: 1px solid rgba(190, 147, 143, .25);
        animation: bookAppear .7s ease both;
    }

    .details-header {
        text-align: center;
        padding: 38px 25px 30px;
        background: #f8eee9;
        border-bottom: 1px solid #eadbd5;
    }

    .details-eyebrow {
        color: #b47f85;
        text-transform: uppercase;
        letter-spacing: 4px;
        font-size: 10px;
        margin-bottom: 13px;
    }

    .details-header h1 {
        font-family: Georgia, serif;
        font-size: clamp(30px, 5vw, 45px);
        font-weight: 400;
        color: #754f57;
        margin: 0;
    }

    .details-scientific {
        margin-top: 10px;
        color: #a78383;
        font-family: Georgia, serif;
        font-size: 16px;
        font-style: italic;
    }

    .details-content {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
        gap: 42px;
        padding: 42px;
        align-items: start;
    }

    .details-image-area {
        position: sticky;
        top: 25px;
    }

    .details-image {
        width: 100%;
        height: 440px;
        object-fit: cover;
        display: block;
        border-radius: 15px;
        box-shadow: 10px 12px 0 #f0ded9;
    }

    .details-image-placeholder {
        height: 440px;
        border-radius: 15px;
        background: linear-gradient(145deg, #f6e8e2, #ead4d2);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 10px 12px 0 #f0ded9;
    }

    .details-image-placeholder svg {
        width: 110px;
        opacity: .55;
    }

    .details-image-caption {
        text-align: center;
        color: #b18d8b;
        font-family: Georgia, serif;
        font-style: italic;
        font-size: 13px;
        margin-top: 24px;
    }

    .details-information {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .details-section {
        padding-bottom: 22px;
        border-bottom: 1px solid #eee4de;
        animation: sectionAppear .6s ease both;
    }

    .details-section:last-child {
        border-bottom: none;
    }

    .details-section h2 {
        display: flex;
        align-items: center;
        gap: 11px;
        color: #93646d;
        font-family: Georgia, serif;
        font-size: 21px;
        font-weight: 400;
        margin: 0 0 11px;
    }

    .details-section h2::before {
        content: '';
        width: 22px;
        height: 1px;
        background: #c99ba0;
    }

    .details-section p {
        color: #74656a;
        font-size: 14px;
        line-height: 1.9;
        margin: 0;
        white-space: pre-line;
    }

    .details-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 23px 42px;
        background: #faf5ef;
        border-top: 1px solid #eee3dc;
        flex-wrap: wrap;
    }

    .details-author {
        color: #987b7d;
        font-size: 12px;
        letter-spacing: .5px;
    }

    .details-author strong {
        color: #815961;
        font-weight: 600;
    }

    .details-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .details-delete {
        border: 1px solid #d9a9aa;
        background: transparent;
        color: #a45e66;
        border-radius: 30px;
        padding: 10px 20px;
        font-size: 12px;
        cursor: pointer;
        transition: .25s;
    }

    .details-delete:hover {
        background: #a45e66;
        color: white;
    }

    @keyframes bookAppear {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes sectionAppear {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 750px) {
        .flower-details-page {
            padding: 25px 13px 45px;
        }

        .details-content {
            grid-template-columns: 1fr;
            padding: 25px 22px;
            gap: 35px;
        }

        .details-image-area {
            position: static;
        }

        .details-image,
        .details-image-placeholder {
            height: 300px;
        }

        .details-footer {
            padding: 20px 23px;
        }
    }
</style>
@endpush

@section('content')

<div class="flower-details-page">

    <a href="{{ url('/jardim') }}" class="details-back">
        ← Voltar ao jardim
    </a>

    <article class="details-book">

        <header class="details-header">
            <div class="details-eyebrow">
                Sakurami Flowers · Enciclopédia Botânica
            </div>

            <h1>{{ $flower->name }}</h1>

            @if ($flower->scientific_name)
                <p class="details-scientific">
                    {{ $flower->scientific_name }}
                </p>
            @endif
        </header>

        <div class="details-content">

            <div class="details-image-area">

                @if ($flower->photo_path)
                    <img
                        class="details-image"
                        src="{{ asset('storage/' . $flower->photo_path) }}"
                        alt="{{ $flower->name }}"
                    >
                @else
                    <div class="details-image-placeholder">
                        <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M60 108V65" stroke="#a97980" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M60 83C40 81 32 65 34 54C49 55 59 67 60 83Z" fill="#b6bba0"/>
                            <path d="M60 94C78 91 87 77 85 66C71 67 61 79 60 94Z" fill="#b6bba0"/>
                            <g fill="#d9a6aa">
                                <ellipse cx="60" cy="29" rx="10" ry="19"/>
                                <ellipse cx="60" cy="29" rx="10" ry="19" transform="rotate(72 60 29)"/>
                                <ellipse cx="60" cy="29" rx="10" ry="19" transform="rotate(144 60 29)"/>
                                <ellipse cx="60" cy="29" rx="10" ry="19" transform="rotate(216 60 29)"/>
                                <ellipse cx="60" cy="29" rx="10" ry="19" transform="rotate(288 60 29)"/>
                            </g>
                            <circle cx="60" cy="29" r="7" fill="#d6b47d"/>
                        </svg>
                    </div>
                @endif

                <p class="details-image-caption">
                    Uma pequena descoberta da natureza
                </p>

            </div>

            <div class="details-information">

                @if ($flower->description)
                    <section class="details-section">
                        <h2>Descrição</h2>
                        <p>{{ $flower->description }}</p>
                    </section>
                @endif

                @if ($flower->origin)
                    <section class="details-section">
                        <h2>Origem</h2>
                        <p>{{ $flower->origin }}</p>
                    </section>
                @endif

                @if ($flower->meaning)
                    <section class="details-section">
                        <h2>Significado</h2>
                        <p>{{ $flower->meaning }}</p>
                    </section>
                @endif

                @if ($flower->care)
                    <section class="details-section">
                        <h2>Cuidados</h2>
                        <p>{{ $flower->care }}</p>
                    </section>
                @endif

            </div>
        </div>

        <footer class="details-footer">

            <div class="details-author">
                Registrada por <strong>{{ $flower->user->name }}</strong>
            </div>

            @auth
                @if ($flower->user_id === auth()->id())
                    <div class="details-actions">
                        <form
                            action="{{ route('flowers.destroy', $flower) }}"
                            method="POST"
                            onsubmit="return confirm('Tem certeza de que deseja excluir esta flor?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="details-delete">
                                Excluir flor
                            </button>
                        </form>
                    </div>
                @endif
            @endauth

        </footer>

    </article>

</div>

@endsection
