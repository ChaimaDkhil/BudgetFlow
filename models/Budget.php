<?php
class Budget
{
    private static function db(): PDO { return Database::getInstance(); }

    public static function findById(int $id): ?array
    {
        $s = self::db()->prepare(
            "SELECT b.*, u.prenom, u.nom AS owner_nom
             FROM budgets b JOIN users u ON u.id = b.created_by
             WHERE b.id = ?"
        );
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function forUser(int $userId): array
    {
        $s = self::db()->prepare(
            "SELECT DISTINCT b.*, u.prenom AS owner_prenom, u.nom AS owner_nom,
                    bm.role AS my_role
             FROM budgets b
             JOIN budget_members bm ON bm.budget_id = b.id AND bm.user_id = :uid
             JOIN users u ON u.id = b.created_by
             WHERE bm.status = 'accepted'
             ORDER BY b.created_at DESC"
        );
        $s->execute(['uid' => $userId]);
        return $s->fetchAll();
    }

    public static function getPendingInvites(int $userId): array
    {
        $s = self::db()->prepare(
            "SELECT DISTINCT b.*, u.prenom AS owner_prenom, u.nom AS owner_nom
             FROM budgets b
             JOIN budget_members bm ON bm.budget_id = b.id AND bm.user_id = :uid
             JOIN users u ON u.id = b.created_by
             WHERE bm.status = 'pending'
             ORDER BY bm.joined_at DESC"
        );
        $s->execute(['uid' => $userId]);
        return $s->fetchAll();
    }

    public static function create(array $data): int
    {
        $s = self::db()->prepare(
            "INSERT INTO budgets (nom, description, type, periode, date_debut, date_fin, plafond_global, created_by)
             VALUES (:nom, :description, :type, :periode, :date_debut, :date_fin, :plafond_global, :created_by)"
        );
        $s->execute([
            'nom'           => $data['nom'],
            'description'   => $data['description'] ?? null,
            'type'          => $data['type'],
            'periode'       => $data['periode'],
            'date_debut'    => $data['date_debut'],
            'date_fin'      => $data['date_fin'],
            'plafond_global'=> $data['plafond_global'],
            'created_by'    => $data['created_by'],
        ]);
        return (int)self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $s = self::db()->prepare(
            "UPDATE budgets SET nom=:nom, description=:description, type=:type,
             periode=:periode, date_debut=:date_debut, date_fin=:date_fin,
             plafond_global=:plafond_global WHERE id=:id"
        );
        $s->execute(array_merge($data, ['id' => $id]));
    }

    public static function delete(int $id): void
    {
        self::db()->prepare("DELETE FROM budgets WHERE id = ?")->execute([$id]);
    }

    public static function getSpent(int $budgetId): float
    {
        $s = self::db()->prepare(
            "SELECT COALESCE(SUM(montant),0) FROM transactions
             WHERE budget_id = ? AND type = 'expense'"
        );
        $s->execute([$budgetId]);
        return (float)$s->fetchColumn();
    }

    public static function getSpentByCategory(int $budgetId): array
    {
        $s = self::db()->prepare(
            "SELECT c.id, c.nom, c.couleur, c.icone,
                    COALESCE(SUM(t.montant),0) AS spent,
                    COALESCE(bcl.plafond,0) AS plafond
             FROM categories c
             LEFT JOIN transactions t ON t.category_id = c.id AND t.budget_id = :bid AND t.type='expense'
             LEFT JOIN budget_category_limits bcl ON bcl.category_id = c.id AND bcl.budget_id = :bid2
             GROUP BY c.id, c.nom, c.couleur, c.icone, bcl.plafond
             HAVING spent > 0 OR plafond > 0
             ORDER BY spent DESC"
        );
        $s->execute(['bid' => $budgetId, 'bid2' => $budgetId]);
        return $s->fetchAll();
    }

    public static function setCategoryLimit(int $budgetId, int $categoryId, float $plafond): void
    {
        $s = self::db()->prepare(
            "INSERT INTO budget_category_limits (budget_id, category_id, plafond)
             VALUES (?,?,?) ON DUPLICATE KEY UPDATE plafond = ?"
        );
        $s->execute([$budgetId, $categoryId, $plafond, $plafond]);
    }

    public static function getCategoryLimits(int $budgetId): array
    {
        $s = self::db()->prepare(
            "SELECT category_id, plafond FROM budget_category_limits WHERE budget_id = ?"
        );
        $s->execute([$budgetId]);
        $result = [];
        foreach ($s->fetchAll() as $row) {
            $result[(int)$row['category_id']] = (float)$row['plafond'];
        }
        return $result;
    }

    public static function deleteCategoryLimits(int $budgetId): void
    {
        self::db()->prepare("DELETE FROM budget_category_limits WHERE budget_id = ?")->execute([$budgetId]);
    }

    public static function all(): array
    {
        return self::db()->query(
            "SELECT b.*, u.prenom, u.nom AS owner_nom,
                    (SELECT COUNT(*) FROM budget_members WHERE budget_id=b.id) AS nb_membres
             FROM budgets b JOIN users u ON u.id = b.created_by
             ORDER BY b.created_at DESC"
        )->fetchAll();
    }

    public static function count(): int
    {
        return (int)self::db()->query("SELECT COUNT(*) FROM budgets")->fetchColumn();
    }
}
