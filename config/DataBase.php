<?php

namespace config;

use Exception\DBException;
use PDO;
use PDOException;

class Database
{
   private static  ?PDO $conn = null;

   public static function getConn() : PDO{

       try {
           if(self::$conn == null){
               $env = parse_ini_file(__DIR__ . '/.env');

               $dsn = "mysql:host={$env['DB_HOST']};port={$env['DB_PORT']};dbname={$env['DB_NAME']};charset=utf8mb4";

               self::$conn = new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], [
                   PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                   PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
               ]);
           }
           return self::$conn;
       }catch (PDOException $e){
           error_log($e->getMessage());
           throw new DBException($e->getMessage(), 500);
       }
   }
}