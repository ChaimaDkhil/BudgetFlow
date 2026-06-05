<?php
class NotificationController extends Controller
{
    /**
     * API: Get notifications for current user (JSON)
     */
    public function api(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();
        $notifications = Notification::getForUser($userId, 20);
        $unread = Notification::countUnread($userId);

        // Parse JSON data field
        foreach ($notifications as &$n) {
            $n['data'] = $n['data'] ? json_decode($n['data'], true) : [];
        }

        header('Content-Type: application/json');
        echo json_encode([
            'notifications' => $notifications,
            'unread_count'  => $unread,
        ]);
        exit;
    }

    /**
     * API: Mark one notification as read
     */
    public function markRead(): void
    {
        Auth::requireLogin();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            Notification::markRead($id, Auth::id());
        }
        header('Content-Type: application/json');
        echo json_encode(['ok' => true]);
        exit;
    }

    /**
     * API: Mark all notifications as read
     */
    public function markAllRead(): void
    {
        Auth::requireLogin();
        Notification::markAllRead(Auth::id());
        header('Content-Type: application/json');
        echo json_encode(['ok' => true]);
        exit;
    }

    /**
     * Page: Full notification history
     */
    public function index(): void
    {
        Auth::requireLogin();
        Notification::markAllRead(Auth::id());
        $notifications = Notification::getForUser(Auth::id(), 100);
        foreach ($notifications as &$n) {
            $n['data'] = $n['data'] ? json_decode($n['data'], true) : [];
        }
        $this->render('notifications/index', [
            'title'         => 'Notifications',
            'notifications' => $notifications,
        ]);
    }
}
