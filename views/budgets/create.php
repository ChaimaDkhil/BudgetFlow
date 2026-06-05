<div class="page-header">
    <div>
        <h2 class="page-title">Nouveau Budget</h2>
        <p class="page-subtitle">Définissez vos objectifs et plafonds</p>
    </div>
    <a href="<?= BASE_URL ?>/budgets" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Retour</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i>
    <ul class="m-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<div class="card form-card">
<form method="POST" action="<?= BASE_URL ?>/budgets/create" class="form-main">

    <div class="form-row">
        <div class="form-group" style="flex:2">
            <label for="nom"><i class="fa-solid fa-tag"></i> Nom du budget *</label>
            <input type="text" id="nom" name="nom" class="form-control" required
                   placeholder="Ex: Budget famille mai, Colocation..."
                   value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="type"><i class="fa-solid fa-users"></i> Type</label>
            <select id="type" name="type" class="form-control" onchange="toggleInviteSection(this.value)">
                <option value="individual" <?= ($old['type']??'individual')==='individual' ? 'selected':'' ?>>Individuel</option>
                <option value="shared"     <?= ($old['type']??'')==='shared' ? 'selected':'' ?>>Partagé</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label for="description"><i class="fa-solid fa-align-left"></i> Description</label>
        <textarea id="description" name="description" class="form-control" rows="2"
                  placeholder="Objectif, contexte..."><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="periode"><i class="fa-solid fa-rotate"></i> Période</label>
            <select id="periode" name="periode" class="form-control">
                <option value="monthly" <?= ($old['periode']??'monthly')==='monthly' ? 'selected':'' ?>>Mensuelle</option>
                <option value="weekly"  <?= ($old['periode']??'')==='weekly' ? 'selected':'' ?>>Hebdomadaire</option>
                <option value="custom"  <?= ($old['periode']??'')==='custom' ? 'selected':'' ?>>Personnalisée</option>
            </select>
        </div>
        <div class="form-group">
            <label for="plafond_global"><i class="fa-solid fa-coins"></i> Plafond global (DT) *</label>
            <input type="number" id="plafond_global" name="plafond_global" class="form-control"
                   min="1" step="0.01" required value="<?= htmlspecialchars($old['plafond_global'] ?? '') ?>"
                   placeholder="Ex: 5000">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="date_debut"><i class="fa-solid fa-calendar-day"></i> Date de début *</label>
            <input type="date" id="date_debut" name="date_debut" class="form-control" required
                   value="<?= htmlspecialchars($old['date_debut'] ?? date('Y-m-01')) ?>">
        </div>
        <div class="form-group">
            <label for="date_fin"><i class="fa-solid fa-calendar-check"></i> Date de fin *</label>
            <input type="date" id="date_fin" name="date_fin" class="form-control" required
                   value="<?= htmlspecialchars($old['date_fin'] ?? date('Y-m-t')) ?>">
        </div>
    </div>

    <!-- Inviter des membres (partagé) -->
    <div id="inviteSection" style="display:none">
        <div class="section-divider">
            <span><i class="fa-solid fa-user-plus"></i> Inviter des membres <span class="text-muted">(optionnel)</span></span>
        </div>
        <div id="inviteList">
            <div class="invite-row" style="display:flex;gap:10px;align-items:center;margin-bottom:10px">
                <input type="email" name="invite_emails[]" class="form-control"
                       placeholder="utilisateur@email.com">
                <button type="button" class="btn btn-ghost btn-sm" onclick="removeInviteRow(this)" title="Supprimer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="addInviteRow()" style="margin-bottom:12px">
            <i class="fa-solid fa-plus"></i> Ajouter un membre
        </button>
    </div>

    <!-- Plafonds par catégorie -->
    <div class="section-divider">
        <span><i class="fa-solid fa-sliders"></i> Plafonds par catégorie <span class="text-muted">(optionnel)</span></span>
    </div>
    <div class="cat-limits-grid">
        <?php foreach ($categories as $cat): ?>
        <div class="cat-limit-item">
            <div class="cat-limit-label" style="color:<?= $cat['couleur'] ?>">
                <i class="fa-solid <?= $cat['icone'] ?>"></i>
                <span><?= htmlspecialchars($cat['nom']) ?></span>
            </div>
            <input type="number" name="cat_plafond[<?= $cat['id'] ?>]"
                   class="form-control form-control-sm" min="0" step="1"
                   placeholder="0 DT">
        </div>
        <?php endforeach; ?>
    </div>

    <div class="form-actions">
        <a href="<?= BASE_URL ?>/budgets" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Créer le budget</button>
    </div>
</form>
</div>

<script>
function toggleInviteSection(val) {
    var section = document.getElementById('inviteSection');
    if (val === 'shared') {
        section.style.display = 'block';
    } else {
        section.style.display = 'none';
        // clear all email inputs when switching back
        var inputs = section.querySelectorAll('input[type=email]');
        inputs.forEach(function(i){ i.value = ''; });
    }
}

function addInviteRow() {
    var list = document.getElementById('inviteList');
    var row = document.createElement('div');
    row.className = 'invite-row';
    row.style.cssText = 'display:flex;gap:10px;align-items:center;margin-bottom:10px';
    row.innerHTML = '<input type="email" name="invite_emails[]" class="form-control" placeholder="utilisateur@email.com">'
        + '<button type="button" class="btn btn-ghost btn-sm" onclick="removeInviteRow(this)" title="Supprimer"><i class="fa-solid fa-xmark"></i></button>';
    list.appendChild(row);
}

function removeInviteRow(btn) {
    var rows = document.querySelectorAll('#inviteList .invite-row');
    if (rows.length > 1) {
        btn.closest('.invite-row').remove();
    } else {
        // keep one row, just clear it
        btn.closest('.invite-row').querySelector('input').value = '';
    }
}

// Restore state on page reload (e.g. after validation error)
document.addEventListener('DOMContentLoaded', function(){
    var sel = document.getElementById('type');
    if (sel) toggleInviteSection(sel.value);

    <?php if (!empty($old['invite_emails'])): ?>
    // Re-populate invite rows from old POST data
    var existingEmails = <?= json_encode(array_filter($old['invite_emails'] ?? [])) ?>;
    if (existingEmails.length > 1) {
        for (var i = 1; i < existingEmails.length; i++) {
            addInviteRow();
        }
    }
    var inputs = document.querySelectorAll('#inviteList input[type=email]');
    existingEmails.forEach(function(email, idx){
        if (inputs[idx]) inputs[idx].value = email;
    });
    <?php endif; ?>
});
</script>
