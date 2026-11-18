<?php

namespace App\Modules\IntegracaoSaude\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\IntegracaoSaude\Services\UnidadeSaudeService;
use Illuminate\View\View;

class UnidadeSaudeController extends Controller
{
    public function __construct(private readonly UnidadeSaudeService $unidades) {}

    public function index(): View
    {
        return view('portal.unidades-saude.index', [
            'unidades' => $this->unidades->listar(),
        ]);
    }
}
