<?php

namespace App\Core;

use App\Controllers\FilmeController;

class Router {

    public function run() {
        $uri = str_replace('/mvc/public', '', $_SERVER['REQUEST_URI']);

        if ($uri === '/' || $uri === '/filmes') {
            (new FilmeController())->index();
        }
        elseif ($uri === '/filmes/novo') {
            (new FilmeController())->create();
        }
        elseif ($uri === '/filmes/store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            (new FilmeController())->store();
        }
        elseif ($uri === '/filmes/delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            (new FilmeController())->destroy();
        }
        elseif (preg_match('/^\/filmes\/(\d+)\/update$/', $uri, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            (new FilmeController())->update($m[1]);
        }
        elseif (preg_match('/^\/filmes\/(\d+)$/', $uri, $m)) {
            (new FilmeController())->show($m[1]);
        }
        else {
            echo "404 - Página não encontrada";
        }
    }
}