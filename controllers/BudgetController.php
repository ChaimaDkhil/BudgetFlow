<?php
class BudgetController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $budgets = Budget::forUser(Auth::id());
        foreach ($budgets as &$b) {
            $b['spent'] = Budget::getSpent($b['id']);
            $b['pct']   = $b['plafond_global'] > 0
                ? min(100, round(($b['spent'] / $b['plafond_global']) * 100))
                : 0;
            $b['members_count'] = count(BudgetMember::getMembers($b['id']));
        }
        $pendingInvites = Budget::getPendingInvites(Auth::id());
        $this->render('budgets/index', [
            'title' => 'Mes Budgets', 
            'budgets' => $budgets,
            'pendingInvites' => $pendingInvites
        ]);
    }

    public function createForm(): void
    {
        Auth::requireLogin();
        $this->render('budgets/create', [
            'title'      => 'Nouveau Budget',
            'categories' => Category::forUser(Auth::id()),
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $uid    = Auth::id();
        $errors = $this->validateBudget($_POST);

        if (empty($errors)) {
            $id = Budget::create([
                'nom'            => htmlspecialchars(trim($_POST['nom'])),
                'description'    => htmlspecialchars(trim($_POST['description'] ?? '')),
                'type'           => $_POST['type'],
                'periode'        => $_POST['periode'],
                'date_debut'     => $_POST['date_debut'],
                'date_fin'       => $_POST['date_fin'],
                'plafond_global' => (float)$_POST['plafond_global'],
                'created_by'     => $uid,
            ]);
            BudgetMember::add($id, $uid, 'owner');

            if (!empty($_POST['cat_plafond']) && is_array($_POST['cat_plafond'])) {
                foreach ($_POST['cat_plafond'] as $catId => $plafond) {
                    if ($plafond > 0) Budget::setCategoryLimit($id, (int)$catId, (float)$plafond);
                }
            }

            // Process invitations for shared budgets
            if ($_POST['type'] === 'shared' && !empty($_POST['invite_emails']) && is_array($_POST['invite_emails'])) {
                $inviter  = User::findById($uid);
                $budget   = Budget::findById($id);
                $bName    = $budget  ? $budget['nom']                        : 'un budget partagé';
                $invName  = $inviter ? ($inviter['prenom'].' '.$inviter['nom']) : 'Quelqu\'un';
                $invited_count = 0;

                foreach ($_POST['invite_emails'] as $rawEmail) {
                    $email = filter_var(trim($rawEmail), FILTER_SANITIZE_EMAIL);
                    if (empty($email)) continue;

                    $invited = User::findByEmail($email);
                    if (!$invited || $invited['id'] === $uid) continue;
                    if (BudgetMember::isMember($id, $invited['id'])) continue;

                    BudgetMember::addPending($id, $invited['id'], 'member');
                    Notification::create(
                        $invited['id'],
                        'budget_invite',
                        '📩 Invitation à un budget partagé',
                        $invName . ' vous invite à rejoindre le budget "' . $bName . '". Acceptez ou refusez cette invitation.',
                        ['budget_id' => $id, 'inviter_id' => $uid, 'inviter_name' => $invName, 'budget_name' => $bName]
                    );
                    $invited_count++;
                }

                if ($invited_count > 0) {
                    $this->flash('success', 'Budget créé et ' . $invited_count . ' invitation(s) envoyée(s).');
                } else {
                    $this->flash('success', 'Budget créé avec succès.');
                }
            } else {
                $this->flash('success', 'Budget créé avec succès.');
            }
            $this->redirect('/budgets');
        }

        $this->render('budgets/create', [
            'title'      => 'Nouveau Budget',
            'errors'     => $errors,
            'categories' => Category::forUser($uid),
            'old'        => $_POST,
        ]);
    }

    public function show(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        $id  = (int)($_GET['id'] ?? 0);
        $b   = Budget::findById($id);

        if (!$b || !BudgetMember::isMember($id, $uid)) {
            $this->flash('error', 'Budget introuvable ou accès refusé.');
            $this->redirect('/budgets');
        }

        $spent        = Budget::getSpent($id);
        $pct          = $b['plafond_global'] > 0 ? min(100, round(($spent / $b['plafond_global']) * 100)) : 0;
        $members      = BudgetMember::getMembers($id);
        $transactions = Transaction::forBudget($id);
        $byCategory   = Budget::getSpentByCategory($id);
        $isOwner      = BudgetMember::isOwner($id, $uid);

        $this->render('budgets/show', [
            'title'        => $b['nom'],
            'budget'       => $b,
            'spent'        => $spent,
            'pct'          => $pct,
            'members'      => $members,
            'transactions' => $transactions,
            'byCategory'   => $byCategory,
            'isOwner'      => $isOwner,
        ]);
    }

    public function editForm(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        $id  = (int)($_GET['id'] ?? 0);
        $b   = Budget::findById($id);
        if (!$b || !BudgetMember::isOwner($id, $uid)) { $this->redirect('/budgets'); }
        $this->render('budgets/edit', [
            'title'      => 'Modifier Budget',
            'budget'     => $b,
            'categories' => Category::forUser($uid),
            'members'    => BudgetMember::getMembers($id),
            'catLimits'  => Budget::getCategoryLimits($id),
        ]);
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $uid    = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $errors = $this->validateBudget($_POST);

        if (!BudgetMember::isOwner($id, $uid)) $this->redirect('/budgets');

        if (empty($errors)) {
            $oldBudget = Budget::findById($id);
            $oldType   = $oldBudget ? $oldBudget['type'] : 'individual';
            $newType   = $_POST['type'];

            Budget::update($id, [
                'nom'            => htmlspecialchars(trim($_POST['nom'])),
                'description'    => htmlspecialchars(trim($_POST['description'] ?? '')),
                'type'           => $newType,
                'periode'        => $_POST['periode'],
                'date_debut'     => $_POST['date_debut'],
                'date_fin'       => $_POST['date_fin'],
                'plafond_global' => (float)$_POST['plafond_global'],
            ]);

            // Category limits: clear and re-save
            Budget::deleteCategoryLimits($id);
            if (!empty($_POST['cat_plafond']) && is_array($_POST['cat_plafond'])) {
                foreach ($_POST['cat_plafond'] as $catId => $plafond) {
                    if ((float)$plafond > 0) Budget::setCategoryLimit($id, (int)$catId, (float)$plafond);
                }
            }

            // Shared → Individual: remove all non-owner members
            if ($oldType === 'shared' && $newType === 'individual') {
                BudgetMember::removeAllNonOwners($id);
            }

            // Individual/Shared → Shared: send invitations to new emails
            if ($newType === 'shared' && !empty($_POST['invite_emails']) && is_array($_POST['invite_emails'])) {
                $inviter    = User::findById($uid);
                $budget     = Budget::findById($id);
                $bName      = $budget  ? $budget['nom']                          : 'un budget partagé';
                $invName    = $inviter ? ($inviter['prenom'].' '.$inviter['nom']) : 'Quelqu\'un';
                $invited_count = 0;

                foreach ($_POST['invite_emails'] as $rawEmail) {
                    $email = filter_var(trim($rawEmail), FILTER_SANITIZE_EMAIL);
                    if (empty($email)) continue;
                    $invited = User::findByEmail($email);
                    if (!$invited || $invited['id'] === $uid) continue;
                    if (BudgetMember::isMember($id, $invited['id'])) continue;

                    BudgetMember::addPending($id, $invited['id'], 'member');
                    Notification::create(
                        $invited['id'],
                        'budget_invite',
                        '📩 Invitation à un budget partagé',
                        $invName . ' vous invite à rejoindre le budget "' . $bName . '". Acceptez ou refusez cette invitation.',
                        ['budget_id' => $id, 'inviter_id' => $uid, 'inviter_name' => $invName, 'budget_name' => $bName]
                    );
                    $invited_count++;
                }

                if ($invited_count > 0) {
                    $this->flash('success', 'Budget mis à jour et ' . $invited_count . ' invitation(s) envoyée(s).');
                } else {
                    $this->flash('success', 'Budget mis à jour.');
                }
            } else {
                $this->flash('success', 'Budget mis à jour.');
            }

            $this->redirect('/budgets/edit?id=' . $id);
        }

        $b = Budget::findById($id);
        $this->render('budgets/edit', [
            'title'      => 'Modifier Budget',
            'errors'     => $errors,
            'budget'     => $b,
            'categories' => Category::forUser($uid),
            'members'    => BudgetMember::getMembers($id),
            'catLimits'  => Budget::getCategoryLimits($id),
            'old'        => $_POST,
        ]);
    }

    public function removeMember(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        
        // On récupère les IDs depuis POST ou GET
        $budgetId = (int)($_POST['budget_id'] ?? $_GET['budget_id'] ?? 0);
        $memberId = (int)($_POST['member_id'] ?? $_GET['member_id'] ?? 0);

        if ($budgetId === 0 || $memberId === 0) {
            $this->flash('error', "Données manquantes : Budget #$budgetId, Membre #$memberId");
            $this->redirect('/budgets');
        }

        try {
            // Vérification des droits
            if (!BudgetMember::isOwner($budgetId, $uid)) {
                $this->flash('error', "Action refusée : vous n'êtes pas propriétaire du budget #$budgetId.");
                $this->redirect('/budgets');
            }

            if ($memberId === $uid) {
                $this->flash('error', "Vous ne pouvez pas vous retirer vous-même du budget.");
                $this->redirect('/budgets/edit?id=' . $budgetId);
            }

            // Suppression effective
            BudgetMember::remove($budgetId, $memberId);
            
            $this->flash('success', "Membre retiré du budget avec succès.");
        } catch (Exception $e) {
            $this->flash('error', "Erreur lors de la suppression : " . $e->getMessage());
        }

        $this->redirect('/budgets/edit?id=' . $budgetId);
    }

    public function delete(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        $id  = (int)($_POST['id'] ?? 0);
        if (BudgetMember::isOwner($id, $uid)) {
            Budget::delete($id);
            $this->flash('success', 'Budget supprimé.');
        }
        $this->redirect('/budgets');
    }

    public function invite(): void
    {
        Auth::requireLogin();
        $uid   = Auth::id();
        $id    = (int)($_POST['budget_id'] ?? 0);
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);

        if (!BudgetMember::isOwner($id, $uid)) { $this->redirect('/budgets'); }

        $invited = User::findByEmail($email);
        if (!$invited) {
            $this->flash('error', 'Aucun compte trouvé pour cet email.');
        } elseif (BudgetMember::isMember($id, $invited['id'])) {
            $this->flash('error', 'Cet utilisateur est déjà membre du budget.');
        } else {
            // Add member with pending status (requires acceptance)
            BudgetMember::addPending($id, $invited['id'], 'member');

            $budget  = Budget::findById($id);
            $inviter = User::findById($uid);
            $bName   = $budget  ? $budget['nom']                       : 'un budget partagé';
            $invName = $inviter ? ($inviter['prenom'] . ' ' . $inviter['nom']) : 'Quelqu\'un';

            // Notify the invited user so they can accept/refuse in their notifications
            Notification::create(
                $invited['id'],
                'budget_invite',
                '📩 Invitation à un budget partagé',
                $invName . ' vous invite à rejoindre le budget "' . $bName . '". Acceptez ou refusez cette invitation.',
                ['budget_id' => $id, 'inviter_id' => $uid, 'inviter_name' => $invName, 'budget_name' => $bName]
            );

            $this->flash('success', 'Invitation envoyée à ' . $invited['prenom'] . '.');
        }
        $this->redirect('/budgets/show?id=' . $id);
    }

    public function acceptInvite(): void
    {
        Auth::requireLogin();
        $uid      = Auth::id();
        $budgetId = (int)($_POST['budget_id'] ?? 0);

        BudgetMember::updateStatus($budgetId, $uid, 'accepted');

        $budget  = Budget::findById($budgetId);
        $user    = User::findById($uid);
        $bName   = $budget ? $budget['nom'] : 'un budget';
        $uName   = $user   ? ($user['prenom'] . ' ' . $user['nom']) : 'Un utilisateur';

        if ($budget) {
            // 1. Notify the accepted user themselves (confirmation they joined)
            Notification::create(
                $uid,
                'budget_joined',
                '🎉 Vous avez rejoint un budget partagé',
                'Vous faites maintenant partie du budget partagé "' . $bName . '".',
                ['budget_id' => $budgetId, 'budget_name' => $bName]
            );

            // 2. Notify the budget owner
            Notification::create(
                (int)$budget['created_by'],
                'invite_accepted',
                '✅ Invitation acceptée',
                $uName . ' a accepté votre invitation et rejoint le budget "' . $bName . '".',
                ['budget_id' => $budgetId, 'user_id' => $uid]
            );

            // 3. Notify other existing accepted members (excluding the new joiner and owner)
            Notification::notifyBudgetMembers(
                $budgetId,
                $uid,
                'new_member',
                '👤 Nouveau membre dans un budget',
                $uName . ' a rejoint le budget partagé "' . $bName . '".',
                ['budget_id' => $budgetId, 'user_id' => $uid, 'user_name' => $uName]
            );
        }

        $this->flash('success', 'Vous avez rejoint le budget "' . $bName . '".');
        $this->redirect('/budgets/show?id=' . $budgetId);
    }

    public function refuseInvite(): void
    {
        Auth::requireLogin();
        $uid      = Auth::id();
        $budgetId = (int)($_POST['budget_id'] ?? 0);

        $budget = Budget::findById($budgetId);
        $user   = User::findById($uid);
        $bName  = $budget ? $budget['nom'] : 'un budget';
        $uName  = $user   ? ($user['prenom'] . ' ' . $user['nom']) : 'Un utilisateur';

        BudgetMember::remove($budgetId, $uid);

        // Notify the budget owner
        if ($budget) {
            Notification::create(
                (int)$budget['created_by'],
                'invite_refused',
                '❌ Invitation refusée',
                $uName . ' a refusé votre invitation pour le budget "' . $bName . '".',
                ['budget_id' => $budgetId, 'user_id' => $uid]
            );
        }

        $this->flash('info', 'Invitation refusée.');
        $this->redirect('/notifications');
    }

    public function leave(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        $id  = (int)($_POST['budget_id'] ?? 0);
        BudgetMember::remove($id, $uid);
        $this->flash('success', 'Vous avez quitté le budget.');
        $this->redirect('/budgets');
    }

    public function apiStatus(): void
    {
        Auth::requireLogin();
        $uid     = Auth::id();
        $budgets = Budget::forUser($uid);
        $result  = [];
        foreach ($budgets as $b) {
            $spent   = Budget::getSpent($b['id']);
            $plafond = (float)$b['plafond_global'];
            $pct     = $plafond > 0 ? round(($spent / $plafond) * 100) : 0;
            $status  = $pct >= 100 ? 'danger' : ($pct >= 80 ? 'warning' : 'ok');
            $result[] = ['id' => $b['id'], 'nom' => $b['nom'], 'pct' => $pct, 'status' => $status,
                          'spent' => $spent, 'plafond' => $plafond];
        }
        $this->json($result);
    }

    private function validateBudget(array $post): array
    {
        $errors = [];
        if (empty($post['nom']))          $errors[] = 'Nom du budget requis.';
        if (empty($post['date_debut']))   $errors[] = 'Date de début requise.';
        if (empty($post['date_fin']))     $errors[] = 'Date de fin requise.';
        if (!empty($post['date_debut']) && !empty($post['date_fin']) &&
            $post['date_fin'] < $post['date_debut']) {
            $errors[] = 'La date de fin doit être après la date de début.';
        }
        if ((float)($post['plafond_global'] ?? 0) <= 0) $errors[] = 'Plafond global requis.';
        return $errors;
    }
}
