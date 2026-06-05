<?php
class User
{
    private static function db(): PDO { return Database::getInstance(); }

    public static function findById(int $id): ?array
    {
        $s = self::db()->prepare("SELECT * FROM users WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $s = self::db()->prepare("SELECT * FROM users WHERE email = ?");
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $s = self::db()->prepare(
            "INSERT INTO users (nom, prenom, email, password_hash, role, statut)
             VALUES (:nom, :prenom, :email, :password_hash, :role, :statut)"
        );
        $s->execute([
            'nom'           => $data['nom'],
            'prenom'        => $data['prenom'],
            'email'         => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role'          => $data['role']   ?? 'user',
            'statut'        => $data['statut'] ?? 'pending',
        ]);
        return (int)self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $fields = [];
        $params = ['id' => $id];
        $allowed = ['nom', 'prenom', 'email'];
        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }
        if (empty($fields)) return;
        self::db()->prepare("UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id")
                  ->execute($params);
    }

    public static function updateAvatar(int $id, string $path): void
    {
        $s = self::db()->prepare("UPDATE users SET avatar = ? WHERE id = ?");
        $s->execute([$path, $id]);
    }

    public static function changePassword(int $id, string $newPassword): void
    {
        $s = self::db()->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $s->execute([password_hash($newPassword, PASSWORD_BCRYPT), $id]);
    }

    public static function changeStatus(int $id, string $statut): void
    {
        $s = self::db()->prepare("UPDATE users SET statut = ? WHERE id = ?");
        $s->execute([$statut, $id]);
    }

    public static function changeRole(int $id, string $role): void
    {
        $s = self::db()->prepare("UPDATE users SET role = ? WHERE id = ?");
        $s->execute([$role, $id]);
    }

    public static function all(): array
    {
        return self::db()->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
    }

    public static function allPending(): array
    {
        $s = self::db()->prepare("SELECT * FROM users WHERE statut = 'pending' ORDER BY created_at DESC");
        $s->execute();
        return $s->fetchAll();
    }

    public static function countByStatus(string $statut): int
    {
        $s = self::db()->prepare("SELECT COUNT(*) FROM users WHERE statut = ?");
        $s->execute([$statut]);
        return (int)$s->fetchColumn();
    }

    public static function getAvatarUrl(array $user): string
    {
        if (!empty($user['avatar'])) {
            return BASE_URL . $user['avatar'];
        }
        $name = urlencode(trim(($user['prenom'] ?? 'User') . ' ' . ($user['nom'] ?? '')));
        // Style 'notionists' : illustrations au trait, minimalistes et élégantes (style Notion)
        return "https://api.dicebear.com/9.x/notionists/svg?seed={$name}&backgroundColor=transparent";
    }
}
