<?php
require_once __DIR__ . '/../config/db.php';

class Chat {
    public function callIA($mensagem) {
        $api_key = 'Coloque sua Chave Aqui';
        $url = "https://api.openai.com/v1/chat/completions";

        $data = [
            "model" => "gpt-3.5-turbo",
            "messages" => [
                ["role" => "system", "content" => "Você deve responder todas as mensagens em português."],
                ["role" => "user", "content" => $mensagem]
            ],
            "max_tokens" => 150,
            "temperature" => 0.7
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Authorization: Bearer {$api_key}"
            ]
        ]);

        $resposta = curl_exec($ch);
        if ($resposta === false) {
            return "Erro na API: " . curl_error($ch);
        }

        $resultado = json_decode($resposta, true);
        curl_close($ch);

        if (isset($resultado['error'])) {
            return "Erro da API: " . $resultado['error']['message'];
        }

        return $resultado["choices"][0]["message"]["content"] ?? "Erro: resposta inválida";
    }

    public function salvarHistorico($mensagem, $resposta) {
        $db = new Database();
        $conn = $db->getConnection();

        $stmt = $conn->prepare("INSERT INTO historico (mensagem, resposta) VALUES (?, ?)");
        $stmt->bind_param("ss", $mensagem, $resposta);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
}
