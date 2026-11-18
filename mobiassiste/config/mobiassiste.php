<?php

return [
    // Fuso horário de apresentação e de introdução de datas; a BD guarda em UTC.
    'fuso_local' => 'Europe/Lisbon',

    // Adaptadores de sistemas externos (ADR-005): 'simulador' | 'google' (futuro).
    'mapas' => env('MOBIASSISTE_MAPAS', 'simulador'),
];
