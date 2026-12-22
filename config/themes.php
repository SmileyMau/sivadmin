<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuración de Temas Festivos
    |--------------------------------------------------------------------------
    | Cada tema define un día y mes de inicio y fin (Formato: MM-DD).
    | El sistema evaluará estas fechas usando el año actual.
    */
    'festividades' => [
        'dia-muertos' => [
            'inicio' => '10-20', // 20 de Octubre
            'fin'    => '11-10', // 10 de Noviembre
        ],
        'navidad' => [
            'inicio' => '12-01', // 1 de Diciembre
            'fin'    => '12-26', // 26 de Diciembre
        ],
        'ano-nuevo' => [
            'inicio' => '12-27', // 27 de Diciembre
            'fin'    => '01-06', // 6 de Enero (Siguiente año)
        ],
        'independencia' => [
            'inicio' => '09-01', // 1 de Septiembre
            'fin'    => '09-20', // 20 de Septiembre
        ],
    ],
    
    'default' => 'default',
];
