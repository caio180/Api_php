<?php
require_once __DIR__ . '/../model/model.php';
class Controller{
    public function buscar(){
        $jogos = new Model();
        $jogo = $jogos->JogosDisponiveis();

        echo json_encode($jogo);
        
    }
}