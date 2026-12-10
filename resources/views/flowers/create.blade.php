@extends('layouts.site')

@section('title', 'Cadastro de Flores | Sakurami Flowers')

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

    .flower-register-page {
        min-height: 100vh;
        padding: 35px 20px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        background:
            linear-gradient(rgba(250, 242, 240, .38),
                            rgba(250, 242, 240, .38)),
            url('{{ asset('images/fundo-sakura.png') }}')
            center / cover fixed;
    }

    .register-card {
        width: 100%;
        max-width: 625px;
        margin: auto;
        padding: 35px 50px 30px;
        border-radius: 40px;
        background: #faf7f0;
        box-shadow: 0 18px 55px rgba(65, 45, 40, .16);
        animation: cardAppear .8s ease both;
    }

    .register-title {
        margin: 0 0 30px;
        text-align: center;
        color: #777264;
        font-family: Georgia, serif;
        font-size: clamp(27px, 5vw, 37px);
        font-weight: normal;
        letter-spacing: 1px;
    }

    .form-errors {
        margin-bottom: 22px;
        padding: 12px 17px;
        border: 1px solid #e6a6ad;
        border-radius: 12px;
        background: #fff0f1;
        color: #995c67;
        font-size: 13px;
    }

    .form-errors p {
        margin: 4px 0;
    }

    .flower-register-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
    }

    /* Campos de preenchimento */

    .form-group {
        min-width: 0;
        position: relative;
        overflow: hidden;
        border-radius: 19px;
        background: #efb4d0;
        transition: background .3s ease,
                    box-shadow .3s ease,
                    transform .3s ease;
    }

    .form-group:focus-within {
        background: #f2bfd7;
        box-shadow: 0 4px 14px rgba(190, 120, 150, .13);
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 11px;
        width: 100%;
        min-height: 39px;
        padding: 10px 17px 3px;
        background: transparent;
        color: #81756f;
        font-size: 13px;
        letter-spacing: .3px;
        cursor: text;
    }

    .field-icon {
        width: 19px;
        height: 19px;
        flex-shrink: 0;
        fill: none;
        stroke: #927b78;
        stroke-width: 1.4;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .form-group input:not([type="file"]),
    .form-group textarea {
        display: block;
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
        color: #66565a;
        font-family: 'Figtree', sans-serif;
        font-size: 13px;
        box-shadow: none;
    }

    .form-group input:not([type="file"]) {
        min-height: 39px;
        padding: 5px 18px 13px;
        border-radius: 0;
    }

    .form-group textarea {
        min-height: 135px;
        padding: 5px 18px 18px;
        border-radius: 0;
        resize: none;
        line-height: 1.6;
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #9a8289;
        opacity: .9;
    }

    /* Imagem */

    .photo-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 13px 18px;
    }

    .photo-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 40px;
        padding: 9px 15px;
        border-radius: 30px;
        background: #efb4d0;
        color: #81756f;
        font-size: 13px;
        cursor: pointer;
        transition: .3s ease;
    }

    .photo-label:hover {
        background: #eaa5c5;
        transform: translateY(-2px);
    }

    .photo-label input {
        display: none;
    }

    .photo-filename {
        overflow: hidden;
        color: #888174;
        font-size: 12px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .photo-preview {
        display: none;
        grid-column: 1 / -1;
        width: 100%;
        max-height: 190px;
        border-radius: 16px;
        object-fit: cover;
        box-shadow: 0 5px 15px rgba(80, 50, 50, .12);
    }

    /* Botões */

    .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 3px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #d77d9e;
        text-decoration: none;
        font-size: 13px;
        transition: gap .3s ease;
    }

    .back-link:hover {
        gap: 14px;
    }

    .save-button {
        min-width: 115px;
        padding: 12px 25px;
        border: none;
        border-radius: 30px;
        background: #faf7f0;
        color: #777264;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 5px 7px 15px rgba(65, 45, 40, .20);
        transition: transform .3s ease,
                    box-shadow .3s ease,
                    background .3s ease;
    }

    .save-button:hover {
        transform: translateY(-3px);
        background: #f3e9e5;
        box-shadow: 5px 10px 18px rgba(65, 45, 40, .23);
    }

    @keyframes cardAppear {
        from {
            opacity: 0;
            transform: translateY(25px) scale(.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* Responsividade */

    @media (max-width: 600px) {
        .flower-register-page {
            padding: 20px 12px;
            background-attachment: scroll;
        }

        .register-card {
            padding: 30px 22px 25px;
            border-radius: 27px;
        }

        .register-title {
            margin-bottom: 25px;
        }

        .form-row,
        .photo-group {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .flower-register-form {
            gap: 17px;
        }

        .photo-preview {
            grid-column: 1;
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

<main class="flower-register-page">

    <section class="register-card">

        <h1 class="register-title">Cadastro de Flores</h1>

        @if ($errors->any())
            <div class="form-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form
            class="flower-register-form"
            action="{{ route('flowers.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <!-- Fotografia -->
            <div class="photo-group">

                <label class="photo-label" for="photo">
                    <svg class="field-icon" viewBox="0 0 24 24">
                        <rect x="3" y="6" width="18" height="14" rx="2"/>
                        <circle cx="12" cy="13" r="4"/>
                        <path d="M8 6l1.5-2h5L16 6"/>
                    </svg>
                    IMAGEM DA FLOR

                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept="image/*"
                    >
                </label>

                <span class="photo-filename" id="photoFilename">
                    Nenhuma imagem escolhida
                </span>

                <img
                    id="photoPreview"
                    class="photo-preview"
                    alt="Pré-visualização da flor"
                >

            </div>

            <!-- Nomes -->
            <div class="form-row">

                <div class="form-group">
                    <label for="name">
                        <svg class="field-icon" viewBox="0 0 24 24">
                            <path d="M4 20l4-.8L20 7.2 16.8 4 4.8 16z"/>
                            <path d="M14.8 6l3.2 3.2"/>
                        </svg>
                        NOME POPULAR
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Ex.: Rosa"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="scientific_name">
                        <svg class="field-icon" viewBox="0 0 24 24">
                            <path d="M4 20l4-.8L20 7.2 16.8 4 4.8 16z"/>
                            <path d="M14.8 6l3.2 3.2"/>
                        </svg>
                        NOME CIENTÍFICO
                    </label>

                    <input
                        type="text"
                        id="scientific_name"
                        name="scientific_name"
                        value="{{ old('scientific_name') }}"
                        placeholder="Ex.: Rosa spp."
                    >
                </div>

            </div>

            <!-- Cuidados -->
            <div class="form-group">
                <label for="care">
                    <svg class="field-icon" viewBox="0 0 24 24">
                        <rect x="5" y="4" width="14" height="17" rx="2"/>
                        <path d="M9 9h6M9 13h6M9 17h4"/>
                        <path d="M9 4V2h6v2"/>
                    </svg>
                    COMO CUIDAR
                </label>

                <textarea
                    id="care"
                    name="care"
                    placeholder="Conte como cuidar dessa flor..."
                >{{ old('care') }}</textarea>
            </div>

            <!-- Origem -->
            <div class="form-group">
                <label for="origin">
                    <svg class="field-icon" viewBox="0 0 24 24">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                    ORIGEM
                </label>

                <input
                    type="text"
                    id="origin"
                    name="origin"
                    value="{{ old('origin') }}"
                    placeholder="De onde essa flor é originária?"
                >
            </div>

            <!-- Informações adicionais -->
            <div class="form-group">
                <label for="description">
                    <svg class="field-icon" viewBox="0 0 24 24">
                        <rect x="5" y="4" width="14" height="17" rx="2"/>
                        <path d="M9 9h6M9 13h6M9 17h4"/>
                        <path d="M9 4V2h6v2"/>
                    </svg>
                    INFORMAÇÕES ADICIONAIS
                </label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Escreva curiosidades, características e informações sobre a flor..."
                >{{ old('description') }}</textarea>
            </div>

            <!-- Significado -->
            <div class="form-group">
                <label for="meaning">
                    <svg class="field-icon" viewBox="0 0 24 24">
                        <path d="M12 21s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.5-8 11-8 11Z"/>
                    </svg>
                    SIGNIFICADO DA FLOR
                </label>

                <textarea
                    id="meaning"
                    name="meaning"
                    placeholder="O que essa flor representa?"
                >{{ old('meaning') }}</textarea>
            </div>

            <!-- Ações -->
            <div class="form-footer">

                <a
                    href="{{ route('flowers.my-garden') }}"
                    class="back-link"
                >
                    <span>⟵</span>
                    VOLTAR
                </a>

                <button type="submit" class="save-button">
                    SALVAR
                </button>

            </div>

        </form>

    </section>

</main>

@endsection

@push('scripts')
<script>
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoFilename = document.getElementById('photoFilename');

    photoInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            photoPreview.style.display = 'none';
            photoPreview.removeAttribute('src');
            photoFilename.textContent = 'Nenhuma imagem escolhida';
            return;
        }

        photoFilename.textContent = file.name;

        const reader = new FileReader();

        reader.onload = function (event) {
            photoPreview.src = event.target.result;
            photoPreview.style.display = 'block';
        };

        reader.readAsDataURL(file);
    });
</script>
@endpush
