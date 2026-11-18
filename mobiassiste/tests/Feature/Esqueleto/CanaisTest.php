<?php

use App\Modules\IdentidadeAcesso\Perfil;

/*
| Esqueleto (ADR-004): uma aplicação web com duas áreas — Portal (web app) e
| App do Voluntário (PWA instalável) — e login por perfil.
*/

test('Esqueleto: a página inicial dá acesso ao Portal e à App do Voluntário', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('data-testid="entrar-portal"', false)
        ->assertSee('data-testid="entrar-voluntario"', false);
});

test('Esqueleto: o Portal exige login e mostra o menu da web app', function () {
    $this->get('/portal')->assertRedirect('/login');

    $this->actingAs(utilizador(Perfil::TecnicoSocial))
        ->get('/portal')
        ->assertOk()
        ->assertSee('data-testid="menu-portal"', false);
});

test('Esqueleto: a App do Voluntário é uma PWA com manifest', function () {
    $carlos = voluntario('Carlos Mendes', 3);

    $this->actingAs($carlos->user)
        ->get('/voluntario')
        ->assertOk()
        ->assertSee('<link rel="manifest" href="/manifest.webmanifest">', false)
        ->assertSee('Sem missões atribuídas');

    $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);
    expect($manifest['start_url'])->toBe('/voluntario')
        ->and($manifest['display'])->toBe('standalone');
});

test('Esqueleto: cada perfil só entra na sua área', function () {
    $this->actingAs(voluntario('Carlos Mendes', 3)->user)->get('/portal')->assertForbidden();
    $this->actingAs(utilizador(Perfil::TecnicoSocial))->get('/voluntario')->assertForbidden();
});

test('Esqueleto: login com utilizador de teste encaminha para a área do perfil', function () {
    $tecnico = utilizador(Perfil::TecnicoSocial);

    $this->post('/login', ['email' => $tecnico->email, 'password' => 'password'])
        ->assertRedirect('/portal');
});
