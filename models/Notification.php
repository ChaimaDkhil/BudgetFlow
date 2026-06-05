<?php
class Notification
{
    private static function db(): PDO { return Database::getInstance(); }

    /**
     * Create a notification for a user
     */
    public static function create(int $userId, string $type, string $title, string $message, array $data = []): int
    {
        $s = self::db()->prepare(
            "INSERT INTO notifications (user_id, type, title, message, data)
             VALUES (:user_id, :type, :title, :message, :data)"
        );
        $s->execute([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'data'    => !empty($data) ? json_encode($data) : null,
        ]);
        return (int)self::db()->lastInsertId();
    }

    /**
     * Notify all admin users
     */
    public static function notifyAdmins(string $type, string $title, string $message, array $data = []): void
    {
        $admins = self::db()->query("SELECT id FROM users WHERE role = 'admin' AND statut = 'active'")->fetchAll();
        foreach ($admins as $admin) {
            self::create((int)$admin['id'], $type, $title, $message, $data);
        }
    }

    /**
     * Notify all members of a budget (except a specific user)
     */
    public static function notifyBudgetMembers(int $budgetId, int $exceptUserId, string $type, string $title, string $message, array $data = []): void
    {
        $s = self::db()->prepare(
            "SELECT user_id FROM budget_members
             WHERE budget_id = ? AND user_id != ? AND status = 'accepted'"
        );
        $s->execute([$budgetId, $exceptUserId]);
        $members = $s->fetchAll();
        foreach ($members as $member) {
            self::create((int)$member['user_id'], $type, $title, $message, $data);
        }
        // Also notify budget owner if not the actor
        $s2 = self::db()->prepare("SELECT created_by FROM budgets WHERE id = ?");
        $s2->execute([$budgetId]);
        $budget = $s2->fetch();
        if ($budget && (int)$budget['created_by'] !== $exceptUserId) {
            // Check if owner is not already in members list (to avoid duplicate)
            $alreadyNotified = false;
            foreach ($members as $m) {
                if ((int)$m['user_id'] === (int)$budget['created_by']) {
                    $alreadyNotified = true;
                    break;
                }
            }
            if (!$alreadyNotified) {
                self::create((int)$budget['created_by'], $type, $title, $message, $data);
            }
        }
    }

    /**
     * Get notifications for a user
     */
    public static function getForUser(int $userId, int $limit = 30): array
    {
        $s = self::db()->prepare(
            "SELECT * FROM notifications WHERE user_id = ?
             ORDER BY created_at DESC LIMIT $limit"
        );
        $s->execute([$userId]);
        return $s->fetchAll();
    }

    /**
     * Count unread notifications for a user
     */
    public static function countUnread(int $userId): int
    {
        $s = self::db()->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $s->execute([$userId]);
        return (int)$s->fetchColumn();
    }

    /**
     * Mark a notification as read
     */
    public static function markRead(int $notifId, int $userId): void
    {
        $s = self::db()->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        $s->execute([$notifId, $userId]);
    }

    /**
     * Mark all notifications for a user as read
     */
    public static function markAllRead(int $userId): void
    {
        $s = self::db()->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
        $s->execute([$userId]);
    }

    /**
     * Get a single notification by ID
     */
    public static function getById(int $id): ?array
    {
        $s = self::db()->prepare("SELECT * FROM notifications WHERE id = ?");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }
}
