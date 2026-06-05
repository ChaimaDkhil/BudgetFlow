<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2 class="page-title">Gestion des Utilisateurs</h2>
        <p class="page-subtitle">Ajouter, modifier ou supprimer des comptes</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('addUserForm').style.display='block'">
        <i class="fa-solid fa-user-plus"></i> Nouvel Utilisateur
    </button>
</div>

<!-- Formulaire d'ajout (Caché par défaut) -->
<div class="card mb-4" id="addUserForm" style="display: none;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3><i class="fa-solid fa-user-plus"></i> Ajouter un utilisateur</h3>
        <button class="btn btn-sm btn-secondary" onclick="document.getElementById('addUserForm').style.display='none'">
            <i class="fa-solid fa-times"></i> Fermer
        </button>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/admin/users/add">
            <div class="form-row">
                <div class="form-group" style="flex: 1; margin-right: 10px;">
                    <label>Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 1; margin-left: 10px;">
                    <label>Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
            </div>
            
            <div class="form-row mt-3">
                <div class="form-group" style="flex: 1; margin-right: 10px;">
                    <label>Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 1; margin-left: 10px;">
                    <label>Mot de passe <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <div class="form-row mt-3">
                <div class="form-group" style="flex: 1; margin-right: 10px;">
                    <label>Rôle</label>
                    <select name="role" class="form-control">
                        <option value="user">Utilisateur (User)</option>
                        <option value="admin">Administrateur (Admin)</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; margin-left: 10px;">
                    <label>Statut</label>
                    <select name="statut" class="form-control">
                        <option value="active">Actif</option>
                        <option value="pending">En attente</option>
                    </select>
                </div>
            </div>

            <div class="form-actions mt-4" style="text-align: right;">
                <button type="submit" class="btn btn-success"><i class="fa-solid fa-save"></i> Enregistrer l'utilisateur</button>
            </div>
        </form>
    </div>
</div>

<!-- Liste des utilisateurs -->
<div class="card">
    <div class="card-header"><h3><i class="fa-solid fa-users"></i> Tous les utilisateurs</h3></div>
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
