<?php

namespace App\Modules\Perfis\Services;

use App\Models\User;
use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Perfis\GrauMobilidade;
use App\Modules\Perfis\Models\Utente;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/** UC-02 Gerir Perfil do Utente e Mobilidade. */
class PerfilUtenteService
{
    /** @return Collection<int, Utente> técnico social → utentes da sua IPSS; operador/gestor → todos (ADR-007). */
    public function utentesVisiveisPara(User $user): Collection
    {
        return Utente::with('ipss')
            ->when($user->perfil === Perfil::TecnicoSocial, fn ($q) => $q->where('ipss_id', $user->ipss_id))
            ->orderBy('nome')
            ->get();
    }

    public function podeVer(User $user, Utente $utente): bool
    {
        return $user->perfil !== Perfil::TecnicoSocial || $utente->ipss_id === $user->ipss_id;
    }

    /**
     * Valida e guarda o perfil (UC-02.S1). Em caso de erro (UC-02.S2, E1) lança
     * ValidationException e o registo não é alterado.
     */
    public function atualizar(Utente $utente, array $dados): Utente
    {
        $validos = Validator::make($dados, [
            'grau_mobilidade' => ['required', Rule::enum(GrauMobilidade::class)],
            'condicionantes' => ['nullable', 'string', 'max:500'],
            'morada_recolha' => ['required', 'string', 'max:255'],
        ], [
            'morada_recolha.required' => 'A morada de recolha é obrigatória.',
            'grau_mobilidade.required' => 'O grau de mobilidade é obrigatório.',
        ])->validate();

        $utente->update($validos);

        return $utente->refresh();
    }
}
