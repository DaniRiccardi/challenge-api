<?php

class Database
{
    public static function connect()
    {
        $env = parse_ini_file(__DIR__ . '/../../.env');

        $host = $env['DB_HOST'];
        $port = $env['DB_PORT'];
        $db   = $env['DB_NAME'];
        $user = $env['DB_USER'];
        $pass = $env['DB_PASS'];

        try {

            return new PDO(
                "mysql:host=$host;port=$port;dbname=$db;charset=utf8",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );

        } catch (PDOException $e) {

            echo json_encode([
                'error' => 'Error de conexión a la base de datos'
            ]);

            exit;
        }
    }
}