<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrivacidadeController extends Controller
{
    // Página pública: qualquer pessoa pode ler antes de se cadastrar
    public function politica(): View
    {
        return view('privacidade.politica');
    }

    // Tela de aceite para quem está logado e ainda não aceitou a versão atual
    public function consentimento(Request $request): View|RedirectResponse
    {
        if ($request->user()->consentimentoAtual()) {
            return redirect()->route('dashboard');
        }

        return view('privacidade.consentimento', ['usuario' => $request->user()]);
    }

    public function aceitar(Request $request): RedirectResponse
    {
        $request->validate(
            ['aceite' => ['accepted']],
            ['aceite.accepted' => 'Para continuar, é necessário aceitar a Política de Privacidade e o Termo de Consentimento.']
        );

        $request->user()->forceFill([
            'consentimento_em' => now(),
            'consentimento_versao' => config('privacidade.versao'),
        ])->save();

        return redirect()->route('dashboard');
    }
}
