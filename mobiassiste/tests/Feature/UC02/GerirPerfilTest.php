<?php

use App\Modules\IdentidadeAcesso\Perfil;
use App\Modules\Perfis\GrauMobilidade;

/* UC-02.S1 Gerir perfil do utente — change uc-02-s1-gerir-perfil-mobilidade */

test('CT-02.1 Alteração do grau de mobilidade fica guardada', function () {
    $gervasio = utente('Gervásio Silva', 'moderada');

    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->put("/portal/utentes/{$gervasio->id}/perfil", [
            'grau_mobilidade' => 'severa',
            'condicionantes' => 'cadeira de rodas não dobrável, requer rampa',
            'morada_recolha' => $gervasio->morada_recolha,
        ])
        ->assertRedirect("/portal/utentes/{$gervasio->id}");

    expect($gervasio->refresh()->grau_mobilidade)->toBe(GrauMobilidade::Severa)
        ->and($gervasio->condicionantes)->toBe('cadeira de rodas não dobrável, requer rampa');

    // Visível na próxima consulta do perfil
    $this->get("/portal/utentes/{$gervasio->id}")
        ->assertOk()
        ->assertSeeInOrder(['Grau de mobilidade', 'Severa'])
        ->assertSee('cadeira de rodas não dobrável, requer rampa');
});
