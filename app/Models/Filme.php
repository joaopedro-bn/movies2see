<?php

namespace App\Models;
use App\Database\Database;
use PDO;

class Filme {

    public static function all() {
        $conn = Database::getConn();
        $stmt = $conn->query('SELECT * FROM filmes');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $conn = Database::getConn();
        $stmt = $conn->prepare('SELECT * FROM filmes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function save($data) {
        $conn = Database::getConn();
        $stmt = $conn->prepare('INSERT INTO filmes (titulo, genero, ano_lancamento, imagem, trailer, avaliacao, assistido)
            VALUES (:titulo, :genero, :ano_lancamento, :imagem, :trailer, :avaliacao, :assistido)
        ');
        return $stmt->execute([
            ':titulo'         => $data['titulo'],
            ':genero'         => $data['genero'],
            ':ano_lancamento' => $data['ano_lancamento'],
            ':imagem'         => $data['imagem'] ?? null,
            ':trailer'        => $data['trailer'] ?? null,
            ':avaliacao'      => $data['avaliacao'] ?? null,
            ':assistido'      => $data['assistido'] ?? 0,
        ]);
    }

    public static function update($id, $data) {
        $conn = Database::getConn();

        $sql = 'UPDATE filmes SET
            titulo = :titulo,
            genero = :genero,
            ano_lancamento = :ano_lancamento,
            trailer = :trailer,
            avaliacao = :avaliacao,
            assistido = :assistido';

        if (isset($data['imagem'])) {
            $sql .= ', imagem = :imagem';
        }

        $sql .= ' WHERE id = :id';

        $stmt = $conn->prepare($sql);

        $params = [
            ':id'             => $id,
            ':titulo'         => $data['titulo'],
            ':genero'         => $data['genero'],
            ':ano_lancamento' => $data['ano_lancamento'],
            ':trailer'        => $data['trailer'] ?? null,
            ':avaliacao'      => $data['avaliacao'] ?? null,
            ':assistido'      => $data['assistido'] ?? 0,
        ];

        if (isset($data['imagem'])) {
            $params[':imagem'] = $data['imagem'];
        }

        return $stmt->execute($params);
    }

    public static function delete($id) {
        $conn = Database::getConn();
        $stmt = $conn->prepare('DELETE FROM filmes WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}