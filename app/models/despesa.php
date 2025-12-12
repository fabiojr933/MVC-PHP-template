<?php

namespace app\models;

use app\core\Model;
use InvalidArgumentException;
use PDO;

class Despesa extends Model
{
    public function criarDespesas($despesa)
    {
        $sql = "INSERT INTO despesas 
            SET uuid = :uuid, 
                nome = :nome, 
                ativo = :ativo";

        $qry = $this->db->prepare($sql);

        $qry->bindValue(":uuid",     $despesa->uuid);
        $qry->bindValue(":nome",     $despesa->nome);
        $qry->bindValue(":ativo",    $despesa->ativo);

        if (!$qry->execute()) {
            $error = $qry->errorInfo();
            return $error;
        }
        return $this->db->lastInsertId();
    }

    public function despesaAll($uuid)
    {
        $sql = 'SELECT * FROM DESPESAS WHERE uuid = :uuid';
        $qry = $this->db->prepare($sql);

        $qry->bindValue(":uuid", $uuid, PDO::PARAM_STR);
        $qry->execute();

        $result = $qry->fetchAll(\PDO::FETCH_OBJ);
        return $result ?: null;
    }
    public function despesaId(int $id): ?object
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("ID inválido.");
        }

        $sql = 'SELECT * FROM DESPESAS WHERE id = :id';
        $qry = $this->db->prepare($sql);

        $qry->bindValue(":id", $id, PDO::PARAM_INT);
        $qry->execute();

        $result = $qry->fetch(\PDO::FETCH_OBJ);
        return $result ?: null;
    }

    public function atualizar(int $id, object $despesa): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("ID inválido.");
        }

        $sql = 'UPDATE DESPESAS SET 
                        nome = :nome, ativo = :ativo
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':nome',     $despesa->nome,     PDO::PARAM_STR);
        $stmt->bindValue(':ativo',    $despesa->ativo,    PDO::PARAM_STR);
        $stmt->bindValue(':id',       $id,                PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    public function excluir(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("ID inválido.");
        }

        $sql = 'DELETE FROM DESPESAS WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
    public function existe(object $despesa): bool
    {
        if (isVazio($despesa->uuid)) {
            throw new InvalidArgumentException("Você precisa fazer login");
        }

        $sql = 'SELECT COUNT(*) AS total FROM DESPESAS WHERE nome = :nome and uuid = :uuid';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nome', $despesa->nome, PDO::PARAM_STR);
        $stmt->bindValue(':uuid', $despesa->uuid, PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return $result->total;
    }
}
