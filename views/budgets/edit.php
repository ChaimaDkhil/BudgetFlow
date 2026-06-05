<?php
$currentType = $budget['type'];
?>
<div class="page-header">
    <div>
        <h2 class="page-title">Modifier le Budget</h2>
        <p class="page-subtitle"><?= htmlspecialchars($budget['nom']) ?></p>
    </div>
    <a href="<?= BASE_URL ?>/budgets/show?id=<?= $budget['id'] ?>" class="btn btn-ghost">
        <i class="fa-solid fa-arrow-left"></i> Retour
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i>
    <ul class="m-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<!-- ════════════════════════════════════════════════════
     MAIN EDIT FORM
     ════════════════════════════════════════════════════ -->
<div class="card form-card">
<form method="POST" action="<?= BASE_URL ?>/budgets/edit" class="form-main">
    <input type="hidden" name="id" value="<?= $budget['id'] ?>">

    <div class="form-row">
        <div class="form-group" style="flex:2">
            <label for="nom"><i class="fa-solid fa-tag"></i> Nom du budget *</label>
            <input type="text" id="nom" name="nom" class="form-control" required
                   value="<?= htmlspecialchars($old['nom'] ?? $budget['nom']) ?>">
        </div>
        <div class="form-group">
            <label for="type"><i class="fa-solid fa-users"></i> Type</label>
            <select id="type" name="type" class="form-control" onchange="toggleSharedSections(this.value)">
                <option value="individual" <?= ($old['type'] ?? $currentType) === 'individual' ? 'selected' : '' ?>>Individuel</option>
                <option value="shared"     <?= ($old['type'] ?? $currentType) === 'shared'     ? 'selected' : '' ?>>Partagé</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label for="description"><i class="fa-solid fa-align-left"></i> Description</label>
        <textarea id="description" name="description" class="form-control" rows="2"><?= htmlspecialchars($old['description'] ?? $budget['description'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="periode"><i class="fa-solid fa-rotate"></i> Période</label>
            <select id="periode" name="periode" class="form-control">
                <option value="monthly" <?= ($old['periode'] ?? $budget['periode']) === 'monthly' ? 'selected' : '' ?>>Mensuelle</option>
                <option value="weekly"  <?= ($old['periode'] ?? $budget['periode']) === 'weekly'  ? 'selected' : '' ?>>Hebdomadaire</option>
                <option value="custom"  <?= ($old['periode'] ?? $budget['periode']) === 'custom'  ? 'selected' : '' ?>>Personnalisée</option>
            </select>
        </div>
        <div class="form-group">
            <label for="plafond_global"><i class="fa-solid fa-coins"></i> Plafond global (DT) *</label>
            <input type="number" id="plafond_global" name="plafond_global" class="form-control"
                   min="1" step="0.01" required value="<?= $old['plafond_global'] ?? $budget['plafond_global'] ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="date_debut"><i class="fa-solid fa-calendar-day"></i> Date de début *</label>
            <input type="date" id="date_debut" name="date_debut" class="form-control" required
                   value="<?= $old['date_debut'] ?? $budget['date_debut'] ?>">
        </div>
        <div class="form-group">
            <label for="date_fin"><i class="fa-solid fa-calendar-check"></i> Date de fin *</label>
            <input type="date" id="date_fin" name="date_fin" class="form-control" required
                   value="<?= $old['date_fin'] ?? $budget['date_fin'] ?>">
        </div>
    </div>

    <!-- Inviter de nouveaux membres (visible uniquement si partagé) -->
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
            <?php
                $catVal = '';
                if (isset($old['cat_plafond'][$cat['id']])) {
                    $catVal = (float)$old['cat_plafond'][$cat['id']] > 0 ? $old['cat_plafond'][$cat['id']] : '';
                } elseif (isset($catLimits[$cat['id']]) && $catLimits[$cat['id']] > 0) {
                    $catVal = $catLimits[$cat['id']];
                }
            ?>
            <input type="number" name="cat_plafond[<?= $cat['id'] ?>]"
                   class="form-control form-control-sm" min="0" step="1"
                   placeholder="0 DT" value="<?= htmlspecialchars((string)$catVal) ?>">
        </div>
        <?php endforeach; ?>
    </div>

    <div class="form-actions">
        <a href="<?= BASE_URL ?>/budgets/show?id=<?= $budget['id'] ?>" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Mettre à jour</button>
    </div>
</form>
</div>
<!-- ════ END MAIN FORM ════ -->


<!-- ════════════════════════════════════════════════════
     MEMBRES ACTUELS — SECTION SEPARATE (hors form principal)
     Chaque bouton "Retirer" a son propre mini-form POST indépendant
     ════════════════════════════════════════════════════ -->
<?php if (!empty($members) && count($members) > 1): ?>
<div id="membersSection" class="card form-card" style="margin-top:16px;<?= $currentType !== 'shared' ? 'display:none' : '' ?>">
    <div class="form-main">
        <div class="section-divider" style="margin-top:0">
            <span><i class="fa-solid fa-users"></i> Membres actuels</span>
        </div>
        <div class="members-edit-list">
            <?php foreach ($members as $m): ?>
            <div class="member-edit-row">
                <div class="member-info">
                    <?php
                        $avPath = !empty($m['avatar']) ? $m['avatar'] : '';
                        $avatarUrl = $avPath
                            ? BASE_URL . '/public/uploads/avatars/' . $avPath
                            : 'https://ui-avatars.com/api/?name=' . urlencode($m['prenom'].' '.$m['nom']) . '&background=6366f1&color=fff&size=36';
                    ?>
                    <img src="<?= $avatarUrl ?>" alt="" class="member-avatar-sm"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($m['prenom'].' '.$m['nom']) ?>&background=6366f1&color=fff&size=36'">
                    <div>
                        <span class="member-name"><?= htmlspecialchars($m['prenom'].' '.$m['nom']) ?></span>
                        <span class="member-email text-muted"><?= htmlspecialchars($m['email']) ?></span>
                    </div>
                </div>
                <div class="member-meta">
                    <?php if ($m['role'] === 'owner'): ?>
                        <span class="badge badge-owner"><i class="fa-solid fa-crown"></i> Propriétaire</span>
                    <?php else: ?>
                        <span class="badge badge-<?= $m['status'] === 'accepted' ? 'member' : 'pending' ?>">
                            <?= $m['status'] === 'accepted' ? 'Membre' : 'En attente' ?>
                        </span>
                        <!-- Mini form POST indépendant — JAMAIS imbriqué dans un autre form -->
                        <?php
                            $removeUrl = BASE_URL . '/budgets/remove-member?budget_id=' . (int)$budget['id'] . '&member_id=' . (int)$m['id'];
                            $confirmMsg = "Retirer " . addslashes($m['prenom'] . ' ' . $m['nom']) . " du budget ?";
                        ?>
                        <a href="<?= $removeUrl ?>" 
                           class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-user-minus"></i> Retirer
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>


<style>
.members-edit-list { display:flex; flex-direction:column; gap:10px; margin-bottom:8px; }
.member-edit-row {
    display:flex; align-items:center; justify-content:space-between;
    padding:10px 14px; border-radius:10px;
    background:var(--bg-secondary,rgba(99,102,241,.06));
    border:1px solid var(--border-color,rgba(99,102,241,.15));
    gap:12px;
}
.member-info { display:flex; align-items:center; gap:12px; flex:1; min-width:0; }
.member-avatar-sm { width:36px; height:36px; border-radius:50%; object-fit:cover; flex-shrink:0; }
.member-name  { display:block; font-weight:600; font-size:.9rem; }
.member-email { display:block; font-size:.78rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.member-meta  { display:flex; align-items:center; gap:8px; flex-shrink:0; }
.badge { padding:3px 10px; border-radius:20px; font-size:.75rem; font-weight:600; }
.badge-owner   { background:rgba(234,179,8,.18);  color:#b45309; }
.badge-member  { background:rgba(99,102,241,.15); color:#6366f1; }
.badge-pending { background:rgba(156,163,175,.2); color:#6b7280; }
</style>

<script>
(function () {
    function toggleSharedSections(val) {
        var invite  = document.getElementById('inviteSection');
        var members = document.getElementById('membersSection');
        if (val === 'shared') {
            if (invite)  invite.style.display = 'block';
            if (members) members.style.display = 'block';
        } else {
            if (invite)  { invite.style.display = 'none'; clearInvites(); }
            if (members) members.style.display = 'none';
        }
    }

    function clearInvites() {
        var sec = document.getElementById('inviteSection');
        if (sec) sec.querySelectorAll('input[type=email]').forEach(function(i){ i.value=''; });
    }

    window.toggleSharedSections = toggleSharedSections;

    window.addInviteRow = function () {
        var list = document.getElementById('inviteList');
        var row  = document.createElement('div');
        row.className = 'invite-row';
        row.style.cssText = 'display:flex;gap:10px;align-items:center;margin-bottom:10px';
        row.innerHTML = '<input type="email" name="invite_emails[]" class="form-control" placeholder="utilisateur@email.com">'
            + '<button type="button" class="btn btn-ghost btn-sm" onclick="removeInviteRow(this)"><i class="fa-solid fa-xmark"></i></button>';
        list.appendChild(row);
    };

    window.removeInviteRow = function (btn) {
        var rows = document.querySelectorAll('#inviteList .invite-row');
        if (rows.length > 1) {
            btn.closest('.invite-row').remove();
        } else {
            btn.closest('.invite-row').querySelector('input').value = '';
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        var sel = document.getElementById('type');
        if (sel) toggleSharedSections(sel.value);

        <?php if (!empty($old['invite_emails'])): ?>
        var emails = <?= json_encode(array_values(array_filter($old['invite_emails'] ?? []))) ?>;
        for (var i = 1; i < emails.length; i++) { window.addInviteRow(); }
        document.querySelectorAll('#inviteList input[type=email]').forEach(function(inp, idx){
            if (emails[idx]) inp.value = emails[idx];
        });
        <?php endif; ?>
    });
}());
</script>
