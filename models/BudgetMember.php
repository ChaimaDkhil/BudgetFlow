<?php
class BudgetMember
{
    private static function db(): PDO { return Database::getInstance(); }

    public static function add(int $budgetId, int $userId, string $role = 'member'): void
    {
        $s = self::db()->prepare(
            "INSERT IGNORE INTO budget_members (budget_id, user_id, role, status) VALUES (?,?,?,'accepted')"
        );
        $s->execute([$budgetId, $userId, $role]);
    }

    public static function addPending(int $budgetId, int $userId, string $role = 'member'): void
    {
        $s = self::db()->prepare(
            "INSERT IGNORE INTO budget_members (budget_id, user_id, role, status) VALUES (?,?,?,'pending')"
        );
        $s->execute([$budgetId, $userId, $role]);
    }

    public static function updateStatus(int $budgetId, int $userId, string $status): void
    {
        $s = self::db()->prepare(
            "UPDATE budget_members SET status = ? WHERE budget_id = ? AND user_id = ?"
        );
        $s->execute([$status, $budgetId, $userId]);
    }

    public static function remove(int $budgetId, int $userId): void
    {
        $s = self::db()->prepare(
            "DELETE FROM budget_members WHERE budget_id = ? AND user_id = ?"
        );
        $s->execute([$budgetId, $userId]);
    }

    public static function removeAllNonOwners(int $budgetId): void
    {
        $s = self::db()->prepare(
            "DELETE FROM budget_members WHERE budget_id = ? AND role != 'owner'"
        );
        $s->execute([$budgetId]);
    }

    public static function isMember(int $budgetId, int $userId): bool
    {
        $s = self::db()->prepare(
            "SELECT COUNT(*) FROM budget_members WHERE budget_id = ? AND user_id = ?"
        );
        $s->execute([$budgetId, $userId]);
        return (bool)$s->fetchColumn();
    }

    public static function isOwner(int $budgetId, int $userId): bool
    {
        $s = self::db()->prepare(
            "SELECT COUNT(*) FROM budget_members WHERE budget_id = ? AND user_id = ? AND role = 'owner'"
        );
        $s->execute([$budgetId, $userId]);
        return (bool)$s->fetchColumn();
    }

    public static function isPending(int $budgetId, int $userId): bool
    {
        $s = self::db()->prepare(
            "SELECT COUNT(*) FROM budget_members WHERE budget_id = ? AND user_id = ? AND status = 'pending'"
        );
        $s->execute([$budgetId, $userId]);
        return (bool)$s->fetchColumn();
    }

    public static function getMembers(int $budgetId): array
    {
        $s = self::db()->prepare(
            "SELECT u.id, u.nom, u.prenom, u.email, u.avatar, bm.role, bm.status, bm.joined_at
             FROM budget_members bm
             JOIN users u ON u.id = bm.user_id
             WHERE bm.budget_id = ?
             ORDER BY bm.role DESC, u.prenom ASC"
        );
        $s->execute([$budgetId]);
        return $s->fetchAll();
    }
}
