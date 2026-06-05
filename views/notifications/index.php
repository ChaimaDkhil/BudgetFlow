<div class="page-header">
    <div>
        <h2 class="page-title">Mes Notifications</h2>
        <p class="page-subtitle">Historique de vos alertes et activités</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-bell"></i> Toutes les notifications</h3>
    </div>
    
    <?php if (empty($notifications)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-bell-slash"></i>
            <p>Vous n'avez pas encore de notifications.</p>
        </div>
    <?php else: ?>
        <div class="notif-history">
            <?php foreach ($notifications as $n): ?>
                <?php 
                $icon = 'fa-bell';
                if($n['type'] === 'budget_invite') $icon = 'fa-envelope-open-text';
                if($n['type'] === 'transaction') $icon = 'fa-receipt';
                if($n['type'] === 'limit_exceeded') $icon = 'fa-triangle-exclamation';
                ?>
                <div class="notif-item <?= $n['is_read'] ? '' : 'unread' ?>">
                    <div class="notif-icon"><i class="fa-solid <?= $icon ?>"></i></div>
                    <div class="notif-content">
                        <div class="notif-title"><?= htmlspecialchars($n['title']) ?></div>
                        <div class="notif-msg"><?= htmlspecialchars($n['message']) ?></div>
                        <div class="notif-time"><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?></div>
                        
                        <?php if ($n['type'] === 'budget_invite' && !empty($n['data']['budget_id']) && BudgetMember::isPending($n['data']['budget_id'], Auth::id())): ?>
                            <div class="notif-actions">
                                <form action="<?= BASE_URL ?>/budgets/accept-invite" method="POST" class="inline-form">
                                    <input type="hidden" name="budget_id" value="<?= $n['data']['budget_id'] ?>">
                                    <button class="btn btn-sm btn-success">Accepter</button>
                                </form>
                                <form action="<?= BASE_URL ?>/budgets/refuse-invite" method="POST" class="inline-form">
                                    <input type="hidden" name="budget_id" value="<?= $n['data']['budget_id'] ?>">
                                    <button class="btn btn-sm btn-ghost">Refuser</button>
                                </form>
                            </div>
                        <?php elseif ($n['type'] === 'new_user' && Auth::isAdmin() && !empty($n['data']['user_id']) && (User::findById($n['data']['user_id'])['statut'] ?? '') === 'pending'): ?>
                            <div class="notif-actions">
                                <form action="<?= BASE_URL ?>/admin/activate" method="POST" class="inline-form">
                                    <input type="hidden" name="id" value="<?= $n['data']['user_id'] ?>">
                                    <button class="btn btn-sm btn-success">Approuver</button>
                                </form>
                                <form action="<?= BASE_URL ?>/admin/suspend" method="POST" class="inline-form">
                                    <input type="hidden" name="id" value="<?= $n['data']['user_id'] ?>">
                                    <button class="btn btn-sm btn-danger">Rejeter</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
