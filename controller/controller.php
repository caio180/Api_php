<?php
require_once __DIR__ . '/../model/model.php';
class Controller{
    public function bucar(){
        $jogos = new Model();
        $jogo = $jogos->JogosDisponiveis();

        echo json_encode($jogo);
        
    }
}