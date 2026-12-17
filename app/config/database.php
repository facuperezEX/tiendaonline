<?php

/*
 * Valor de host resuelto por la red interna de Docker. 
 * Debe coincidir con el servicio del motor db en docker-compose.yaml
*/

return [
    'host'    => 'tienda_db',
    'port'    => '3306',
    'db'      => 'tiendaonline',
    'user'    => 'root',
    'pass'    => 'root',
    'charset' => 'utf8mb4',
];