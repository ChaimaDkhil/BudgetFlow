<?php
class TransactionController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $uid  = Auth::id();
        $type = $_GET['type'] ?? '';
        $cat  = (int)($_GET['cat']  ?? 0);
        $all  = Transaction::forUser($uid);

        if ($type) $all = array_filter($all, fn($t) => $t['type'] === $type);
        if ($cat)  $all = array_filter($all, fn($t) => $t['category_id'] == $cat);

        $this->render('transactions/index', [
            'title'        => 'Mes Transactions',
            'transactions' => array_values($all),
            'categories'   => Category::forUser($uid),
            'filter_type'  => $type,
            'filter_cat'   => $cat,
        ]);
    }

    public function export(): void
    {
        Auth::requireLogin();
        $uid  = Auth::id();
        $type = $_GET['type'] ?? '';
        $cat  = (int)($_GET['cat']  ?? 0);
        $all  = Transaction::forUser($uid);

        if ($type) $all = array_filter($all, fn($t) => $t['type'] === $type);
        if ($cat)  $all = array_filter($all, fn($t) => $t['category_id'] == $cat);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=transactions_' . date('Y-m-d') . '.csv');
        $output = fopen('php://output', 'w');
        fputs($output, "\xEF\xBB\xBF");
        fputcsv($output, ['Date', 'Type', 'Catégorie', 'Description', 'Montant (DT)'], ';');
        foreach ($all as $t) {
            fputcsv($output, [
                date('d/m/Y', strtotime($t['date_transaction'])),
                $t['type'] === 'income' ? 'Revenu' : 'Dépense',
                $t['cat_nom'],
                $t['description'],
                $t['montant']
            ], ';');
        }
        fclose($output);
        exit;
    }

    public function createForm(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        $this->render('transactions/create', [
            'title'      => 'Nouvelle Transaction',
            'categories' => Category::forUser($uid),
            'budgets'    => Budget::forUser($uid),
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $uid    = Auth::id();
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $budgetId = (int)($_POST['budget_id'] ?? 0);
            $montant  = (float)$_POST['montant'];
            $type     = $_POST['type'];
            $desc     = htmlspecialchars(trim($_POST['description'] ?? ''));

            Transaction::create([
                'user_id'          => $uid,
                'budget_id'        => $budgetId,
                'category_id'      => (int)$_POST['category_id'],
                'type'             => $type,
                'montant'          => $montant,
                'description'      => $desc,
                'date_transaction' => $_POST['date_transaction'],
            ]);

            // Self-notification for the transaction
            $typeLabel = $type === 'income' ? '💰 Revenu' : '💸 Dépense';
            $notifMsg  = $typeLabel . ' de ' . number_format($montant, 2) . ' DT' . ($desc ? ' — ' . $desc : '') . ' enregistrée.';
            Notification::create($uid, 'transaction', $typeLabel . ' enregistrée', $notifMsg, []);

            // If in a shared budget, notify all other members
            if ($budgetId > 0) {
                $user   = User::findById($uid);
                $budget = Budget::findById($budgetId);
                $author = $user ? ($user['prenom'] . ' ' . $user['nom']) : 'Un membre';
                $bName  = $budget ? $budget['nom'] : 'un budget partagé';

                $sharedMsg = $author . ' a ajouté une ' . ($type === 'income' ? 'recette' : 'dépense') .
                    ' de ' . number_format($montant, 2) . ' DT dans le budget "' . $bName . '"' .
                    ($desc ? ' (' . $desc . ')' : '') . '.';

                Notification::notifyBudgetMembers($budgetId, $uid, 'shared_transaction', '🔔 Nouvelle transaction partagée', $sharedMsg, ['budget_id' => $budgetId]);

                // Check budget category limits
                $categoryId = (int)$_POST['category_id'];
                if ($type === 'expense' && $categoryId > 0) {
                    $this->checkCategoryLimit($budgetId, $categoryId, $uid, $bName);
                }

                // Check global budget limit
                if ($budget && $budget['plafond_global'] > 0) {
                    $spent = Budget::getSpent($budgetId);
                    $plafond = (float)$budget['plafond_global'];
                    if ($spent > $plafond) {
                        $limitMsg = 'Le plafond global du budget "' . $bName . '" a été dépassé ! ' .
                            number_format($spent, 2) . ' DT dépensés sur ' . number_format($plafond, 2) . ' DT.';
                        Notification::create($uid, 'limit_exceeded', '🚨 Plafond dépassé !', $limitMsg, ['budget_id' => $budgetId]);
                        Notification::notifyBudgetMembers($budgetId, $uid, 'limit_exceeded', '🚨 Plafond dépassé !', $limitMsg, ['budget_id' => $budgetId]);
                    } elseif ($spent / $plafond >= 0.8) {
                        $warnMsg = 'Attention ! Le budget "' . $bName . '" est utilisé à ' .
                            round($spent / $plafond * 100) . '% (' . number_format($spent, 2) . ' / ' . number_format($plafond, 2) . ' DT).';
                        Notification::create($uid, 'limit_warning', '⚠️ Plafond presque atteint', $warnMsg, ['budget_id' => $budgetId]);
                    }
                }
            }

            $this->flash('success', 'Transaction ajoutée avec succès.');
            $this->redirect('/transactions');
        }

        $this->render('transactions/create', [
            'title'      => 'Nouvelle Transaction',
            'errors'     => $errors,
            'categories' => Category::forUser($uid),
            'budgets'    => Budget::forUser($uid),
            'old'        => $_POST,
        ]);
    }

    public function editForm(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        $id  = (int)($_GET['id'] ?? 0);
        $t   = Transaction::findById($id);

        if (!$t || $t['user_id'] != $uid) {
            $this->flash('error', 'Transaction introuvable.');
            $this->redirect('/transactions');
        }

        $this->render('transactions/edit', [
            'title'       => 'Modifier Transaction',
            'transaction' => $t,
            'categories'  => Category::forUser($uid),
            'budgets'     => Budget::forUser($uid),
        ]);
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $uid    = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            Transaction::update($id, [
                'user_id'          => $uid,
                'budget_id'        => (int)($_POST['budget_id'] ?? 0),
                'category_id'      => (int)$_POST['category_id'],
                'type'             => $_POST['type'],
                'montant'          => (float)$_POST['montant'],
                'description'      => htmlspecialchars(trim($_POST['description'] ?? '')),
                'date_transaction' => $_POST['date_transaction'],
            ]);
            $this->flash('success', 'Transaction mise à jour.');
            $this->redirect('/transactions');
        }

        $t = Transaction::findById($id);
        $this->render('transactions/edit', [
            'title'       => 'Modifier Transaction',
            'errors'      => $errors,
            'transaction' => $t,
            'categories'  => Category::forUser($uid),
            'budgets'     => Budget::forUser($uid),
        ]);
    }

    public function delete(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        $id  = (int)($_POST['id'] ?? 0);
        Transaction::delete($id, $uid);
        $this->flash('success', 'Transaction supprimée.');
        $this->redirect('/transactions');
    }

    private function checkCategoryLimit(int $budgetId, int $categoryId, int $uid, string $budgetName): void
    {
        $db = Database::getInstance();
        $s  = $db->prepare("SELECT plafond FROM budget_category_limits WHERE budget_id = ? AND category_id = ?");
        $s->execute([$budgetId, $categoryId]);
        $limit = $s->fetch();
        if (!$limit || $limit['plafond'] <= 0) return;

        $s2 = $db->prepare(
            "SELECT SUM(montant) FROM transactions
             WHERE budget_id = ? AND category_id = ? AND type = 'expense'"
        );
        $s2->execute([$budgetId, $categoryId]);
        $spent = (float)$s2->fetchColumn();

        if ($spent > $limit['plafond']) {
            $s3  = $db->prepare("SELECT nom FROM categories WHERE id = ?");
            $s3->execute([$categoryId]);
            $cat = $s3->fetch();
            $msg = 'Le plafond de la catégorie "' . ($cat['nom'] ?? '?') . '" est dépassé dans le budget "' . $budgetName . '" ! ' .
                number_format($spent, 2) . ' DT / ' . number_format($limit['plafond'], 2) . ' DT.';
            Notification::create($uid, 'category_limit_exceeded', '🚨 Limite catégorie dépassée', $msg, ['budget_id' => $budgetId]);
            Notification::notifyBudgetMembers($budgetId, $uid, 'category_limit_exceeded', '🚨 Limite catégorie dépassée', $msg, ['budget_id' => $budgetId]);
        }
    }

    private function validate(array $post): array
    {
        $errors = [];
        if (empty($post['category_id'])) $errors[] = 'Catégorie requise.';
        if (!in_array($post['type'] ?? '', ['income','expense'])) $errors[] = 'Type invalide.';
        if (!isset($post['montant']) || (float)$post['montant'] <= 0) $errors[] = 'Montant invalide.';
        if (empty($post['date_transaction'])) $errors[] = 'Date requise.';
        return $errors;
    }
}
