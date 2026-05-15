<?php
namespace src\controllers;

use \core\Controller;
use \src\models\User;

class UserController extends Controller {

    public function index() {
        $users = User::getAll();
        $this->render('usuarios', ['usuarios' => $users]);
    }

    public function criar() {
        $this->render('usuario-criar');
    }

    public function salvar() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT) ?? '';

            if($nome && $email) {
                User::create([
                    'nome' => $nome,
                    'email' => $email,
                    'senha' => $senha
                ]);
                $this->redirect('/usuarios');
            }
        }
    }

    public function editar($args) {
        $id = $args['id'];
        $result = User::findById($id);
        $usuario = $result[0] ?? null;
        
        if(!$usuario) {
            $this->redirect('/usuarios');
        }

        $this->render('usuario-editar', ['usuario' => $usuario]);
    }

    public function atualizar($args) {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $args['id'];
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';

            if($nome && $email) {
                User::updateUser($id, [
                    'nome' => $nome,
                    'email' => $email,
                    'senha' => $senha
                ]);
                $this->redirect('/usuarios');
            }
        }
    }

    public function deletar($args) {
        $id = $args['id'];
        User::deleteUser($id);
        $this->redirect('/usuarios');
    }
}
