<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Admin\TurmasController;
use App\Http\Controllers\Admin\AlunoController;
use App\Http\Controllers\RegistroDiarioController;
use App\Http\Controllers\FrequenciaController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\TurmaController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\Admin\EscolaController;
use App\Http\Controllers\ComunicadosController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\BoletimController;
use App\Http\Controllers\PrivacidadeController;


Route::get('/', function () {
    return redirect()->route('login');
});


// Política de Privacidade (pública) e aceite do Termo de Consentimento (LGPD)
Route::get('/privacidade', [PrivacidadeController::class, 'politica'])->name('privacidade');

Route::middleware('auth')->group(function () {
    Route::get('/consentimento', [PrivacidadeController::class, 'consentimento'])->name('consentimento.form');
    Route::post('/consentimento', [PrivacidadeController::class, 'aceitar'])->name('consentimento.salvar');
});



Route::middleware('guest')->group(function () {//rotas para autenticação de usuários não logados

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.store');
});




Route::middleware('auth')->group(function () {//rotas para usuários autenticados

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/boletins/{boletim}/documento', [
        BoletimController::class,
        'documento'
    ])->name('boletins.documento');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

    Route::get('/professor/dashboard', [DashboardController::class, 'professor'])
        ->name('professor.dashboard');

    Route::get('/responsavel/dashboard', [DashboardController::class, 'responsavel'])
        ->name('responsavel.dashboard');
});




Route::middleware(['auth', 'perfil:admin'])//rotas para administração do sistema
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        Route::resource('usuarios', UsuarioController::class)
            ->except(['show']);

        Route::resource('turmas', TurmasController::class)
            ->except(['show']);

        Route::resource('alunos', AlunoController::class)
            ->except(['show']);

        Route::resource('escolas', EscolaController::class)
            ->except(['show']);

        Route::get('/usuarios/{usuario}/verificar', [
            UsuarioController::class,
            'verificar'
        ])->name('usuarios.verificar');

        Route::post('/usuarios/{usuario}/aprovar', [
            UsuarioController::class,
            'aprovar'
        ])->name('usuarios.aprovar');

        Route::post('/usuarios/{usuario}/recusar', [
            UsuarioController::class,
            'recusar'
        ])->name('usuarios.recusar');


        // Rotas para relatórios do admin
        Route::get('relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');
        Route::get('relatorios/turma/pdf', [RelatorioController::class, 'relatorioTurmaPdf'])->name('relatorios.turma.pdf');
        Route::get('relatorios/aluno/pdf', [RelatorioController::class, 'relatorioAlunoPdf'])->name('relatorios.aluno.pdf');
    });



Route::middleware(['auth', 'perfil:professor'])->group(function () {//rotas para professores
    Route::get('minhas-turmas', [TurmaController::class, 'index'])->name('turmas.minhas');
    Route::get('minhas-turmas/{turma}', [TurmaController::class, 'show'])->name('turmas.minha');
});


Route::middleware(['auth', 'perfil:admin,professor'])//rota para marcação de frequência
    ->group(function () {

        Route::get('/frequencia', [
            FrequenciaController::class,
            'selecionarTurma'
        ])->name('frequencia.selecionar');

        Route::get('/frequencia/marcar', [
            FrequenciaController::class,
            'form'
        ])->name('frequencia.form');

        Route::post('/frequencia/marcar', [
            FrequenciaController::class,
            'salvar'
        ])->name('frequencia.salvar');

        Route::get('/frequencia/historico', [
            FrequenciaController::class,
            'index'
        ])->name('frequencia.index');

        Route::put('/frequencia/marcar', [
            FrequenciaController::class,
            'atualizar'
        ])->name('frequencia.atualizar');
    });



Route::middleware(['auth', 'perfil:responsavel'])// rota para visualização da frequência do aluno
    ->group(function () {

        Route::get('/minha-frequencia', [
            FrequenciaController::class,
            'meusRegistros'
        ])->name('frequencia.meus');
    });




Route::middleware(['auth', 'perfil:admin,professor'])->group(function () {
    Route::resource('registros-diarios', RegistroDiarioController::class)
        ->except(['show'])
        ->parameters(['registros-diarios' => 'registro'])
        ->names('registros');

    Route::get('registros-diarios/selecionar-turma', [RegistroDiarioController::class, 'selecionarTurma'])
        ->name('registros.selecionar-turma');

    Route::get('registros-diarios/selecionar-aluno', [RegistroDiarioController::class, 'selecionarAluno'])
        ->name('registros.selecionar-aluno');
});




Route::middleware(['auth', 'perfil:responsavel'])//rota para visualização dos registros diários
    ->group(function () {

        Route::get('/meus-registros', [
            RegistroDiarioController::class,
            'meusRegistros'
        ])->name('registros.meus');

        //rota para visualizar detalhes de um registro específico
        Route::get('/meus-registros', [RegistroDiarioController::class, 'meusRegistros'])->name('registros.meus');
        Route::get('/meus-registros/{registro}', [RegistroDiarioController::class, 'meuRegistro'])->name('registros.meu-detalhe');
        //rota para gerar PDF do registro específico
        Route::get('meu-relatorio', [RelatorioController::class, 'meuRelatorio'])->name('relatorio.meu');
        Route::get('meu-relatorio/pdf', [RelatorioController::class, 'meuRelatorioPdf'])->name('relatorio.meu.pdf');

        //rota para visualizar detalhes de um comunicado 
        Route::get('meus-comunicados/{mensagem}', [ComunicadosController::class, 'meuDetalhe'])->name('comunicados.comunicados-responsavel');
        Route::delete('meus-comunicados/{mensagem}', [ComunicadosController::class, 'excluirMeuComunicado'])->name('comunicados.excluir');


    });



Route::middleware(['auth', 'perfil:admin,professor'])//rota para envio de e-mail
    ->group(function () {


        Route::get('/emails/create', [
            EmailController::class,
            'create'
        ])->name('emails.create');

        Route::post('/emails/enviar', [
            EmailController::class,
            'enviar'
        ])->name('emails.enviar');
    });


// Rotas de boletins para administradores e professores
Route::middleware(['auth', 'perfil:admin,professor'])->group(function () {

    Route::get('/boletins', [
        BoletimController::class,
        'index'
    ])->name('boletins.index');

    Route::get('/boletins/create', [
        BoletimController::class,
        'create'
    ])->name('boletins.create');

    Route::post('/boletins', [
        BoletimController::class,
        'store'
    ])->name('boletins.store');

    Route::get('/boletins/{boletim}/edit', [
        BoletimController::class,
        'edit'
    ])->name('boletins.edit');

    Route::put('/boletins/{boletim}', [
        BoletimController::class,
        'update'
    ])->name('boletins.update');

    Route::delete('/boletins/{boletim}', [
        BoletimController::class,
        'destroy'
    ])->name('boletins.destroy');

    Route::get('/boletins/{boletim}', [
        BoletimController::class,
        'show'
    ])->name('boletins.show');

    Route::get('/boletins/{boletim}/pdf', [
        BoletimController::class,
        'pdf'
    ])->name('boletins.pdf');

});


// Rotas de boletins para responsáveis
Route::middleware(['auth', 'perfil:responsavel'])->group(function () {

    Route::get('/meus-boletins', [
        BoletimController::class,
        'meusBoletins'
    ])->name('boletins.meus');

    Route::get('/meus-boletins/{boletim}', [
        BoletimController::class,
        'meuBoletim'
    ])->name('boletins.meu-detalhe');

    Route::get('/meus-boletins/{boletim}/pdf', [
        BoletimController::class,
        'pdfResponsavel'
    ])->name('boletins.meu-pdf');
});



Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

    Route::get('/esqueci-senha', [PasswordResetController::class, 'solicitar'])->name('password.request');
    Route::post('/esqueci-senha', [PasswordResetController::class, 'enviarLink'])->name('password.email');
    Route::get('/redefinir-senha/{token}', [PasswordResetController::class, 'formulario'])->name('password.reset');
    Route::post('/redefinir-senha', [PasswordResetController::class, 'redefinir'])->name('password.update');
});