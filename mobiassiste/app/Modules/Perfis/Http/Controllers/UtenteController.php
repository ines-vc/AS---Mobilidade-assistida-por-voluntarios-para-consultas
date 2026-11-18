<?php

namespace App\Modules\Perfis\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Perfis\GrauMobilidade;
use App\Modules\Perfis\Models\Utente;
use App\Modules\Perfis\Services\PerfilUtenteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** UC-02 Gerir Perfil do Utente e Mobilidade. */
class UtenteController extends Controller
{
    public function __construct(private readonly PerfilUtenteService $perfis) {}

    public function index(Request $request): View
    {
        return view('portal.utentes.index', ['utentes' => $this->perfis->utentesVisiveisPara($request->user())]);
    }

    public function show(Request $request, Utente $utente): View
    {
        abort_unless($this->perfis->podeVer($request->user(), $utente), 403);

        return view('portal.utentes.show', ['utente' => $utente->load('ipss')]);
    }

    public function edit(Request $request, Utente $utente): View
    {
        abort_unless($this->perfis->podeVer($request->user(), $utente), 403);

        return view('portal.utentes.edit', ['utente' => $utente, 'graus' => GrauMobilidade::cases()]);
    }

    public function update(Request $request, Utente $utente): RedirectResponse
    {
        abort_unless($this->perfis->podeVer($request->user(), $utente), 403);

        $this->perfis->atualizar($utente, $request->only('grau_mobilidade', 'condicionantes', 'morada_recolha'));

        return redirect()->route('portal.utentes.show', $utente)->with('sucesso', 'Perfil guardado.');
    }
}
