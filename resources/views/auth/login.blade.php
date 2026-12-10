@extends('layouts.site')

@section('title', 'Entrar | Sakurami Flowers')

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

    .login-page {
        min-height: 100vh;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 40px 20px;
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

    .login-content {
        width: 100%;
        max-width: 390px;
        position: relative;
        margin-top: -15px;
    }

    .login-card {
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

    .login-icon {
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

    .login-icon svg {
        width: 66px;
        height: 66px;
    }

    .login-title {
        margin: 0 0 22px;
        text-align: center;
        font-size: 30px;
        font-weight: 700;
        letter-spacing: .5px;
        color: #443c40;
    }

    .session-message {
        margin-bottom: 16px;
        text-align: center;
        color: #76545a;
        font-size: 13px;
    }

    .login-field {
        margin-bottom: 16px;
    }

    .login-input {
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

    .login-input::placeholder {
        color: #aaa1a1;
        opacity: 1;
    }

    .login-input:focus {
        border-color: #c98f99;
        box-shadow: 0 0 0 3px rgba(201, 143, 153, .16);
    }

    .field-error {
        margin: 7px 0 0 14px;
        color: #a34f60;
        font-size: 12px;
    }

    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin: 5px 4px 19px;
        color: #786b6b;
        font-size: 12px;
    }

    .remember-option {
        display: flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }

    .remember-option input {
        accent-color: #c98f99;
        width: 14px;
        height: 14px;
        cursor: pointer;
    }

    .forgot-link {
        color: #98747a;
        text-decoration: none;
    }

    .forgot-link:hover {
        text-decoration: underline;
    }

    .login-button {
        width: 100%;
        height: 47px;
        border: none;
        border-radius: 30px;
        background: #c98f99;
        color: white;
        font-family: inherit;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 5px 12px rgba(125, 70, 80, .22);
        transition: background .25s, transform .25s, box-shadow .25s;
    }

    .login-button:hover {
        background: #b97985;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(125, 70, 80, .25);
    }

    .register-link {
        display: block;
        margin-top: 19px;
        text-align: center;
        color: #66575a;
        font-size: 14px;
        text-decoration: underline;
        text-underline-offset: 3px;
        transition: color .2s;
    }

    .register-link:hover {
        color: #b97985;
    }

    .login-footer {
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
        .login-content {
            max-width: 350px;
        }

        .login-card {
            padding: 60px 25px 30px;
        }

        .login-title {
            font-size: 27px;
        }

        .login-footer {
            font-size: 12px;
            bottom: 12px;
        }
    }
</style>
@endpush

@section('content')

<main class="login-page">

    <div class="login-content">

        <section class="login-card">

            <div class="login-icon">
                <svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="40" cy="27" r="15" fill="#f9dce0"/>
                    <path
                        d="M12 69 C14 49 27 43 40 43 C53 43 66 49 68 69Z"
                        fill="#f9dce0"
                    />
                </svg>
            </div>

            <h1 class="login-title">ENTRAR</h1>

            <x-auth-session-status
                class="session-message"
                :status="session('status')"
            />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="login-field">
                    <input
                        id="email"
                        class="login-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="E-MAIL"
                        required
                        autofocus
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

                <div class="login-field">
                    <input
                        id="password"
                        class="login-input"
                        type="password"
                        name="password"
                        placeholder="SENHA"
                        required
                        autocomplete="current-password"
                    >

                    @if ($errors->get('password'))
                        <div class="field-error">
                            @foreach ($errors->get('password') as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="login-options">

                    <label class="remember-option" for="remember_me">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                        >
                        <span>Lembrar de mim</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a
                            class="forgot-link"
                            href="{{ route('password.request') }}"
                        >
                            Esqueceu a senha?
                        </a>
                    @endif

                </div>

                <button type="submit" class="login-button">
                    ENTRAR
                </button>

                <a href="{{ route('register') }}" class="register-link">
                    Criar uma conta
                </a>

            </form>

        </section>

    </div>

    <footer class="login-footer">
        Um pequeno universo de flores cultivado por você
    </footer>

</main>

@endsection
