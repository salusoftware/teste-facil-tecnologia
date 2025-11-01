<?php

namespace classes\DAO;
use classes\DbConnection;
require "classes/DbConnection.php";

class Consulta
{
    private $db;
    public function __construct()
    {
        $this->db = new DbConnection();
    }

    public function findContracts(){
        $conn = $this->db->connect();

        $sql = "SELECT 
                b.nome AS nome_banco,
                c.verba,
                ct.codigo AS codigo_contrato,
                ct.data_inclusao,
                ct.valor,
                ct.prazo
            FROM Tb_contrato ct
            INNER JOIN Tb_convenio_servico cs ON ct.convenio_servico = cs.codigo
            INNER JOIN Tb_convenio c ON cs.convenio = c.codigo
            INNER JOIN Tb_banco b ON c.banco = b.codigo
            ORDER BY b.nome, c.verba, ct.data_inclusao;";

        $conn->query($sql);
        $stmt = $conn->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    public function findGroupedResume(){
        $conn = $this->db->connect();

        $sql = "SELECT 
                    b.nome AS nome_banco,
                    c.verba,
                    MIN(ct.data_inclusao) AS data_contrato_mais_antigo,
                    MAX(ct.data_inclusao) AS data_contrato_mais_recente,
                    SUM(ct.valor) AS soma_valor_contratos
                FROM Tb_contrato ct
                INNER JOIN Tb_convenio_servico cs ON ct.convenio_servico = cs.codigo
                INNER JOIN Tb_convenio c ON cs.convenio = c.codigo
                INNER JOIN Tb_banco b ON c.banco = b.codigo
                GROUP BY b.nome, c.verba
                ORDER BY b.nome, c.verba";

        $conn->query($sql);
        $stmt = $conn->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

}