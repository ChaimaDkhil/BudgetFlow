<div class="page-header">
    <div>
        <h2 class="page-title">Modifier la Transaction</h2>
        <p class="page-subtitle"><?= htmlspecialchars($transaction['description'] ?: $transaction['cat_nom']) ?></p>
    </div>
    <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost">
        <i class="fa-solid fa-arrow-left"></i> Retour
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fa-solid fa-circle-exclamation"></i>
    <ul class="m-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<div class="card form-card">
    <form method="POST" action="<?= BASE_URL ?>/transactions/edit" class="form-main">
        <input type="hidden" name="id" value="<?= $transaction['id'] ?>">

        <div class="form-group">
            <label>Type de transaction</label>
            <div class="type-toggle">
                <label class="type-option">
                    <input type="radio" name="type" value="expense"
                           <?= $transaction['type']==='expense' ? 'checked':'' ?>>
                    <span class="type-btn type-expense"><i class="fa-solid fa-arrow-trend-down"></i> Dépense</span>
                </label>
                <label class="type-option">
                    <input type="radio" name="type" value="income"
                           <?= $transaction['type']==='income' ? 'checked':'' ?>>
                    <span class="type-btn type-income"><i class="fa-solid fa-arrow-trend-up"></i> Revenu</span>
                </label>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="montant"><i class="fa-solid fa-coins"></i> Montant (DT)</label>
                <input type="number" id="montant" name="montant" class="form-control"
                       step="0.01" min="0.01" required value="<?= $transaction['montant'] ?>">
            </div>
            <div class="form-group">
                <label for="date_transaction"><i class="fa-solid fa-calendar"></i> Date</label>
                <input type="date" id="date_transaction" name="date_transaction" class="form-control"
                       required value="<?= $transaction['date_transaction'] ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category_id"><i class="fa-solid fa-tag"></i> Catégorie</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $transaction['category_id']==$cat['id'] ? 'selected':'' ?>>
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="budget_id"><i class="fa-solid fa-piggy-bank"></i> Budget</label>
                <select id="budget_id" name="budget_id" class="form-control">
                    <option value="">— Aucun —</option>
                    <?php foreach ($budgets as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= $transaction['budget_id']==$b['id'] ? 'selected':'' ?>>
                        <?= htmlspecialchars($b['nom']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="description"><i class="fa-solid fa-pen-to-square"></i> Description</label>
            <input type="text" id="description" name="description" class="form-control"
                   value="<?= htmlspecialchars($transaction['description'] ?? '') ?>">
        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Mettre à jour</button>
        </div>
    </form>
</div>
