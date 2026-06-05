<?php
class Category
{
    private static function db(): PDO { return Database::getInstance(); }

    public static function all(): array
    {
        return self::db()->query("SELECT * FROM categories ORDER BY is_default DESC, nom ASC")->fetchAll();
    }

    public static function forUser(int $userId): array
    {
        $s = self::db()->prepare(
            "SELECT * FROM categories
             WHERE is_default = 1 OR created_by = :uid
             ORDER BY is_default DESC, nom ASC"
        );
        $s->execute(['uid' => $userId]);
        return $s->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $s = self::db()->prepare("SELECT * FROM categories WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $s = self::db()->prepare(
            "INSERT INTO categories (nom, icone, couleur, type, created_by)
             VALUES (:nom, :icone, :couleur, :type, :created_by)"
        );
        $s->execute([
            'nom'        => $data['nom'],
            'icone'      => $data['icone']      ?? 'fa-tag',
            'couleur'    => $data['couleur']    ?? '#6366f1',
            'type'       => $data['type']       ?? 'both',
            'created_by' => $data['created_by'],
        ]);
        return (int)self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $s = self::db()->prepare(
            "UPDATE categories SET nom = :nom, icone = :icone, couleur = :couleur, type = :type
             WHERE id = :id AND is_default = 0"
        );
        $s->execute(['nom' => $data['nom'], 'icone' => $data['icone'],
                     'couleur' => $data['couleur'], 'type' => $data['type'], 'id' => $id]);
    }

    public static function delete(int $id): void
    {
        $s = self::db()->prepare("DELETE FROM categories WHERE id = ? AND is_default = 0");
        $s->execute([$id]);
    }
}
