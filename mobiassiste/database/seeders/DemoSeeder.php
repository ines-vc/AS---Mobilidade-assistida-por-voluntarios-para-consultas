<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\IntegracaoSaude\Models\UnidadeSaude;
use App\Modules\Missoes\EstadoMissao;
use App\Modules\Missoes\Models\Missao;
use App\Modules\Missoes\Models\Voluntario;
use App\Modules\Pedidos\EstadoPedido;
use App\Modules\Pedidos\Models\PedidoTransporte;
use App\Modules\Perfis\Models\Ipss;
use App\Modules\Perfis\Models\Utente;
use Illuminate\Database\Seeder;

/**
 * Utilizadores de teste por perfil (palavra-passe "password") e dados dos casos de teste
 * da SRS (3.6) para a demonstração do 1.º incremento.
 */
class DemoSeeder extends Seeder
{
    /** Ponto de recolha de referência (Aveiro) e voluntários a 3 km e 12 km para norte (CT-05.1). */
    public const RECOLHA = [40.640500, -8.653800];

    public const KM_POR_GRAU_LAT = 111.195;

    public function run(): void
    {
        $lar = Ipss::updateOrCreate(['nome' => 'Lar São José (ERPI)'], ['parceira' => true]);

        $tecnico = $this->user('tecnico@mobiassiste.pt', 'Ana Ribeiro', Perfil::TecnicoSocial, $lar->id);
        $this->user('operador@mobiassiste.pt', 'Paulo Matos', Perfil::OperadorIpss, $lar->id);
        $this->user('gestor@mobiassiste.pt', 'Teresa Lopes', Perfil::GestorIpss, $lar->id);

        [$lat, $lng] = self::RECOLHA;
        $carlos = Voluntario::updateOrCreate(['nome' => 'Carlos Mendes'], [
            'user_id' => $this->user('voluntario@mobiassiste.pt', 'Carlos Mendes', Perfil::Voluntario)->id,
            'tipo_veiculo' => 'proprio', 'latitude' => $lat + 3 / self::KM_POR_GRAU_LAT, 'longitude' => $lng,
        ]);
        $rui = Voluntario::updateOrCreate(['nome' => 'Rui Almeida'], [
            'user_id' => $this->user('voluntario2@mobiassiste.pt', 'Rui Almeida', Perfil::Voluntario)->id,
            'tipo_veiculo' => 'proprio', 'latitude' => $lat + 12 / self::KM_POR_GRAU_LAT, 'longitude' => $lng,
        ]);

        // UC-06 / CT-05.4: carrinha adaptada da Câmara Municipal de Aveiro, com base a 8 km da recolha (para sul)
        \App\Modules\FrotaParceiros\Models\ViaturaAdaptada::updateOrCreate(['matricula' => 'AA-11-22'], [
            'parceiro' => 'Câmara Municipal de Aveiro', 'descricao' => 'Carrinha adaptada',
            'latitude' => $lat - 8 / self::KM_POR_GRAU_LAT, 'longitude' => $lng,
        ]);

        // CT-01.1 / CT-01.3
        $benedita = Utente::updateOrCreate(['nome' => 'Benedita Sousa'], [
            'ipss_id' => $lar->id, 'grau_mobilidade' => 'ligeira', 'condicionantes' => null,
            'morada_recolha' => 'Rua do Lar São José, 12, 3810-100 Aveiro', 'latitude' => $lat, 'longitude' => $lng,
        ]);
        // CT-02.1
        Utente::updateOrCreate(['nome' => 'Gervásio Silva'], [
            'ipss_id' => $lar->id, 'grau_mobilidade' => 'moderada', 'condicionantes' => 'Usa canadianas',
            'morada_recolha' => 'Rua das Flores, 5, 3810-200 Aveiro', 'latitude' => $lat, 'longitude' => $lng,
        ]);
        // UC-15 (CR-03): conta da própria Benedita e da familiar Joana Sousa, associada pela IPSS (CT-15.1, CT-15.4)
        $this->user('benedita@mobiassiste.pt', 'Benedita Sousa', Perfil::Utente, null, $benedita->id);
        $this->user('familiar@mobiassiste.pt', 'Joana Sousa', Perfil::Familiar)
            ->utentesACargo()->syncWithoutDetaching([$benedita->id]);

        // CT-03.1: 1 Pendente, 1 Atribuído e 3 Concluídos
        $maria = Utente::updateOrCreate(['nome' => 'Maria Ferreira'], [
            'ipss_id' => $lar->id, 'grau_mobilidade' => 'ligeira', 'condicionantes' => null,
            'morada_recolha' => 'Av. Lourenço Peixinho, 80, 3800-160 Aveiro', 'latitude' => $lat, 'longitude' => $lng,
        ]);
        if ($maria->pedidos()->doesntExist()) {
            $this->historicoMaria($maria, $tecnico, $rui);
        }
    }

    private function user(string $email, string $nome, Perfil $perfil, ?int $ipssId = null, ?int $utenteId = null): User
    {
        return User::updateOrCreate(['email' => $email], [
            'name' => $nome, 'password' => 'password', 'perfil' => $perfil, 'ipss_id' => $ipssId, 'utente_id' => $utenteId,
        ]);
    }

    private function historicoMaria(Utente $maria, User $tecnico, Voluntario $rui): void
    {
        $hospital = UnidadeSaude::where('nome', 'Hospital de Aveiro')->firstOrFail();
        $pedido = fn (EstadoPedido $estado, $quando, string $numero) => PedidoTransporte::create([
            'utente_id' => $maria->id, 'unidade_saude_id' => $hospital->id, 'numero_consulta' => $numero,
            'data_hora_consulta' => $quando, 'data_hora_recolha' => $quando->copy()->subMinutes(45), 'ponto_recolha' => $maria->morada_recolha,
            'recolha_latitude' => $maria->latitude, 'recolha_longitude' => $maria->longitude,
            'canal' => 'portal', 'criado_por' => $tecnico->id, 'estado' => $estado,
        ]);

        $pedido(EstadoPedido::PendenteTriagem, now()->addDays(10)->setTime(9, 30), '51001');
        $atribuido = $pedido(EstadoPedido::Atribuido, now()->addDays(6)->setTime(14, 0), '51002');
        Missao::create(['pedido_id' => $atribuido->id, 'voluntario_id' => $rui->id, 'estado' => EstadoMissao::Atribuida,
            'distancia_km' => 12, 'atribuida_em' => now()]);
        foreach ([30, 20, 10] as $i => $dias) {
            $p = $pedido(EstadoPedido::Concluido, now()->subDays($dias)->setTime(10, 0), '5090'.$i);
            Missao::create(['pedido_id' => $p->id, 'voluntario_id' => $rui->id, 'estado' => EstadoMissao::Concluida,
                'distancia_km' => 12, 'atribuida_em' => $p->data_hora_consulta->subDays(3),
                'recolha_em' => $p->data_hora_consulta->subHour(), 'concluida_em' => $p->data_hora_consulta->addHours(2)]);
        }
    }
}
