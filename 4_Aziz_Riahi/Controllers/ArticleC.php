<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Models/Article.php';

class ArticleC
{
    public function addArticle($article)
    {
        $sql = "INSERT INTO articles (title, category_id, content, author_id)
                VALUES (:title, :category_id, :content, :author_id)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $article->getTitle(),
                'category_id' => $article->getCategoryId(),
                'content' => $article->getContent(),
                'author_id' => $article->getAuthorId(),
            ]);
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function listeArticles()
    {
        $sql = "SELECT a.*, c.name AS category, u.username AS author
                FROM articles a
                INNER JOIN categories c ON c.id = a.category_id
                LEFT JOIN users u ON u.id = a.author_id
                ORDER BY a.created_at DESC, a.id DESC";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute();
            return $query->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [];
        }
    }

    public function getArticle($id)
    {
        $sql = "SELECT * FROM articles WHERE id = :id";
        $params = ['id' => $id];
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute($params);
            $ligne = $query->fetch();
            return $ligne ? $ligne : null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function updateArticle($article, $id)
    {
        $sql = "UPDATE articles SET title = :title, category_id = :category_id, content = :content WHERE id = :id";
        $db = config::getConnexion();
        try {
            $params = [
                'title' => $article->getTitle(),
                'category_id' => $article->getCategoryId(),
                'content' => $article->getContent(),
                'id' => $id,
            ];
            $query = $db->prepare($sql);
            $query->execute($params);
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function deleteArticle($id)
    {
        $sql = "DELETE FROM articles WHERE id = :id";
        $params = ['id' => $id];
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute($params);
            return $query->rowCount() > 0;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function valider($article)
    {
        $c = $article;
        $erreurs = [];

        if ($c->getTitle() === '') {
            $erreurs[] = "Titre est obligatoire.";
        } elseif (mb_strlen($c->getTitle()) > 200) {
            $erreurs[] = "Titre : 200 caractères maximum.";
        }

        if (!$c->getCategoryId() || $c->getCategoryId() <= 0) {
            $erreurs[] = "Catégorie est obligatoire.";
        }

        if ($c->getContent() === '') {
            $erreurs[] = "Contenu est obligatoire.";
        } elseif (mb_strlen($c->getContent()) > 20000) {
            $erreurs[] = "Contenu : 20000 caractères maximum.";
        }
        return $erreurs;
    }

    public function derniersArticles($limite = 20)
    {
        $sql = "SELECT a.id, a.title, a.created_at, SUBSTRING(a.content, 1, 160) AS excerpt, c.name AS category
                FROM articles a
                INNER JOIN categories c ON c.id = a.category_id
                ORDER BY a.created_at DESC, a.id DESC
                LIMIT " . (int) $limite;
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute();
            return $query->fetchAll();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [];
        }
    }

    public function getArticleDetail($id)
    {
        $sql = "SELECT a.*, c.name AS category, u.username AS author
                FROM articles a
                INNER JOIN categories c ON c.id = a.category_id
                LEFT JOIN users u ON u.id = a.author_id
                WHERE a.id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            $ligne = $query->fetch();
            return $ligne ? $ligne : null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }
}
