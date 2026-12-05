@extends('layout.app')

@section('title', 'Novo registro diário')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registro-diario.css') }}">
@endpush

@section('content')
    @php($fraldasForm = old('fraldas', []))
    <form method="POST" action="{{ route('registros.store') }}">
        @csrf
        <input type="hidden" name="aluno_id" value="{{ $aluno->id }}">

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Preencha todos os campos obrigatórios:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="header-card">
            <div>
                <h1>{{ $aluno->nome }}</h1>
                <div class="sub">{{ $aluno->data_nascimento->age }} anos · Turma
                    {{ $aluno->turmas->pluck('nome')->join(', ') ?: '—' }} · Registro diário
                </div>
            </div>
            <div>
                <label for="data" class="form-label mb-1">Data do registro</label>
                <input type="date" id="data" name="data" class="form-control"
                    value="{{ old('data', now()->toDateString()) }}" max="{{ now()->toDateString() }}"
                    @if(auth()->user()->perfil === 'professor')
                        min="{{ now()->subDays(\App\Models\RegistroDiario::JANELA_PROFESSOR_DIAS)->toDateString() }}"
                    @endif
                    required>
            </div>
        </div>

        <div class="grid-top">
            <div class="card">
                <div class="card-title"><span class="badge-icon green"><i class="bi bi-cup-hot-fill"></i></span> ALIMENTAÇÃO
                </div>

                <div class="feed-row">
                    <div>
                        <div class="period-label"><i class="bi bi-sun-fill text-warning"></i> Manhã</div>
                        <div class="col-headers"><span></span><span>TUDO</span><span>PARTE</span><span>REJEITOU</span></div>
                        @foreach(['colacao' => 'Colação', 'almoco' => 'Almoço'] as $chave => $nome)
                            <div class="meal-row"><span>{{ $nome }}</span>
                                @foreach(['tudo' => 'TUDO', 'parte' => 'PARTE', 'rejeitou' => 'REJEITOU'] as $status => $rotulo)
                                    <label class="radio radio-{{ $status }} {{ old('alimentacao.' . $chave) === $status ? 'selected' : '' }}"
                                        title="{{ $rotulo }}">
                                        <input class="choice-input" type="radio" name="alimentacao[{{ $chave }}]"
                                            value="{{ $status }}" required
                                            @checked(old('alimentacao.' . $chave) === $status)>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    <div>
                        <div class="period-label"><i class="bi bi-cloud-sun-fill text-primary"></i> Tarde</div>
                        <div class="col-headers"><span></span><span>TUDO</span><span>PARTE</span><span>REJEITOU</span></div>
                        @foreach(['lanche' => 'Lanche', 'jantar' => 'Jantar'] as $chave => $nome)
                            <div class="meal-row"><span>{{ $nome }}</span>
                                @foreach(['tudo' => 'TUDO', 'parte' => 'PARTE', 'rejeitou' => 'REJEITOU'] as $status => $rotulo)
                                    <label class="radio radio-{{ $status }}" title="{{ $rotulo }}">
                                        <input class="choice-input" type="radio" name="alimentacao[{{ $chave }}]"
                                            value="{{ $status }}">
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="subsection-title"><span class="badge-icon blue"
                        style="width:26px;height:26px;font-size:12px;"><i class="bi bi-droplet-fill"></i></span> LÍQUIDOS
                </div>
                <div class="liquids-row"><span></span><span>TUDO</span><span>PARTE</span><span>REJEITOU</span></div>
                @foreach(['leite' => 'Leite', 'suco' => 'Suco', 'agua' => 'Água'] as $chave => $nome)
                    <div class="liquid-item"><span>{{ $nome }}</span>
                        @foreach(['tudo' => 'TUDO', 'parte' => 'PARTE', 'rejeitou' => 'REJEITOU'] as $status => $rotulo)
                            <label class="radio radio-{{ $status }} {{ old('liquidos.' . $chave) === $status ? 'selected' : '' }}"
                                title="{{ $rotulo }}">
                                <input class="choice-input" type="radio" name="liquidos[{{ $chave }}]" value="{{ $status }}"
                                    required @checked(old('liquidos.' . $chave) === $status)>
                            </label>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="card">
                <div class="card-title"><span class="badge-icon purple"><i class="bi bi-moon-stars-fill"></i></span> Sono
                </div>

                <div class="sono-question">DORMIU?</div>
                <div class="sono-btns">
                    <label class="sono-btn yes {{ old('dormiu') === 'sim' ? 'selected' : '' }}"><input type="radio"
                            name="dormiu" value="sim" required @checked(old('dormiu') === 'sim')><i
                            class="bi bi-check-circle-fill"></i> Sim</label>
                    <label class="sono-btn no {{ old('dormiu') === 'nao' ? 'selected' : '' }}"><input type="radio"
                            name="dormiu" value="nao" required @checked(old('dormiu') === 'nao')><i
                            class="bi bi-x-circle-fill"></i> Não</label>
                </div>

                <div class="period-block">
                    Período 1 das
                    <label class="time-input"></i><input type="time" name="sono_inicio_1"
                            value="{{ old('sono_inicio_1') }}"></label>
                    às
                    <label class="time-input"></i><input type="time" name="sono_fim_1"
                            value="{{ old('sono_fim_1') }}"></label>
                    <span class="duration-pill" id="duracao-1">--</span>
                </div>

                <div class="period-block">
                    Período 2 das
                    <label class="time-input"></i><input type="time" name="sono_inicio_2"
                            value="{{ old('sono_inicio_2') }}"></label>
                    às
                    <label class="time-input"></i><input type="time" name="sono_fim_2"
                            value="{{ old('sono_fim_2') }}"></label>
                    <span class="duration-pill" id="duracao-2">--</span>
                </div>
            </div>
        </div>

        <div class="card fralda-card">
            <div class="card-title"><span class="badge-icon amber"><i class="bi bi-bandaid-fill"></i></span> TROCA DE FRALDA
            </div>

            <div id="fraldas-list" class="fraldas-list">
                @foreach($fraldasForm as $indice => $fralda)
                    @include('registros._fralda-campo', ['indice' => $indice, 'fralda' => $fralda])
                @endforeach
            </div>

            <button type="button" class="back-button" id="adicionar-fralda">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Adicionar troca
            </button>
        </div>

        <div class="card">
            <label for="observacao" class="form-label">Observação geral do dia (opcional)</label>
            <textarea class="form-control" id="observacao" name="observacao" maxlength="500"
                placeholder="Observações gerais sobre o dia">{{ old('observacao') }}</textarea>
        </div>

        <div class="save-bar">
            <a href="{{ route('registros.selecionar-aluno', ['turma_id' => $aluno->turmas->first()?->id]) }}"
                class="back-button">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar
            </a>
            <button class="save-button" type="submit"><i class="bi bi-save2-fill me-1"></i> Salvar registro</button>
        </div>
    </form>

    <template id="fralda-template">
        @include('registros._fralda-campo', [
            'indice' => '__INDEX__',
            'fralda' => ['horario' => '', 'xixi' => false, 'coco' => false, 'observacoes' => ''],
        ])
    </template>

    @include('registros._script-form')
@endsection