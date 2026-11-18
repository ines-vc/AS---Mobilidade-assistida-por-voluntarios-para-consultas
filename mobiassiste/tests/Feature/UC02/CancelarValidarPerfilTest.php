<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Perfis\GrauMobilidade;

/* UC-02.S2 Cancelar alteração e validar perfil (A1 + E1) — change uc-02-s2-cancelar-validar-perfil */

test('CT-02.2 Cancelar mantém os dados anteriores', function () {
    $gervasio = utente('Gervásio Silva', 'moderada');
    $this->actingAs(utilizador(Perfil::TecnicoSocial));

    // O ecrã de edição tem "Cancelar" como ligação de volta ao perfil: as alterações não são enviadas.
    $edicao = $this->get("/portal/utentes/{$gervasio->id}/perfil/editar")->assertOk();
    $edicao->assertSee('href="'.route('portal.utentes.show', $gervasio).'" class="rounded-lg border border-slate-400 px-5 py-3 text-xl hover:bg-slate-100" data-testid="cancelar-perfil"', false);

    // Seleciona "Cancelar"
    $this->get(route('portal.utentes.show', $gervasio))
        ->assertOk()
        ->assertSeeInOrder(['Grau de mobilidade', 'Moderada']);
    expect($gervasio->refresh()->grau_mobilidade)->toBe(GrauMobilidade::Moderada);
});

test('CT-02.3 Morada de recolha em falta não é guardada', function () {
    $gervasio = utente('Gervásio Silva', 'moderada');
    $moradaOriginal = $gervasio->morada_recolha;

    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->from("/portal/utentes/{$gervasio->id}/perfil/editar")
        ->put("/portal/utentes/{$gervasio->id}/perfil", ['grau_mobilidade' => 'severa', 'morada_recolha' => ''])
        ->assertRedirect("/portal/utentes/{$gervasio->id}/perfil/editar")
        ->assertSessionHasErrors(['morada_recolha' => 'A morada de recolha é obrigatória.']);

    expect($gervasio->refresh()->morada_recolha)->toBe($moradaOriginal)
        ->and($gervasio->grau_mobilidade)->toBe(GrauMobilidade::Moderada);

    // O browser segue o redirect e o campo em falta é indicado junto à morada.
    $this->from("/portal/utentes/{$gervasio->id}/perfil/editar")
        ->followingRedirects()
        ->put("/portal/utentes/{$gervasio->id}/perfil", ['grau_mobilidade' => 'severa', 'morada_recolha' => ''])
        ->assertSee('data-testid="erro-morada_recolha"', false)
        ->assertSee('A morada de recolha é obrigatória.');
});
