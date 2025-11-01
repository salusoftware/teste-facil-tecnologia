<?php

namespace classes;

class DbConnection
{
    private $host;
    private $dbName;
    private $username;
    private $password;

    public function __construct()
    {
        $this->host = 'localhost';
        $this->dbName = "teste_facil_tecnologia";
        $this->username = "root";
        $this->password = "";
    }


    public function connect(){
        $pdo = new \PDO("mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4", $this->username, $this->password);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }
}