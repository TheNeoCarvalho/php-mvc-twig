<?php

namespace src\controllers;

use \core\Controller;

class ContatoController extends Controller
{
    public function index()
    {
        $contato = ['nome' => 'Manoel', 'email' => 'manoel@gmail.com', 'whats' => '8899968-9957'];
        $this->render('contato', ['contato' => $contato]);
    }
}
