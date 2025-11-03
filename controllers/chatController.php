<?php
require_once __DIR__ . '/../models/Chat.php';

class ChatController {
    public function enviar() {
        header('Content-Type: application/json; charset=utf-8');
        error_reporting(0);

        $input = json_decode(file_get_contents('php://input'), true);
        $mensagem = $input['mensagem'] ?? '';

        if (!$mensagem) {
            echo json_encode(['status'=>'error','message'=>'Mensagem vazia.']);
            exit;
        }

        $chat = new Chat();
        $resposta = $chat->callIA($mensagem);
        $chat->salvarHistorico($mensagem, $resposta);

        echo json_encode(['status'=>'success','resposta'=>$resposta], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
