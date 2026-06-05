<?php
class Transaction
{
    private static function db(): PDO { return Database::getInstance(); }

    public static function findById(int $id): ?array
    {
        $s = self::db()->prepare(
            "SELECT t.*, c.nom AS cat_nom, c.icone, c.couleur,
                    u.prenom, u.nom AS user_nom
             FROM transactions t
             JOIN categories c ON c.id = t.category_id
             JOIN users u ON u.id = t.user_id
             WHERE t.id = ?"
        );
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function forUser(int $userId, int $limit = 0): array
    {
        $sql = "SELECT t.*, c.nom AS cat_nom, c.icone, c.couleur
                FROM transactions t
                JOIN categories c ON c.id = t.category_id
                WHERE t.user_id = :uid
                ORDER BY t.date_transaction DESC";
        if ($limit > 0) $sql .= " LIMIT $limit";
        $s = self::db()->prepare($sql);
        $s->execute(['uid' => $userId]);
        return $s->fetchAll();
    }

    public static function forBudget(int $budgetId): array
    {
        $s = self::db()->prepare(
            "SELECT t.*, c.nom AS cat_nom, c.icone, c.couleur,
                    u.prenom, u.nom AS user_nom
             FROM transactions t
             JOIN categories c ON c.id = t.category_id
             JOIN users u ON u.id = t.user_id
             WHERE t.budget_id = ?
             ORDER BY t.date_transaction DESC"
        );
        $s->execute([$budgetId]);
        return $s->fetchAll();
    }

    public static function create(array $data): int
    {
        $s = self::db()->prepare(
            "INSERT INTO transactions (user_id, budget_id, category_id, type, montant, description, date_transaction)
             VALUES (:user_id, :budget_id, :category_id, :type, :montant, :description, :date_transaction)"
        );
        $s->execute([
            'user_id'          => $data['user_id'],
            'budget_id'        => $data['budget_id'] ?: null,
            'category_id'      => $data['category_id'],
            'type'             => $data['type'],
            'montant'          => $data['montant'],
            'description'      => $data['description'] ?? null,
            'date_transaction' => $data['date_transaction'],
        ]);
        return (int)self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $s = self::db()->prepare(
            "UPDATE transactions SET category_id=:category_id, type=:type, montant=:montant,
             description=:description, date_transaction=:date_transaction, budget_id=:budget_id
             WHERE id=:id AND user_id=:user_id"
        );
        $s->execute([
            'category_id'      => $data['category_id'],
            'type'             => $data['type'],
            'montant'          => $data['montant'],
            'description'      => $data['description'] ?? null,
            'date_transaction' => $data['date_transaction'],
            'budget_id'        => $data['budget_id'] ?: null,
            'id'               => $id,
            'user_id'          => $data['user_id'],
        ]);
    }

    public static function delete(int $id, int $userId): void
    {
        $s = self::db()->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
        $s->execute([$id, $userId]);
    }

    public static function totalByType(int $userId, string $type, string $month = ''): float
    {
        $sql = "SELECT COALESCE(SUM(montant),0) FROM transactions WHERE user_id = ? AND type = ?";
        $params = [$userId, $type];
        if ($month) { $sql .= " AND DATE_FORMAT(date_transaction,'%Y-%m') = ?"; $params[] = $month; }
        return (float)self::db()->prepare($sql)->execute($params) ? self::db()->prepare($sql)->execute($params) : 0;
    }

    public static function sumByType(int $userId, string $type, string $month = ''): float
    {
        $sql = "SELECT COALESCE(SUM(montant),0) FROM transactions WHERE user_id = :uid AND type = :type";
        $params = ['uid' => $userId, 'type' => $type];
        if ($month) { $sql .= " AND DATE_FORMAT(date_transaction,'%Y-%m') = :month"; $params['month'] = $month; }
        $s = self::db()->prepare($sql);
        $s->execute($params);
        return (float)$s->fetchColumn();
    }

    public static function byCategory(int $userId, string $month = ''): array
    {
        $sql = "SELECT c.nom, c.couleur, c.icone, COALESCE(SUM(t.montant),0) AS total
                FROM transactions t JOIN categories c ON c.id = t.category_id
                WHERE t.user_id = :uid AND t.type = 'expense'";
        $params = ['uid' => $userId];
        if ($month) { $sql .= " AND DATE_FORMAT(t.date_transaction,'%Y-%m') = :month"; $params['month'] = $month; }
        $sql .= " GROUP BY c.id, c.nom, c.couleur, c.icone ORDER BY total DESC";
        $s = self::db()->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    }

    public static function monthlyEvolution(int $userId, int $months = 6): array
    {
        $s = self::db()->prepare(
            "SELECT DATE_FORMAT(date_transaction,'%Y-%m') AS mois,
                    SUM(CASE WHEN type='income'  THEN montant ELSE 0 END) AS revenus,
                    SUM(CASE WHEN type='expense' THEN montant ELSE 0 END) AS depenses
             FROM transactions
             WHERE user_id = ? AND date_transaction >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
             GROUP BY mois ORDER BY mois ASC"
        );
        $s->execute([$userId, $months]);
        return $s->fetchAll();
    }

    public static function globalStats(): array
    {
        $s = self::db()->query(
            "SELECT COUNT(*) AS total,
                    SUM(CASE WHEN type='income'  THEN montant ELSE 0 END) AS total_revenus,
                    SUM(CASE WHEN type='expense' THEN montant ELSE 0 END) AS total_depenses
             FROM transactions"
        );
        return $s->fetch();
    }
}
