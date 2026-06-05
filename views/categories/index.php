<div class="page-header">
    <div>
        <h2 class="page-title">Catégories</h2>
        <p class="page-subtitle">Organisez vos transactions par catégories</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('addCatModal').style.display='flex'">
        <i class="fa-solid fa-plus"></i> Nouvelle catégorie
    </button>
</div>

<div class="categories-grid">
    <?php foreach ($categories as $cat): ?>
    <div class="cat-card">
        <div class="cat-card-icon" style="background:<?= $cat['couleur'] ?>22; color:<?= $cat['couleur'] ?>">
            <i class="fa-solid <?= $cat['icone'] ?>"></i>
        </div>
        <div class="cat-card-info">
            <h4><?= htmlspecialchars($cat['nom']) ?></h4>
            <span class="text-muted">
                <?= $cat['type'] === 'income' ? 'Revenu' : ($cat['type'] === 'expense' ? 'Dépense' : 'Les deux') ?>
                <?php if ($cat['is_default']): ?> · <span class="badge badge-secondary">Défaut</span><?php endif; ?>
            </span>
        </div>
        <?php if (!$cat['is_default']): ?>
        <div class="cat-card-actions">
            <button class="btn-icon" title="Modifier"
                onclick="openEditCat(<?= htmlspecialchars(json_encode($cat)) ?>)">
                <i class="fa-solid fa-pen"></i>
            </button>
            <form method="POST" action="<?= BASE_URL ?>/categories/delete" class="inline-form">
                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                <button class="btn-icon danger"><i class="fa-solid fa-trash"></i></button>
            </form>
        </div>
        <?php else: ?>
        <span class="badge badge-primary" style="margin-left:auto">Par défaut</span>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<!-- Modal Ajout -->
<div class="modal-overlay" id="addCatModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa-solid fa-tag"></i> Nouvelle Catégorie</h3>
            <button onclick="document.getElementById('addCatModal').style.display='none'" class="btn-icon">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/categories/create" class="form-main">
            <div class="form-row">
                <div class="form-group" style="flex:2">
                    <label for="add_nom">Nom *</label>
                    <input type="text" id="add_nom" name="nom" class="form-control" required placeholder="Ex: Épargne">
                </div>
                <div class="form-group">
                    <label for="add_couleur">Couleur</label>
                    <input type="color" id="add_couleur" name="couleur" class="form-control form-color" value="#6366f1">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="add_icone">Icône Font Awesome</label>
                    <input type="text" id="add_icone" name="icone" class="form-control" value="fa-tag" placeholder="fa-tag">
                    <small class="text-muted">Ex: fa-car, fa-home, fa-heart</small>
                </div>
                <div class="form-group">
                    <label for="add_type">Type</label>
                    <select id="add_type" name="type" class="form-control">
                        <option value="expense">Dépense</option>
                        <option value="income">Revenu</option>
                        <option value="both">Les deux</option>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="button" onclick="document.getElementById('addCatModal').style.display='none'" class="btn btn-ghost">Annuler</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Créer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Édition -->
<div class="modal-overlay" id="editCatModal" style="display:none" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa-solid fa-pen"></i> Modifier la Catégorie</h3>
            <button onclick="document.getElementById('editCatModal').style.display='none'" class="btn-icon">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/categories/edit" class="form-main" id="editCatForm">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-row">
                <div class="form-group" style="flex:2">
                    <label for="edit_nom">Nom *</label>
                    <input type="text" id="edit_nom" name="nom" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="edit_couleur">Couleur</label>
                    <input type="color" id="edit_couleur" name="couleur" class="form-control form-color">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="edit_icone">Icône</label>
                    <input type="text" id="edit_icone" name="icone" class="form-control">
                </div>
                <div class="form-group">
                    <label for="edit_type">Type</label>
                    <select id="edit_type" name="type" class="form-control">
                        <option value="expense">Dépense</option>
                        <option value="income">Revenu</option>
                        <option value="both">Les deux</option>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="button" onclick="document.getElementById('editCatModal').style.display='none'" class="btn btn-ghost">Annuler</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditCat(cat) {
    document.getElementById('edit_id').value     = cat.id;
    document.getElementById('edit_nom').value    = cat.nom;
    document.getElementById('edit_couleur').value= cat.couleur;
    document.getElementById('edit_icone').value  = cat.icone;
    document.getElementById('edit_type').value   = cat.type;
    document.getElementById('editCatModal').style.display = 'flex';
}
</script>
