<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/UserC.php';

class AuthC
{
    public static function isAuthenticated()
    {
        return !empty($_SESSION['user_id']);
    }

    public static function hasRole($role)
    {
        return self::isAuthenticated() && ($_SESSION['role'] ?? null) === $role;
    }

    public static function requireAuth()
    {
        if (!self::isAuthenticated()) {
            redirect('Views/front/connexion.php');
        }
    }

    public static function requireStaff()
    {
        self::requireAuth();
        if (!in_array($_SESSION['role'] ?? '', ['admin', 'centre'], true)) {
            afficherErreur(403);
        }
    }

    public static function requireRole($role)
    {
        self::requireAuth();
        if (($_SESSION['role'] ?? null) !== $role) {
            afficherErreur(403);
        }
    }

    public static function centreScope($strict = true)
    {
        if (!self::hasRole('centre')) {
            return null;
        }
        $centreId = (new UserC())->getCentreId((int) $_SESSION['user_id']);
        if ($centreId === null && $strict) {
            flash('error', "Votre compte n'est rattaché à aucun centre. Contactez l'administrateur.");
            redirect('Views/back/tableau_de_bord.php');
        }
        return $centreId;
    }

    public static function getCsrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validCsrf($token)
    {
        return $token && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function register(array $post)
    {
        if (!self::validCsrf($post['csrf_token'] ?? null)) {
            return ['Jeton de sécurité invalide. Veuillez réessayer.'];
        }

        $username = trim($post['username'] ?? '');
        $email    = trim($post['email'] ?? '');
        $password = $post['password'] ?? '';
        $confirm  = $post['password_confirm'] ?? '';
        $erreurs  = [];

        if ($username === '' || $email === '' || $password === '') {
            $erreurs[] = 'Tous les champs sont obligatoires.';
        }
        if (!preg_match('/^[a-zA-Z0-9_\-]{3,50}$/', $username)) {
            $erreurs[] = 'Le nom doit contenir 3 à 50 caractères (lettres, chiffres, _ ou -).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Adresse e-mail invalide.';
        }
        if (strlen($password) < 8) {
            $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($password !== $confirm) {
            $erreurs[] = 'Les mots de passe ne correspondent pas.';
        }
        if ($erreurs) {
            return $erreurs;
        }

        $uc = new UserC();
        if ($uc->existe($email, $username)) {
            return ['Cet e-mail ou ce nom est déjà utilisé.'];
        }

        $user = new User($username, $email, password_hash($password, PASSWORD_DEFAULT), 'user', null);
        if (!$uc->addUser($user)) {
            return ['Erreur lors de la création du compte.'];
        }
        return [];
    }

    public function login(array $post)
    {
        if (!self::validCsrf($post['csrf_token'] ?? null)) {
            return ['Jeton de sécurité invalide. Veuillez réessayer.'];
        }

        $email    = trim($post['email'] ?? '');
        $password = $post['password'] ?? '';
        if ($email === '' || $password === '') {
            return ['Veuillez saisir votre e-mail et votre mot de passe.'];
        }

        $user = (new UserC())->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return ['E-mail ou mot de passe incorrect.'];
        }

        session_regenerate_id(true);

        $_SESSION['user_id']       = (int) $user['id'];
        $_SESSION['username']      = $user['username'];
        $_SESSION['role']          = $user['role'];
        $_SESSION['last_activity'] = time();
        return [];
    }

    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
