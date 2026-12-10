@extends('layouts.site')

@section('title', 'Criar conta | Sakurami Flowers')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    html, body {
        margin: 0;
        min-height: 100%;
    }

    body {
        min-height: 100vh;
        font-family: 'Figtree', sans-serif;
    }

    .register-page {
        min-height: 100vh;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 65px 20px 90px;
        background-image:
            linear-gradient(
                rgba(255, 247, 247, .30),
                rgba(255, 247, 247, .48)
            ),
            url('{{ asset('images/fundo-sakura.png') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .register-content {
        width: 100%;
        max-width: 390px;
        position: relative;
    }

    .register-card {
        position: relative;
        width: 100%;
        padding: 65px 34px 35px;
        border: 1px solid rgba(255, 255, 255, .85);
        border-radius: 22px;
        background: rgba(255, 250, 248, .68);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow:
            0 12px 35px rgba(90, 55, 60, .13),
            inset 0 0 20px rgba(255, 255, 255, .35);
    }

    .register-icon {
        position: absolute;
        top: -44px;
        left: 50%;
        transform: translateX(-50%);
        width: 88px;
        height: 88px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #d99ba5;
        box-shadow: 0 7px 18px rgba(135, 75, 85, .22);
    }

    .register-icon svg {
        width: 66px;
        height: 66px;
    }

    .register-title {
        margin: 0 0 22px;
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        letter-spacing: .5px;
        color: #443c40;
    }

    .register-field {
        margin-bottom: 16px;
    }

    .register-input {
        display: block;
        width: 100%;
        height: 47px;
        padding: 0 19px;
        border: 1px solid rgba(220, 205, 205, .65);
        border-radius: 30px;
        outline: none;
        background: rgba(255, 255, 255, .96);
        color: #65575a;
        font-family: inherit;
        font-size: 15px;
        box-shadow: 0 4px 10px rgba(70, 45, 45, .12);
        transition: border .25s, box-shadow .25s;
    }

    .register-input::placeholder {
        color: #aaa1a1;
        opacity: 1;
    }

    .register-input:focus {
        border-color: #c98f99;
        box-shadow: 0 0 0 3px rgba(201, 143, 153, .16);
    }

    .field-error {
        margin: 7px 0 0 14px;
        color: #a34f60;
        font-size: 12px;
    }

    .register-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 22px;
    }

    .login-link {
        color: #98747a;
        font-size: 13px;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .login-link:hover {
        color: #b97985;
    }

    .register-button {
        min-width: 125px;
        height: 47px;
        padding: 0 22px;
        border: none;
        border-radius: 30px;
        background: #c98f99;
        color: white;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 5px 12px rgba(125, 70, 80, .22);
        transition: background .25s, transform .25s, box-shadow .25s;
    }

    .register-button:hover {
        background: #b97985;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(125, 70, 80, .25);
    }

    .register-footer {
        position: absolute;
        bottom: 25px;
        left: 20px;
        right: 20px;
        text-align: center;
        color: #51474a;
        font-size: 15px;
        text-shadow: 0 1px 5px rgba(255, 255, 255, .7);
    }

    @media (max-width: 480px) {
        .register-content {
            max-width: 350px;
        }

        .register-card {
            padding: 60px 25px 30px;
        }

        .register-title {
            font-size: 25px;
        }

        .register-actions {
            flex-wrap: wrap;
        }

        .register-footer {
            font-size: 12px;
            bottom: 12px;
        }
    }
</style>
@endpush

@section('content')

<main class="register-page">

    <div class="register-content">

        <section class="register-card">

            <div class="register-icon">
                <svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="40" cy="27" r="15" fill="#f9dce0"/>
                    <path
                        d="M12 69 C14 49 27 43 40 43 C53 43 66 49 68 69Z"
                        fill="#f9dce0"
                    />
                </svg>
            </div>

            <h1 class="register-title">CRIAR CONTA</h1>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="register-field">
                    <input
                        id="name"
                        class="register-input"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="NOME"
                        required
                        autofocus
                        autocomplete="name"
                    >

                    @if ($errors->get('name'))
                        <div class="field-error">
                            @foreach ($errors->get('name') as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="register-field">
                    <input
                        id="email"
                        class="register-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="E-MAIL"
                        required
                        autocomplete="username"
                    >

                    @if ($errors->get('email'))
                        <div class="field-error">
                            @foreach ($errors->get('email') as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="register-field">
                    <input
                        id="password"
                        class="register-input"
                        type="password"
                        name="password"
                        placeholder="SENHA"
                        required
                        autocomplete="new-password"
                    >

                    @if ($errors->get('password'))
                        <div class="field-error">
                            @foreach ($errors->get('password') as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="register-field">
                    <input
                        id="password_confirmation"
                        class="register-input"
                        type="password"
                        name="password_confirmation"
                        placeholder="CONFIRMAR SENHA"
                        required
                        autocomplete="new-password"
                    >

                    @if ($errors->get('password_confirmation'))
                        <div class="field-error">
                            @foreach ($errors->get('password_confirmation') as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="register-actions">

                    <a href="{{ route('login') }}" class="login-link">
                        Já possui uma conta?
                    </a>

                    <button type="submit" class="register-button">
                        CADASTRAR
                    </button>

                </div>

            </form>

        </section>

    </div>

    <footer class="register-footer">
        Um pequeno universo de flores cultivado por você
    </footer>

</main>

@endsection
