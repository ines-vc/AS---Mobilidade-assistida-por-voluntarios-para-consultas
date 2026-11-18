<?php

use App\Modules\IdentidadeAcesso\Perfil;
use Database\Seeders\UnidadeSaudeSeeder;

/*
| Teste do esqueleto (Iteração 4): um pedido atravessa todas as camadas
| rota → controller → serviço → modelo Eloquent → BD → vista Blade.
*/

test('Esqueleto: o portal lista as unidades de saúde guardadas na BD', function () {
    $this->seed(UnidadeSaudeSeeder::class);

    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->get('/portal/unidades-saude')
        ->assertOk()
        ->assertSeeInOrder(['Centro de Saúde de Ílhavo', 'Hospital de Aveiro'])
        ->assertSee('data-testid="lista-unidades"', false);
});

test('Esqueleto: sem unidades registadas, o portal mostra a mensagem de lista vazia', function () {
    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->get('/portal/unidades-saude')
        ->assertOk()
        ->assertSee('Não existem unidades de saúde registadas.');
});
