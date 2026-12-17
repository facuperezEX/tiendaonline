<?php

namespace app\core;

use PDO;

class Conexion {
    private static ?PDO $instancia = null;

    public static function obtener() 
    {
        $config = require_once __DIR__ . '/../config/database.php';

        if(self::$instancia === null) {
            
            // obtener variables de entorno de database.php
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['db'],
                $config['charset']
            );

            $user = $config['user'];
            $pass = $config['pass'];

            // instanciación de db
            self::$instancia = new PDO($dsn, $user, $pass);
        }   
        
        return self::$instancia;
    }
}

