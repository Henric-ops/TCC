<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Exige que o usuário logado tenha aceitado a versão atual da
 * Política de Privacidade e do Termo de Consentimento (LGPD, art. 14).
 * Quem ainda não aceitou (contas criadas pelo administrador, contas antigas
 * ou nova versão do termo) é levado à tela de aceite.
 */
class ConsentimentoMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user
            && ! $user->consentimentoAtual()
            && ! $request->routeIs('consentimento.*', 'privacidade', 'logout')
        ) {
            return redirect()->route('consentimento.form');
        }

        return $next($request);
    }
}
