<?php
/**
 * Middleware d'authentification et contrôle d'accès
 */
class Auth
{
    /** Vérifie si l'utilisateur est connecté */
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /** Retourne l'ID de l'utilisateur connecté */
    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /** Retourne le rôle de l'utilisateur connecté */
    public static function role(): string
    {
        return $_SESSION['user_role'] ?? 'guest';
    }

    /** Vérifie si l'utilisateur est admin */
    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    /** Retourne le nom complet */
    public static function name(): string
    {
        return ($_SESSION['user_prenom'] ?? '') . ' ' . ($_SESSION['user_nom'] ?? '');
    }

    /** Retourne toutes les données de session */
    public static function user(): array
    {
        return [
            'id'     => self::id(),
            'nom'    => $_SESSION['user_nom']    ?? '',
            'prenom' => $_SESSION['user_prenom'] ?? '',
            'email'  => $_SESSION['user_email']  ?? '',
            'role'   => self::role(),
            'avatar' => $_SESSION['user_avatar'] ?? null,
        ];
    }

    /** Redirige si non connecté */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit();
        }
    }

    /** Redirige si non admin */
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (self::role() !== 'admin') {
            header('Location: ' . BASE_URL . '/dashboard');
            exit();
        }
    }

    /** Connecte un utilisateur (stockage en session) */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']     = $user['id'];
        $_SESSION['user_nom']    = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_email']  = $user['email'];
        $_SESSION['user_role']   = $user['role'];
        $_SESSION['user_avatar'] = $user['avatar'] ?? null;
    }

    /** Déconnecte l'utilisateur */
    public static function logout(): void
    {
        session_unset();
        session_destroy();
    }
}
