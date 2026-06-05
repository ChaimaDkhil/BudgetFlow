<div class="page-header">
    <div>
        <h2 class="page-title">Administration</h2>
        <p class="page-subtitle">Supervision globale du système</p>
    </div>
</div>

<!-- Stats globales -->
<div class="kpi-grid">
    <div class="kpi-card kpi-success">
        <div class="kpi-icon"><i class="fa-solid fa-user-check"></i></div>
        <div class="kpi-body"><span class="kpi-label">Comptes actifs</span><span class="kpi-value"><?= $stats['active'] ?></span></div>
    </div>
    <div class="kpi-card kpi-warning">
        <div class="kpi-icon"><i class="fa-solid fa-clock"></i></div>
        <div class="kpi-body"><span class="kpi-label">En attente</span><span class="kpi-value"><?= $stats['pending'] ?></span></div>
    </div>
    <div class="kpi-card kpi-neutral">
        <div class="kpi-icon"><i class="fa-solid fa-piggy-bank"></i></div>
        <div class="kpi-body"><span class="kpi-label">Budgets totaux</span><span class="kpi-value"><?= $stats['budgets'] ?></span></div>
    </div>
    <div class="kpi-card kpi-income">
        <div class="kpi-icon"><i class="fa-solid fa-receipt"></i></div>
        <div class="kpi-body"><span class="kpi-label">Transactions</span><span class="kpi-value"><?= $stats['trans']['total'] ?? 0 ?></span></div>
    </div>
</div>

<!-- Gestion des utilisateurs -->
<div class="card">
    <div class="card-header"><h3><i class="fa-solid fa-users"></i> Gestion des Utilisateurs</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>Utilisateur</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Inscription</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <?php $isMe = $u['id'] == Auth::id(); ?>
            <tr class="<?= $isMe ? 'row-me' : '' ?>">
                <td>
                    <div class="cell-with-icon">
                        <div class="user-avatar xs">
                            <img src="<?= htmlspecialchars(User::getAvatarUrl($u)) ?>" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                        </div>
                        <?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?>
                        <?= $isMe ? '<span class="badge badge-primary ms-1">Vous</span>' : '' ?>
                    </div>
                </td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <span class="badge badge-<?= $u['role']==='admin'?'primary':'secondary' ?>">
                        <?= $u['role']==='admin' ? 'Admin' : 'User' ?>
                    </span>
                </td>
                <td>
                    <?php
                    $sc = ['active'=>'success','pending'=>'warning','deleted'=>'danger'];
                    $sl = ['active'=>'Actif','pending'=>'En attente','deleted'=>'Suspendu'];
                    ?>
                    <span class="badge badge-<?= $sc[$u['statut']] ?? 'secondary' ?>">
                        <?= $sl[$u['statut']] ?? $u['statut'] ?>
                    </span>
                </td>
                <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                <td>
                    <?php if (!$isMe): ?>
                    <div class="action-btns">
                        <?php if ($u['statut']==='pending' || $u['statut']==='deleted'): ?>
                        <button type="button" class="btn btn-sm btn-success" title="Activer/Réactiver" 
                                onclick="document.getElementById('activateUserId').value='<?= $u['id'] ?>'; document.getElementById('activateModal').style.display='flex'">
                            <i class="fa-solid fa-check"></i> Activer
                        </button>
                        <?php endif; ?>
                        <?php if ($u['statut']==='active'): ?>
                        <button type="button" class="btn btn-sm btn-warning" title="Suspendre" 
                                onclick="document.getElementById('suspendUserId').value='<?= $u['id'] ?>'; document.getElementById('suspendModal').style.display='flex'">
                            <i class="fa-solid fa-ban"></i>
                        </button>
                        <?php endif; ?>
                        <form method="POST" action="<?= BASE_URL ?>/admin/role" class="inline-form">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <select name="role" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="user"  <?= $u['role']==='user'  ? 'selected':'' ?>>User</option>
                                <option value="admin" <?= $u['role']==='admin' ? 'selected':'' ?>>Admin</option>
                            </select>
                        </form>
                    </div>
                    <?php else: ?><span class="text-muted">—</span><?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Suspension Compte -->
<div id="suspendModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa-solid fa-ban" style="color:var(--warning)"></i> Confirmer la suspension</h3>
            <button type="button" class="btn-icon" onclick="document.getElementById('suspendModal').style.display='none'" style="background:none;border:none;cursor:pointer;color:var(--text);font-size:16px;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div style="padding:24px;">
            <p style="margin-bottom:20px; font-size:13px; color:var(--text2);">Êtes-vous sûr de vouloir suspendre cet utilisateur ? Il ne pourra plus se connecter jusqu'à ce que son compte soit réactivé.</p>
            <div style="display:flex; justify-content:flex-end; gap:12px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('suspendModal').style.display='none'">Annuler</button>
                <form method="POST" action="<?= BASE_URL ?>/admin/suspend" id="suspendFormGlobal">
                    <input type="hidden" name="id" id="suspendUserId" value="">
                    <button type="submit" class="btn btn-warning">
                        <i class="fa-solid fa-ban"></i> Oui, suspendre
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Activation Compte -->
<div id="activateModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa-solid fa-check" style="color:var(--success)"></i> Confirmer l'activation</h3>
            <button type="button" class="btn-icon" onclick="document.getElementById('activateModal').style.display='none'" style="background:none;border:none;cursor:pointer;color:var(--text);font-size:16px;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div style="padding:24px;">
            <p style="margin-bottom:20px; font-size:13px; color:var(--text2);">Êtes-vous sûr de vouloir activer ou réactiver ce compte ? L'utilisateur pourra immédiatement se connecter au système.</p>
            <div style="display:flex; justify-content:flex-end; gap:12px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('activateModal').style.display='none'">Annuler</button>
                <form method="POST" action="<?= BASE_URL ?>/admin/activate" id="activateFormGlobal">
                    <input type="hidden" name="id" id="activateUserId" value="">
                    <button type="submit" class="btn btn-success">
                        <i class="fa-solid fa-check"></i> Oui, activer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
