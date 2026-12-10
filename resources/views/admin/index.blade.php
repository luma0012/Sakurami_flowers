@extends('layouts.app')

@section('content')
<style>
    .admin-page {
        min-height: 100vh;
        background: #faf7f0;
        padding: 40px;
        color: #60464b;
    }

    .admin-container {
        max-width: 1250px;
        margin: auto;
    }

    .admin-header {
        margin-bottom: 35px;
    }

    .admin-header h1 {
        font-family: Georgia, serif;
        font-size: 34px;
        margin-bottom: 8px;
    }

    .admin-header p {
        color: #92777a;
    }

    .admin-welcome {
        background: #f1e3df;
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 30px;
    }

    .admin-welcome h2 {
        font-family: Georgia, serif;
        font-size: 23px;
        margin-bottom: 8px;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 35px;
    }

    .stat-card {
        background: #fffdf9;
        padding: 28px;
        border-radius: 18px;
        border: 1px solid #eadbd7;
        box-shadow: 0 5px 18px rgba(96, 70, 75, .06);
    }

    .stat-card span {
        color: #92777a;
        font-size: 14px;
    }

    .stat-card h3 {
        font-family: Georgia, serif;
        font-size: 35px;
        margin-top: 12px;
    }

    .admin-section {
        background: #fffdf9;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 25px;
        border: 1px solid #eadbd7;
        overflow-x: auto;
    }

    .admin-section h2 {
        font-family: Georgia, serif;
        font-size: 22px;
        margin-bottom: 20px;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .admin-table th,
    .admin-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #f0e6e2;
        font-size: 14px;
    }

    .admin-table th {
        color: #92777a;
        font-weight: 600;
    }

    .admin-empty {
        color: #92777a;
        padding: 15px 0;
    }

    .admin-back {
        display: inline-block;
        color: #92777a;
        text-decoration: none;
        margin-top: 10px;
    }

    .admin-back:hover {
        color: #60464b;
    }

    @media (max-width: 700px) {
        .admin-page {
            padding: 25px 15px;
        }

        .admin-stats {
            grid-template-columns: 1fr;
        }

        .admin-header h1 {
            font-size: 27px;
        }
    }
</style>

<div class="admin-page">
    <div class="admin-container">

        <header class="admin-header">
            <h1>Painel administrativo</h1>
            <p>Gerencie e acompanhe o universo Sakurami.</p>
        </header>

        <section class="admin-welcome">
            <h2>Bem-vinda ao seu espaço de administração 🌸</h2>
            <p>Acompanhe os usuários e as flores que fazem parte do Sakurami.</p>
        </section>

        <section class="admin-stats">
            <div class="stat-card">
                <span>Usuários cadastrados</span>
                <h3>{{ $totalUsers }}</h3>
            </div>

            <div class="stat-card">
                <span>Flores cadastradas</span>
                <h3>{{ $totalFlowers }}</h3>
            </div>
        </section>

        <section class="admin-section">
            <h2>Usuários recentes</h2>

            @if ($recentUsers->isNotEmpty())
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Cadastro</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($recentUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="admin-empty">Nenhum usuário cadastrado.</p>
            @endif
        </section>

        <section class="admin-section">
            <h2>Flores recentes</h2>

            @if ($recentFlowers->isNotEmpty())
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Flor</th>
                            <th>Cadastrada por</th>
                            <th>Data</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($recentFlowers as $flower)
                            <tr>
                                <td>{{ $flower->name }}</td>
                                <td>{{ $flower->user->name ?? 'Usuário desconhecido' }}</td>
                                <td>{{ $flower->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="admin-empty">Nenhuma flor cadastrada.</p>
            @endif
        </section>

        <a href="{{ route('home') }}" class="admin-back">
            ← Voltar ao Sakurami
        </a>

    </div>
</div>
@endsection
