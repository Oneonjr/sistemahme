<?php
class Query extends Conexion{
    private $pdo, $con, $sql, $dados;
    public function __construct() {
        $this->pdo = new Conexion();
        $this->con = $this->pdo->conect();
    }
    public function select(string $sql)
    {
        $this->sql = $sql;
        $resul = $this->con->prepare($this->sql);
        $resul->execute();
        $data = $resul->fetch(PDO::FETCH_ASSOC);
        return $data;
    }
    public function selectAll(string $sql)
    {
        $this->sql = $sql;
        $resul = $this->con->prepare($this->sql);
        $resul->execute();
        $data = $resul->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }
    public function save(string $sql, array $datos)
    {
        $this->sql = $sql;
        $this->dados = $datos;
        $insert = $this->con->prepare($this->sql);
        try {
            $executado = $insert->execute($this->dados);
            return $executado ? 1 : 0;
        } catch (PDOException $e) {
            // Loga o erro e os dados (em dev)
            echo "Erro ao executar SQL: " . $e->getMessage() . "<br>";
            echo "SQL: " . $this->sql . "<br>";
            echo "Dados: <pre>" . print_r($this->dados, true) . "</pre>";
            exit;
        }
    }
    
    public function insert(string $sql, array $dados)
    {
        $this->sql = $sql;
        $this->dados = $dados;
        $insert = $this->con->prepare($this->sql);
        $data = $insert->execute($this->dados);
        if ($data) {
            $res = $this->con->lastInsertId();;
        } else {
            $res = 0;
        }
        return $res;
    }
}


?>