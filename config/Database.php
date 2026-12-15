<?php

class Database {

    public static function connect(): PDO {

        // Configuración del servidor y base de datos
        $host = getenv('DB_HOST') ?: 'localhost';
        $name = getenv('DB_NAME') ?: 'hospedaje_glorys_bd';

        // Conexión mediante autenticación de Windows
        $dsn = "sqlsrv:Server=$host;Database=$name;TrustServerCertificate=yes";

        return new PDO($dsn, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }
}