<div class="page-header">
    <div>
        <h2 class="page-title">Mes Budgets</h2>
        <p class="page-subtitle">Gérez vos budgets individuels et partagés</p>
    </div>
    <a href="<?= BASE_URL ?>/budgets/create" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Nouveau budget
    </a>
</div>

<?php if (!empty($pendingInvites)): ?>
<div class="pending-invites mb-4">
    <h3 class="mb-3"><i class="fa-solid fa-envelope-open-text text-primary"></i> Invitations en attente</h3>
    <div class="budgets-grid">
        <?php foreach ($pendingInvites as $inv): ?>
        <div class="budget-card budget-status-warning invite-card">
            <div class="budget-card-header bg-light">
                <div class="budget-card-icon">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <div class="budget-card-title">
                    <h3><?= htmlspecialchars($inv['nom']) ?></h3>
                    <div class="text-sm text-muted">Invité par <?= htmlspecialchars($inv['owner_prenom'] . ' ' . $inv['owner_nom']) ?></div>
                </div>
            </div>
            <div class="budget-card-body">
                <p class="mb-3 text-muted text-sm">Voulez-vous rejoindre ce budget partagé ? Vous pourrez consulter et ajouter des dépenses.</p>
                <div class="d-flex gap-2">
                    <form action="<?= BASE_URL ?>/budgets/accept-invite" method="POST" class="flex-grow-1">
                        <input type="hidden" name="budget_id" value="<?= $inv['id'] ?>">
                        <button class="btn btn-success w-100"><i class="fa-solid fa-check"></i> Accepter</button>
                    </form>
                    <form action="<?= BASE_URL ?>/budgets/refuse-invite" method="POST" class="flex-grow-1">
                        <input type="hidden" name="budget_id" value="<?= $inv['id'] ?>">
                        <button class="btn btn-ghost w-100 text-danger"><i class="fa-solid fa-xmark"></i> Refuser</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php if (empty($budgets)): ?>
<div class="card">
    <div class="empty-state large">
        <i class="fa-solid fa-piggy-bank"></i>
        <h3>Aucun budget créé</h3>
        <p>Créez votre premier budget pour suivre vos dépenses.</p>
        <a href="<?= BASE_URL ?>/budgets/create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Créer un budget
        </a>
    </div>
</div>
<?php else: ?>
<div class="budgets-grid">
    <?php foreach ($budgets as $b): ?>
    <?php
        $cls  = $b['pct'] >= 100 ? 'danger' : ($b['pct'] >= 80 ? 'warning' : 'success');
        $icon = $b['type'] === 'shared' ? 'fa-users' : 'fa-user';
        $typeLabel = $b['type'] === 'shared' ? 'Partagé' : 'Individuel';
    ?>
    <div class="budget-card budget-status-<?= $cls ?>">
        <div class="budget-card-header">
            <div class="budget-card-icon">
                <i class="fa-solid <?= $icon ?>"></i>
            </div>
            <div class="budget-card-title">
                <h3><?= htmlspecialchars($b['nom']) ?></h3>
                <span class="badge badge-<?= $b['type']==='shared' ? 'info':'secondary' ?>">
                    <i class="fa-solid <?= $icon ?>"></i> <?= $typeLabel ?>
                </span>
            </div>
            <div class="budget-card-actions">
                <a href="<?= BASE_URL ?>/budgets/show?id=<?= $b['id'] ?>" class="btn-icon" title="Voir"><i class="fa-solid fa-eye"></i></a>
                <?php if ($b['my_role'] === 'owner'): ?>
                <a href="<?= BASE_URL ?>/budgets/edit?id=<?= $b['id'] ?>" class="btn-icon" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" action="<?= BASE_URL ?>/budgets/delete" class="inline-form">
                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                    <button class="btn-icon danger" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="budget-card-body">
            <div class="budget-dates">
                <i class="fa-solid fa-calendar-range"></i>
                <?= date('d/m/Y', strtotime($b['date_debut'])) ?> → <?= date('d/m/Y', strtotime($b['date_fin'])) ?>
            </div>

            <div class="budget-progress-wrap">
                <div class="progress-bar-wrap">
                    <div class="progress-bar progress-<?= $cls ?>" style="width:<?= $b['pct'] ?>%"></div>
                </div>
                <div class="progress-info">
                    <span class="text-muted"><?= number_format($b['spent'],0,',',' ') ?> DT dépensés</span>
                    <span class="<?= $cls ?> fw-600"><?= $b['pct'] ?>%</span>
                </div>
            </div>
            <div class="budget-totals">
                <span>Plafond : <strong><?= number_format($b['plafond_global'],0,',',' ') ?> DT</strong></span>
                <span><?= $b['members_count'] ?> membre<?= $b['members_count']>1?'s':'' ?></span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
