<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegisterController extends Controller
{
	public function showRegister(): View
	{
		return view('auth.register');
	}

	public function register(Request $request): RedirectResponse
	{
		$dados = $request->validate([
			'nome' => ['required', 'string', 'max:255'],
			'email' => ['required', 'email', 'max:255', 'unique:usuarios,email'],
			'senha' => ['required', 'string', 'min:8', 'confirmed'],
			'perfil' => ['required', 'in:professor,responsavel'],
			'aceite_termos' => ['accepted'],
		], [
			'aceite_termos.accepted' => 'Para criar a conta, é necessário aceitar a Política de Privacidade e o Termo de Consentimento.',
		]);

		unset($dados['aceite_termos']);

		User::create(array_merge($dados, [
			'status' => 'pendente',
			'consentimento_em' => now(),
			'consentimento_versao' => config('privacidade.versao'),
		]));

		return redirect()->route('login')->with(
			'sucesso',
			'Cadastro realizado com sucesso. Aguarde a aprovação do administrador.'
		);
	}
}
