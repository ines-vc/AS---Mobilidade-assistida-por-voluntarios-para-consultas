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

    // CR-01 / BR-07: hora de recolha = consulta − margem − tempo de viagem (distância a velocidade média, arredondado por excesso).
    // Só para a experiência de concorrência do matching (docs/qa/concorrencia-matching.md); em produção é 0.
    'matching_pausa_ms' => (int) env('MOBIASSISTE_MATCHING_PAUSA_MS', 0),

    'recolha_margem_minutos' => 15,
    'recolha_velocidade_kmh' => 30,
    'recolha_arredondamento_minutos' => 5,
];
