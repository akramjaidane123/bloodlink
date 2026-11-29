<?php

class User
{
    private $id;
    private $username;
    private $email;
    private $password;
    private $role;
    private $centreId;
    private $createdAt;

    public function __construct($username = '', $email = '', $password = '', $role = 'user', $centreId = null, $id = null)
    {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->centreId = $centreId;
        $this->createdAt = '';
    }

    public function getId() { return $this->id; }
    public function getUsername() { return $this->username; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getRole() { return $this->role; }
    public function getCentreId() { return $this->centreId; }
    public function getCreatedAt() { return $this->createdAt; }

    public function setId($id) { $this->id = $id; }
    public function setUsername($username) { $this->username = $username; }
    public function setEmail($email) { $this->email = $email; }
    public function setPassword($password) { $this->password = $password; }
    public function setRole($role) { $this->role = $role; }
    public function setCentreId($centreId) { $this->centreId = $centreId; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; }

    public static function fromArray(array $d)
    {
        $objet = new self();
        $objet->setId(isset($d['id']) && $d['id'] !== '' ? (int) $d['id'] : null);
        $objet->setUsername(trim((string) ($d['username'] ?? '')));
        $objet->setEmail(trim((string) ($d['email'] ?? '')));
        $objet->setPassword(trim((string) ($d['password'] ?? '')));
        $objet->setRole(trim((string) ($d['role'] ?? '')));
        $objet->setCentreId(isset($d['centre_id']) && $d['centre_id'] !== '' ? (int) $d['centre_id'] : null);
        $objet->setCreatedAt((string) ($d['created_at'] ?? ''));
        return $objet;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'password' => $this->password,
            'role' => $this->role,
            'centre_id' => $this->centreId,
            'created_at' => $this->createdAt,
        ];
    }
}
