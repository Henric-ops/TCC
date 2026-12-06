<aside class="lk-sidebar" id="lk-sidebar" aria-label="Navegação principal">
    <div class="lk-sidebar-header">
        <img src="{{ asset('img/LogoSemFundo.png') }}" alt="Logo LumiKids" class="lk-logo-image">
        <div>
            <div class="lk-logo-title">LumiKids</div>
            <div class="lk-logo-subtitle">Gestão Escolar</div>
        </div>
    </div>

    <nav>
        <div class="lk-nav-section">
            <span class="lk-nav-label">Principal</span>

            <a href="{{ route('dashboard') }}"
                class="lk-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>

            @if(auth()->user()->perfil === 'admin')

                <a href="{{ route('admin.escolas.index') }}"
                    class="lk-nav-item {{ request()->routeIs('admin.escolas.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> Escolas
                </a>
                <a href="{{ route('admin.turmas.index') }}"
                    class="lk-nav-item {{ request()->routeIs('admin.turmas.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Turmas
                </a>
                <a href="{{ route('admin.alunos.index') }}"
                    class="lk-nav-item {{ request()->routeIs('admin.alunos.*') ? 'active' : '' }}">
                    <i class="bi bi-person"></i> Alunos
                </a>
                <a href="{{ route('admin.usuarios.index') }}"
                    class="lk-nav-item {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Usuários
                </a>
            @elseif(auth()->user()->perfil === 'professor')
                <a href="{{ route('turmas.minhas') }}"
                    class="lk-nav-item {{ request()->routeIs('turmas.minha*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Minhas Turmas
                </a>
            @endif

            @if(in_array(auth()->user()->perfil, ['admin', 'professor']))
                <a href="{{ route('registros.index') }}"
                    class="lk-nav-item {{ request()->routeIs('registros.index') || request()->routeIs('registros.create') || request()->routeIs('registros.edit') || request()->routeIs('registros.selecionar-aluno') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Registros Diários
                </a>
                <a href="{{ route('frequencia.selecionar') }}"
                    class="lk-nav-item {{ request()->routeIs('frequencia.selecionar') || request()->routeIs('frequencia.form') || request()->routeIs('frequencia.index') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Frequência
                </a>


            @endif

            @if(auth()->user()->perfil === 'responsavel')
                <a href="{{ route('registros.meus') }}"
                    class="lk-nav-item {{ request()->routeIs('registros.meus') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Registros
                </a>
                <a href="{{ route('frequencia.meus') }}"
                    class="lk-nav-item {{ request()->routeIs('frequencia.meus') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Frequência
                </a>

                <a href="{{ route('boletins.meus') }}"
                    class="lk-nav-item {{ request()->routeIs('boletins.meus', 'boletins.meu-detalhe') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Pareceres
                </a>
                <a href="{{ route('relatorio.meu') }}"
                    class="lk-nav-item {{ request()->routeIs('relatorio.meu') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Relatório
                </a>
            @endif
        </div>

        @if(in_array(auth()->user()->perfil, ['admin', 'professor']))
            <div class="lk-nav-section">
                <span class="lk-nav-label">Comunicação</span>

                <a href="{{ route('emails.create') }}"
                    class="lk-nav-item {{ request()->routeIs('emails.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-fill"></i> Comunicados
                </a>
            </div>
        @endif

        @if(in_array(auth()->user()->perfil, ['admin', 'professor']))
            <div class="lk-nav-section">
                <span class="lk-nav-label">Análise</span>

                @if(auth()->user()->perfil === 'admin')
                    <a href="{{ route('admin.relatorios.index') }}"
                        class="lk-nav-item {{ request()->routeIs('admin.relatorios.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart"></i> Relatórios
                    </a>
                @endif

                <a href="{{ route('boletins.index') }}"
                    class="lk-nav-item {{ request()->routeIs('boletins.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Pareceres
                </a>
            </div>
        @endif
    </nav>

    <a href="{{ route('privacidade') }}" target="_blank" rel="noopener" class="lk-nav-item">
        <i class="bi bi-shield-lock"></i> Privacidade
    </a>

    <form method="POST" action="{{ route('logout') }}" class="lk-logout-form">
        @csrf
        <button type="submit" class="lk-nav-item lk-logout-button">
            <i class="bi bi-box-arrow-right"></i> Sair
        </button>
    </form>
</aside>