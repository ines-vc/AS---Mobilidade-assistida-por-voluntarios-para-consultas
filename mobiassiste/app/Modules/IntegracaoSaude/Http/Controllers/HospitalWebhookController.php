<?php

namespace App\Modules\IntegracaoSaude\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\IntegracaoSaude\Services\EventoHospitalarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** POST /api/v1/b2b/hospital/eventos — webhook do Sistema Hospitalar (UC-11, E5 2.4). */
class HospitalWebhookController extends Controller
{
    public function __construct(private readonly EventoHospitalarService $eventos) {}

    public function __invoke(Request $request): JsonResponse
    {
        [$status, $corpo] = $this->eventos->receber(
            $request->getContent(),
            $request->header('X-Unidade-Id'),
            $request->header('X-Assinatura'),
        );

        return response()->json($corpo, $status);
    }
}
