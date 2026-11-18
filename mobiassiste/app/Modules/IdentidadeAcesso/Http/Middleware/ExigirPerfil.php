<?php

namespace App\Modules\IdentidadeAcesso\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Autorização por perfil de ator (RNF-05, ADR-007). Uso: ->middleware('perfil:gestor_ipss,operador_ipss') */
class ExigirPerfil
{
    public function handle(Request $request, Closure $next, string ...$perfis): Response
    {
        abort_unless($request->user() && in_array($request->user()->perfil->value, $perfis, true), 403);

        return $next($request);
    }
}
