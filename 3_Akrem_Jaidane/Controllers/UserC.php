<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Models/User.php';

class UserC
{
    public function addUser($utilisateur)
    {
        $sql = "INSERT INTO users (username, email, password, role, centre_id)
                VALUES (:username, :email, :password, :role, :centre_id)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'username' => $utilisateur->getUsername(),
                'email' => $utilisateur->getEmail(),
                'password' => $utilisateur->getPassword(),
                'role' => $utilisateur->getRole(),
                'centre_id' => $utilisateur->getCentreId(),
            ]);
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function listeUsers()
    {
        $sql = "SELECT u.*, c.name AS centre
                FROM users u
                LEFT JOIN centres c ON c.id = u.centre_id
                ORDER BY u.id";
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

    public function getUser($id)
    {
        $sql = "SELECT * FROM users WHERE id = :id";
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

    public function updateUser($utilisateur, $id)
    {
        $sql = "UPDATE users SET role = :role, centre_id = :centre_id WHERE id = :id";
        $db = config::getConnexion();
        try {
            $params = [
                'role' => $utilisateur->getRole(),
                'centre_id' => $utilisateur->getCentreId(),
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

    public function deleteUser($id)
    {
        $sql = "DELETE FROM users WHERE id = :id";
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

    public function valider($utilisateur)
    {
        $c = $utilisateur;
        $erreurs = [];

        if (!array_key_exists($c->getRole(), labels()['role'])) {
            $erreurs[] = "Rôle : valeur invalide.";
        }

        if ($c->getCentreId() !== null && $c->getCentreId() <= 0) {
            $erreurs[] = "Centre rattaché : valeur invalide.";
        }
        if ($c->getRole() === 'centre' && !$c->getCentreId()) {
            $erreurs[] = 'Un compte « centre » doit être rattaché à un centre.';
        }
        return $erreurs;
    }

    public function findByEmail($email)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
            $query->execute(['email' => $email]);
            $ligne = $query->fetch();
            return $ligne ? $ligne : null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function existe($email, $username)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare('SELECT COUNT(*) FROM users WHERE email = :email OR username = :username');
            $query->execute(['email' => $email, 'username' => $username]);
            return (int) $query->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return true;
        }
    }

    public function getCentreId($userId)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare('SELECT centre_id FROM users WHERE id = :id');
            $query->execute(['id' => $userId]);
            $id = $query->fetchColumn();
            return $id ? (int) $id : null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function countByRole($role)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare('SELECT COUNT(*) FROM users WHERE role = :role');
            $query->execute(['role' => $role]);
            return (int) $query->fetchColumn();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return 0;
        }
    }
}
