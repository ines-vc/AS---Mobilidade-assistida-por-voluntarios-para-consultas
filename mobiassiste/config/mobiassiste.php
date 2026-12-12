<?php

return [
    // Fuso horário de apresentação e de introdução de datas; a BD guarda em UTC.
    'fuso_local' => 'Europe/Lisbon',

    // Adaptadores de sistemas externos (ADR-005): 'simulador' | 'google' (futuro).
    'mapas' => env('MOBIASSISTE_MAPAS', 'simulador'),
    'transporte_recurso' => env('MOBIASSISTE_TRANSPORTE_RECURSO', 'simulador'), // UC-07

    // BR-08: periodicidades das consultas recorrentes e limite da série.
    'periodicidades' => ['semanal' => 'Semanal', 'quinzenal' => 'Quinzenal', 'mensal' => 'Mensal'],
    'recorrencia_max_meses' => 12,
];
