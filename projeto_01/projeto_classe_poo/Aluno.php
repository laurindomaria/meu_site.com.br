<?php
require_once "Usuario.php";

// Classe Filha - Aluno
class Aluno extends Usuario{
    private $matricula;
  
    public functiion __construct($nome, $email, $matricula) {
        parent :: __construct($nome, $email);
        $this->matricula = $matricula;
    }

    public function getMatricula(){
        return $this->matricula;
    }

    public function exibirInfo(){
        return $this->matricula;
    }

    public function estudar() {
        return "{$this->nome} está estudando...";
    }
}