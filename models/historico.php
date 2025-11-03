<?php
require_once __DIR__ . '/../config/db.php';

class Historico {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
        $this->conn->set_charset("utf8mb4");
    }

    public function salvar($mensagem, $resposta) {
        $stmt = $this->conn->prepare("INSERT INTO historico (mensagem, resposta) VALUES (?, ?)");
        $stmt->bind_param("ss", $mensagem, $resposta);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function listar() {
        $sql = "SELECT * FROM historico ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $historicos = [];
        while ($row = $result->fetch_assoc()) {
            $historicos[] = $row;
        }
        return $historicos;
    }
}
