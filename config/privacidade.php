<?php

return [
    // Mude a versão sempre que a política ou o termo mudarem:
    // todos os usuários precisarão aceitar de novo no próximo acesso.
    'versao' => '1.0',

    'atualizada_em' => '06/12/2026',

    // Contato da escola (controladora dos dados) para os pedidos dos titulares.
    // Defina PRIVACIDADE_CONTATO no .env (ex.: "secretaria@escola.com.br").
    'contato' => env('PRIVACIDADE_CONTATO', 'secretaria da escola em que a criança está matriculada'),
];
