<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LumiKids - Política de Privacidade</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/privacidade.css') }}">
</head>

<body>
    <div class="priv-page">
        <header class="priv-header">
            <a class="priv-brand" href="{{ route('login') }}">Lumi<span>Kids</span></a>
            <a class="priv-voltar" href="{{ auth()->check() ? route('dashboard') : route('login') }}">&larr; Voltar</a>
        </header>

        <main class="priv-card">
            <h1>Política de Privacidade e Termo de Consentimento</h1>
            <p class="priv-meta">Versão {{ config('privacidade.versao') }} · atualizada em {{ config('privacidade.atualizada_em') }}</p>

            @include('privacidade._politica')

            <h2>13. Termo de Consentimento</h2>
            <p>Ao criar a conta ou no primeiro acesso, você declara o que está descrito abaixo, conforme o seu perfil.</p>
            @include('privacidade._termo', ['perfil' => null])
        </main>
    </div>
</body>

</html>
