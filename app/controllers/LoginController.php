<?php

namespace app\controllers;

use app\core\Controller;
use Ramsey\Uuid\Uuid;
use app\models\Usuario;
use Fabiojr933\PhpFlashMessages\Messages;

class LoginController extends Controller
{
   private $dao;
   private $flash;
   public function __construct()
   {
      $this->dao = new Usuario();
      $this->flash = new Messages();
   }
   public function index()
   {
      $dados["view"] = "login";
      $this->load("login", $dados);
   }
   public function cadastrar()
   {
      $dados["view"]       = "cadastrar";
      $this->load("cadastrar", $dados);
   }

   public function criarUsuario()
   {
      try {
         $uuid = Uuid::uuid4();
         $usuario = new \stdClass();
         $usuario->uuid       = $uuid->toString();
         $usuario->nome       = $_POST['nome'];
         $usuario->email      = $_POST['email'];
         $usuario->senha      = md5($_POST['senha']);
         $usuario->telefone   = $_POST['telefone'];
         $usuario->ativo      = 'S';

         if (isVazio($usuario->nome) || isVazio($usuario->senha) || isVazio($usuario->email)) {
            $this->flash->setFlash('error', 'Preencha todos os campos!');
            $this->redirect(URL_BASE . 'login/cadastrar');
         }

         $this->dao->criarUsuario($usuario);
         $this->flash->setFlash('success', 'Usuario cadastrado com sucesso!');
         $this->redirect(URL_BASE . 'login');
      } catch (\Throwable $th) {
         $this->flash->setFlash('error', 'Ocorreu um erro! ' . $th->getMessage());
         $this->redirect(URL_BASE . 'login/cadastrar');
      }
   }

   public function autenticar()
   {
      try {
         $usuario = new \stdClass();
         $usuario->email = $_POST["email"];
         $usuario->senha = md5($_POST["senha"]);
         $dados = $this->dao->autenticar($usuario);

         if (empty($dados)) {
            $this->flash->setFlash('error', 'Usuário não encontrado!');
            $this->redirect(URL_BASE . 'login');
         }

         if ($dados->senha !== $usuario->senha) {
            $this->flash->setFlash('error', 'Senha incorreta!');
            $this->redirect(URL_BASE . 'login');
         }

         $_SESSION['SESSION_LOGIN'] = $dados;
         $this->flash->setFlash('success', 'Bem vindo(a) ' . $dados->nome . '!');
         $this->redirect(URL_BASE . 'dashboard');
      } catch (\Throwable $th) {
         $this->flash->setFlash('error', 'Erro interno: ' . $th->getMessage());
         $this->redirect(URL_BASE . 'login');
      }
   }


   public function sair()
   {
      unset($_SESSION['SESSION_LOGIN']);
      $this->redirect(URL_BASE . "login");
   }
}
