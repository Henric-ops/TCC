<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LumiKids - Termo de Consentimento</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/privacidade.css') }}">
</head>

<body>
    <div class="priv-page">
        <header class="priv-header">
            <span class="priv-brand">Lumi<span>Kids</span></span>
        </header>

        <main class="priv-card">
            <h1>Antes de continuar</h1>
            <p class="priv-meta">Olá, {{ $usuario->nome }}. Para usar o LumiKids, leia e aceite a Política de Privacidade e o Termo de Consentimento (versão {{ config('privacidade.versao') }}).</p>

            @if ($errors->any())
                <div class="priv-erro" role="alert">{{ $errors->first() }}</div>
            @endif

            @include('privacidade._termo', ['perfil' => $usuario->perfil === 'responsavel' ? 'responsavel' : 'equipe'])

            <details>
                <summary><strong>Ler a Política de Privacidade completa</strong></summary>
                <div class="priv-scroll">
                    @include('privacidade._politica')
                </div>
            </details>

            <form method="POST" action="{{ route('consentimento.salvar') }}">
                @csrf

                <label class="priv-aceite" for="aceite">
                    <input type="checkbox" id="aceite" name="aceite" value="1" required>
                    <span>Li a Política de Privacidade e aceito o Termo de Consentimento acima.</span>
                </label>

                <div class="priv-acoes">
                    <button type="submit" class="priv-btn priv-btn-primary">Aceitar e continuar</button>
                    <button type="submit" form="form-sair" class="priv-btn priv-btn-muted">Não aceito (sair)</button>
                </div>
            </form>

            <form id="form-sair" method="POST" action="{{ route('logout') }}">
                @csrf
            </form>
        </main>
    </div>
</body>

</html>
