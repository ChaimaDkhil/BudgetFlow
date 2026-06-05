<?php
$soldeClass = $solde >= 0 ? 'success' : 'danger';
$month_label = date('F Y');
?>

<!-- Alertes budgétaires -->
<?php if (!empty($alerts)): ?>
<div class="alerts-bar">
    <?php foreach ($alerts as $a): ?>
    <div class="alert-item alert-<?= $a['type'] ?>">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span>
            <strong><?= htmlspecialchars($a['budget']) ?></strong> :
            <?= $a['pct'] ?>% du budget consommé
            <?= $a['type'] === 'danger' ? '— <strong>Dépassement !</strong>' : '— Proche de la limite' ?>
        </span>
        <button class="flash-close" style="margin-left: auto;" onclick="this.parentElement.remove()" title="Fermer cette alerte">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card kpi-income">
        <div class="kpi-icon"><i class="fa-solid fa-arrow-trend-up"></i></div>
        <div class="kpi-body">
            <span class="kpi-label">Revenus du mois</span>
            <span class="kpi-value"><?= number_format($revenus, 2, ',', ' ') ?> DT</span>
        </div>
    </div>
    <div class="kpi-card kpi-expense">
        <div class="kpi-icon"><i class="fa-solid fa-arrow-trend-down"></i></div>
        <div class="kpi-body">
            <span class="kpi-label">Dépenses du mois</span>
            <span class="kpi-value"><?= number_format($depenses, 2, ',', ' ') ?> DT</span>
        </div>
    </div>
    <div class="kpi-card kpi-<?= $soldeClass ?>">
        <div class="kpi-icon"><i class="fa-solid fa-scale-balanced"></i></div>
        <div class="kpi-body">
            <span class="kpi-label">Solde disponible</span>
            <span class="kpi-value"><?= ($solde >= 0 ? '+' : '') . number_format($solde, 2, ',', ' ') ?> DT</span>
        </div>
    </div>
    <div class="kpi-card kpi-neutral">
        <div class="kpi-icon"><i class="fa-solid fa-piggy-bank"></i></div>
        <div class="kpi-body">
            <span class="kpi-label">Budgets actifs</span>
            <span class="kpi-value"><?= count($budgets) ?></span>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="charts-grid">
    <!-- Camembert Catégories -->
    <div class="card chart-card">
        <div class="card-header">
            <h3><i class="fa-solid fa-chart-pie"></i> Dépenses par catégorie</h3>
            <span class="card-subtitle"><?= $month_label ?></span>
        </div>
        <div class="chart-wrapper">
            <?php if (empty($byCategory)): ?>
            <div class="empty-chart"><i class="fa-solid fa-chart-pie"></i><p>Aucune dépense ce mois</p></div>
            <?php else: ?>
            <canvas id="categoryChart"></canvas>
            <?php endif; ?>
        </div>
    </div>

    <!-- Courbe Évolution -->
    <div class="card chart-card chart-wide">
        <div class="card-header">
            <h3><i class="fa-solid fa-chart-line"></i> Évolution sur 6 mois</h3>
        </div>
        <div class="chart-wrapper">
            <?php if (empty($evolution)): ?>
            <div class="empty-chart"><i class="fa-solid fa-chart-line"></i><p>Pas encore de données</p></div>
            <?php else: ?>
            <canvas id="evolutionChart"></canvas>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bottom Row: Transactions Récentes + Budgets -->
<div class="bottom-grid">
    <!-- Transactions récentes -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-clock-rotate-left"></i> Transactions récentes</h3>
            <a href="<?= BASE_URL ?>/transactions" class="btn-link">Voir tout <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <?php if (empty($recent)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-receipt"></i>
            <p>Aucune transaction. <a href="<?= BASE_URL ?>/transactions/create">Ajouter la première</a></p>
        </div>
        <?php else: ?>
        <div class="transaction-list">
            <?php foreach ($recent as $t): ?>
            <div class="transaction-item">
                <div class="t-icon" style="background: <?= $t['couleur'] ?>22; color: <?= $t['couleur'] ?>">
                    <i class="fa-solid <?= $t['icone'] ?>"></i>
                </div>
                <div class="t-info">
                    <span class="t-desc"><?= htmlspecialchars($t['description'] ?: $t['cat_nom']) ?></span>
                    <span class="t-cat"><?= htmlspecialchars($t['cat_nom']) ?> · <?= date('d/m/Y', strtotime($t['date_transaction'])) ?></span>
                </div>
                <span class="t-amount <?= $t['type'] === 'income' ? 'amount-in' : 'amount-out' ?>">
                    <?= $t['type'] === 'income' ? '+' : '-' ?><?= number_format($t['montant'], 2, ',', ' ') ?> DT
                </span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="card-footer">
            <a href="<?= BASE_URL ?>/transactions/create" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Nouvelle transaction
            </a>
        </div>
    </div>

    <!-- Budgets -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-piggy-bank"></i> Mes Budgets</h3>
            <a href="<?= BASE_URL ?>/budgets" class="btn-link">Voir tout <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <?php if (empty($budgets)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-piggy-bank"></i>
            <p>Aucun budget. <a href="<?= BASE_URL ?>/budgets/create">En créer un</a></p>
        </div>
        <?php else: ?>
        <div class="budget-list">
            <?php foreach (array_slice($budgets, 0, 4) as $b):
                $spent  = Budget::getSpent($b['id']);
                $pct    = $b['plafond_global'] > 0 ? min(100, round(($spent / $b['plafond_global']) * 100)) : 0;
                $cls    = $pct >= 100 ? 'danger' : ($pct >= 80 ? 'warning' : 'success');
            ?>
            <div class="budget-item">
                <div class="budget-info">
                    <span class="budget-name"><?= htmlspecialchars($b['nom']) ?></span>
                    <span class="budget-meta">
                        <?= $b['type'] === 'shared' ? '<i class="fa-solid fa-users"></i> Partagé' : '<i class="fa-solid fa-user"></i> Individuel' ?>
                        · <?= date('d/m', strtotime($b['date_fin'])) ?>
                    </span>
                </div>
                <div class="budget-progress">
                    <div class="progress-bar-wrap">
                        <div class="progress-bar progress-<?= $cls ?>" style="width:<?= $pct ?>%"></div>
                    </div>
                    <span class="progress-label <?= $cls ?>"><?= $pct ?>%</span>
                </div>
                <div class="budget-amounts">
                    <span><?= number_format($spent,0,',',' ') ?> / <?= number_format($b['plafond_global'],0,',',' ') ?> DT</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="card-footer">
            <a href="<?= BASE_URL ?>/budgets/create" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Nouveau budget
            </a>
        </div>
    </div>
</div>

<script>
// Données pour les graphiques
window.dashboardData = {
    categories: {
        labels: <?= json_encode(array_column($byCategory, 'nom')) ?>,
        data:   <?= json_encode(array_map(fn($r) => (float)$r['total'], $byCategory)) ?>,
        colors: <?= json_encode(array_column($byCategory, 'couleur')) ?>
    },
    evolution: {
        labels:   <?= json_encode(array_column($evolution, 'mois')) ?>,
        revenus:  <?= json_encode(array_map(fn($r) => (float)$r['revenus'], $evolution)) ?>,
        depenses: <?= json_encode(array_map(fn($r) => (float)$r['depenses'], $evolution)) ?>
    }
};
</script>
