<!-- Header actions -->
<div class="page-header">
    <div>
        <h2 class="page-title">Mes Transactions</h2>
        <p class="page-subtitle">Gérez vos revenus et dépenses</p>
    </div>
    <div class="header-actions">
        <a href="<?= BASE_URL ?>/transactions/export?type=<?= urlencode($filter_type) ?>&cat=<?= urlencode($filter_cat) ?>" class="btn btn-success">
            <i class="fa-solid fa-file-csv"></i> Exporter CSV
        </a>
        <a href="<?= BASE_URL ?>/transactions/create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Nouvelle transaction
        </a>
    </div>
</div>

<!-- Filtres -->
<div class="card filter-card">
    <form method="GET" action="<?= BASE_URL ?>/transactions" class="filter-form">
        <div class="filter-group">
            <label>Type</label>
            <select name="type" class="form-control form-control-sm">
                <option value="">Tous</option>
                <option value="income"  <?= ($filter_type==='income')  ? 'selected':'' ?>>Revenus</option>
                <option value="expense" <?= ($filter_type==='expense') ? 'selected':'' ?>>Dépenses</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Catégorie</label>
            <select name="cat" class="form-control form-control-sm">
                <option value="">Toutes</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $filter_cat==$cat['id'] ? 'selected':'' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-secondary btn-sm"><i class="fa-solid fa-filter"></i> Filtrer</button>
        <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost btn-sm">Réinitialiser</a>
    </form>
</div>

<!-- Table -->
<div class="card">
    <?php if (empty($transactions)): ?>
    <div class="empty-state large">
        <i class="fa-solid fa-receipt"></i>
        <h3>Aucune transaction trouvée</h3>
        <p>Commencez par ajouter vos revenus et dépenses.</p>
        <a href="<?= BASE_URL ?>/transactions/create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Ajouter une transaction
        </a>
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Catégorie</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $t): ?>
                <tr>
                    <td>
                        <div class="cell-with-icon">
                            <div class="cat-dot" style="background:<?= $t['couleur'] ?>"></div>
                            <?= htmlspecialchars($t['description'] ?: '—') ?>
                        </div>
                    </td>
                    <td>
                        <span class="badge-cat" style="background:<?= $t['couleur'] ?>22;color:<?= $t['couleur'] ?>">
                            <i class="fa-solid <?= $t['icone'] ?>"></i> <?= htmlspecialchars($t['cat_nom']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($t['type']==='income'): ?>
                        <span class="badge badge-success"><i class="fa-solid fa-arrow-up"></i> Revenu</span>
                        <?php else: ?>
                        <span class="badge badge-danger"><i class="fa-solid fa-arrow-down"></i> Dépense</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d/m/Y', strtotime($t['date_transaction'])) ?></td>
                    <td>
                        <strong class="<?= $t['type']==='income' ? 'text-success' : 'text-danger' ?>">
                            <?= $t['type']==='income' ? '+' : '-' ?><?= number_format($t['montant'],2,',',' ') ?> DT
                        </strong>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?= BASE_URL ?>/transactions/edit?id=<?= $t['id'] ?>" class="btn-icon" title="Modifier">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="POST" action="<?= BASE_URL ?>/transactions/delete" class="inline-form">
                                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                <button type="submit" class="btn-icon danger" title="Supprimer">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
