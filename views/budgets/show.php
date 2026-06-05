<?php
$cls = $pct >= 100 ? 'danger' : ($pct >= 80 ? 'warning' : 'success');
$statusLabel = $pct >= 100 ? 'Dépassé' : ($pct >= 80 ? 'Proche limite' : 'Maîtrisé');
?>
<div class="page-header">
    <div>
        <h2 class="page-title"><?= htmlspecialchars($budget['nom']) ?></h2>
        <p class="page-subtitle">
            <?= date('d/m/Y', strtotime($budget['date_debut'])) ?> →
            <?= date('d/m/Y', strtotime($budget['date_fin'])) ?>
            <span class="badge badge-<?= $cls ?> ms-2"><?= $statusLabel ?></span>
        </p>
    </div>
    <div class="header-actions">
        <?php if ($isOwner): ?>
        <a href="<?= BASE_URL ?>/budgets/edit?id=<?= $budget['id'] ?>" class="btn btn-secondary">
            <i class="fa-solid fa-pen"></i> Modifier
        </a>
        <?php else: ?>
        <form method="POST" action="<?= BASE_URL ?>/budgets/leave" class="inline-form">
            <input type="hidden" name="budget_id" value="<?= $budget['id'] ?>">
            <button class="btn btn-ghost">Quitter</button>
        </form>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/budgets" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>
</div>

<!-- KPIs Budget -->
<div class="kpi-grid-3">
    <div class="kpi-card kpi-<?= $cls ?>">
        <div class="kpi-icon"><i class="fa-solid fa-coins"></i></div>
        <div class="kpi-body">
            <span class="kpi-label">Plafond global</span>
            <span class="kpi-value"><?= number_format($budget['plafond_global'],2,',',' ') ?> DT</span>
        </div>
    </div>
    <div class="kpi-card kpi-expense">
        <div class="kpi-icon"><i class="fa-solid fa-arrow-trend-down"></i></div>
        <div class="kpi-body">
            <span class="kpi-label">Dépensé</span>
            <span class="kpi-value"><?= number_format($spent,2,',',' ') ?> DT</span>
        </div>
    </div>
    <div class="kpi-card kpi-income">
        <div class="kpi-icon"><i class="fa-solid fa-arrow-trend-up"></i></div>
        <div class="kpi-body">
            <span class="kpi-label">Restant</span>
            <span class="kpi-value"><?= number_format(max(0, $budget['plafond_global'] - $spent),2,',',' ') ?> DT</span>
        </div>
    </div>
</div>

<!-- Barre de progression globale -->
<div class="card">
    <div class="card-header"><h3><i class="fa-solid fa-gauge"></i> Consommation globale</h3></div>
    <div style="padding:0 24px 24px">
        <div class="progress-bar-wrap progress-lg">
            <div class="progress-bar progress-<?= $cls ?>" style="width:<?= $pct ?>%"></div>
        </div>
        <div class="progress-info mt-2">
            <span class="text-muted"><?= number_format($spent,0,',',' ') ?> DT sur <?= number_format($budget['plafond_global'],0,',',' ') ?> DT</span>
            <strong class="<?= $cls ?>"><?= $pct ?>%</strong>
        </div>
    </div>
</div>

<div class="bottom-grid">
    <!-- Membres -->
    <div class="card">
        <div class="card-header">
            <?php $activeMembers = array_filter($members, fn($m) => $m['status'] === 'accepted'); ?>
            <h3><i class="fa-solid fa-users"></i> Membres (<?= count($activeMembers) ?>)</h3>
            <?php if ($isOwner): ?>
            <button class="btn btn-sm btn-secondary" onclick="document.getElementById('inviteModal').style.display='flex'">
                <i class="fa-solid fa-user-plus"></i> Inviter
            </button>
            <?php endif; ?>
        </div>
        <div style="padding:0 24px 24px">
            <?php foreach ($activeMembers as $m): ?>
            <div class="member-item">
                <div class="user-avatar sm">
                    <img src="<?= htmlspecialchars(User::getAvatarUrl($m)) ?>" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                </div>
                <div class="member-info">
                    <span class="member-name"><?= htmlspecialchars($m['prenom'].' '.$m['nom']) ?></span>
                    <span class="member-email"><?= htmlspecialchars($m['email']) ?></span>
                </div>
                <span class="badge badge-<?= $m['role']==='owner' ? 'primary':'secondary' ?>">
                    <?= $m['role']==='owner' ? 'Propriétaire' : 'Membre' ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Par catégorie -->
    <div class="card">
        <div class="card-header"><h3><i class="fa-solid fa-chart-bar"></i> Par catégorie</h3></div>
        <div style="padding:0 24px 24px">
            <?php foreach ($byCategory as $bc):
                $cp  = $bc['plafond'] > 0 ? min(100, round(($bc['spent']/$bc['plafond'])*100)) : 0;
                $cc  = $cp >= 100 ? 'danger' : ($cp >= 80 ? 'warning' : 'success');
            ?>
            <div class="cat-progress-item">
                <div class="cat-progress-header">
                    <span style="color:<?= $bc['couleur'] ?>">
                        <i class="fa-solid <?= $bc['icone'] ?>"></i> <?= htmlspecialchars($bc['nom']) ?>
                    </span>
                    <span><?= number_format($bc['spent'],0,',',' ') ?> DT
                        <?php if ($bc['plafond']>0): ?>/ <?= number_format($bc['plafond'],0,',',' ') ?> DT<?php endif; ?>
                    </span>
                </div>
                <?php if ($bc['plafond']>0): ?>
                <div class="progress-bar-wrap">
                    <div class="progress-bar progress-<?= $cc ?>" style="width:<?= $cp ?>%"></div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Transactions du budget -->
<div class="card">
    <div class="card-header">
        <h3><i class="fa-solid fa-list"></i> Transactions (<?= count($transactions) ?>)</h3>
        <a href="<?= BASE_URL ?>/transactions/create" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus"></i> Ajouter
        </a>
    </div>
    <?php if (empty($transactions)): ?>
    <div class="empty-state"><i class="fa-solid fa-receipt"></i><p>Aucune transaction liée à ce budget.</p></div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Description</th><th>Auteur</th><th>Catégorie</th><th>Date</th><th>Montant</th></tr></thead>
            <tbody>
            <?php foreach ($transactions as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['description'] ?: '—') ?></td>
                <td><?= htmlspecialchars($t['prenom'].' '.$t['user_nom']) ?></td>
                <td><span class="badge-cat" style="background:<?= $t['couleur'] ?>22;color:<?= $t['couleur'] ?>">
                    <i class="fa-solid <?= $t['icone'] ?>"></i> <?= htmlspecialchars($t['cat_nom']) ?>
                </span></td>
                <td><?= date('d/m/Y', strtotime($t['date_transaction'])) ?></td>
                <td><strong class="<?= $t['type']==='income'?'text-success':'text-danger' ?>">
                    <?= $t['type']==='income'?'+':'-' ?><?= number_format($t['montant'],2,',',' ') ?> DT
                </strong></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Invitation -->
<?php if ($isOwner): ?>
<div class="modal-overlay" id="inviteModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa-solid fa-user-plus"></i> Inviter un membre</h3>
            <button onclick="document.getElementById('inviteModal').style.display='none'" class="btn-icon">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/budgets/invite" class="form-main">
            <input type="hidden" name="budget_id" value="<?= $budget['id'] ?>">
            <div class="form-group">
                <label for="inv_email"><i class="fa-solid fa-envelope"></i> Email de l'utilisateur</label>
                <input type="email" id="inv_email" name="email" class="form-control"
                       placeholder="utilisateur@email.com" required>
            </div>
            <div class="form-actions">
                <button type="button" onclick="document.getElementById('inviteModal').style.display='none'" class="btn btn-ghost">Annuler</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Inviter</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
