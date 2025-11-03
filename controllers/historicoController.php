<?php
require_once '../models/historico.php';

class HistoricoController {
    public function index() {
        $model = new Historico();
        $historicos = $model->listar();
        require '../views/historico/index.php';
    }
}
