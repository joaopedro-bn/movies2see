<?php

namespace App\Controllers;
use App\Models\Filme;

class FilmeController {

    public function index() {
        $filmes = Filme::all();
        $content = __DIR__ . '/../Views/filmes/index.php';
        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function create() {
        $content = __DIR__ . '/../Views/filmes/create.php';
        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function store() {
        $dados = $_POST;

        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
            $dados['imagem'] = $this->uploadImagem();
        }

        if (Filme::save($dados)) {
            header('Location: /mvc/public/filmes');
            exit;
        }
    }

    public function show($id) {
        $filme = Filme::find($id);
        $content = __DIR__ . '/../Views/filmes/show.php';
        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function update($id) {
        $dados = $_POST;

        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
            $dados['imagem'] = $this->uploadImagem();
        }

        Filme::update($id, $dados);
        header('Location: /mvc/public/filmes/' . $id);
        exit;
    }

    public function destroy() {
        $id = $_POST['id'];

        if (Filme::delete($id)) {
            header('Location: /mvc/public');
            exit;
        }
    }

    private function uploadImagem() {
        if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] !== 0) {
            return null;
        }

        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeArquivo = uniqid() . '.' . $extensao;
        $destino = $_SERVER['DOCUMENT_ROOT'] . '/mvc/public/uploads/' . $nomeArquivo;
        move_uploaded_file($_FILES['imagem']['tmp_name'], $destino);

        return 'uploads/' . $nomeArquivo;
    }
}