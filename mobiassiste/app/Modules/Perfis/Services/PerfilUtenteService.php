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
    /**
     * Utentes a que o utilizador tem acesso (ADR-007, BR-09):
     * técnico social → utentes da sua IPSS; familiar → utentes associados; utente → o próprio;
     * operador/gestor da IPSS → todos.
     *
     * @return Collection<int, Utente>
     */
    public function utentesVisiveisPara(User $user): Collection
    {
        return Utente::with('ipss')
            ->when($user->perfil === Perfil::TecnicoSocial, fn ($q) => $q->where('ipss_id', $user->ipss_id))
            ->when($user->perfil === Perfil::Familiar, fn ($q) => $q->whereIn('id', $user->utentesACargo()->select('utentes.id')))
            ->when($user->perfil === Perfil::Utente, fn ($q) => $q->where('id', $user->utente_id))
            ->when($user->perfil === Perfil::Voluntario, fn ($q) => $q->whereRaw('1 = 0'))
            ->orderBy('nome')
            ->get();
    }

    public function podeVer(User $user, Utente $utente): bool
    {
        return match ($user->perfil) {
            Perfil::TecnicoSocial => $utente->ipss_id === $user->ipss_id,
            Perfil::Familiar => $user->utentesACargo()->whereKey($utente->id)->exists(),
            Perfil::Utente => $user->utente_id === $utente->id,
            Perfil::OperadorIpss, Perfil::GestorIpss => true,
            default => false,
        };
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
