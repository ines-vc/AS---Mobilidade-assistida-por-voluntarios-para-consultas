<?php

namespace App\Modules\Notificacoes\Services;

use App\Models\User;
use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Notificacoes\Models\Notificacao;
use DateTimeInterface;
use Illuminate\Support\Collection;

/** Notificações persistidas, lidas pela App por polling (ADR-006). */
class NotificacaoService
{
    public function notificar(User $destinatario, string $tipo, string $titulo, string $mensagem, array $dados = []): Notificacao
    {
        return Notificacao::create([
            'user_id' => $destinatario->id,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensagem' => $mensagem,
            'dados' => $dados ?: null,
        ]);
    }

    /** Notifica todos os gestores da IPSS (UC-01.S3, UC-04.S2). */
    public function notificarGestores(string $tipo, string $titulo, string $mensagem, array $dados = []): void
    {
        User::where('perfil', Perfil::GestorIpss)->get()
            ->each(fn (User $gestor) => $this->notificar($gestor, $tipo, $titulo, $mensagem, $dados));
    }

    /** @return Collection<int, Notificacao> */
    public function novasPara(User $user, ?DateTimeInterface $desde = null): Collection
    {
        return Notificacao::where('user_id', $user->id)
            ->when($desde, fn ($q) => $q->where('created_at', '>', $desde))
            ->orderBy('id')
            ->get();
    }

    /** @return Collection<int, Notificacao> */
    public function recentesPara(User $user, int $limite = 10): Collection
    {
        return Notificacao::where('user_id', $user->id)->latest('id')->limit($limite)->get();
    }
}
