<?php
class AdminController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $stats = [
            'active'  => User::countByStatus('active'),
            'pending' => User::countByStatus('pending'),
            'deleted' => User::countByStatus('deleted'),
            'budgets' => Budget::count(),
            'trans'   => Transaction::globalStats(),
        ];
        $this->render('admin/index', [
            'title'   => 'Administration',
            'users'   => User::all(),
            'budgets' => Budget::all(),
            'stats'   => $stats,
        ]);
    }

    public function activate(): void
    {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $user = User::findById($id);
        User::changeStatus($id, 'active');

        // Notify the user their account is approved
        if ($user) {
            Notification::create(
                $id,
                'account_approved',
                '✅ Compte approuvé !',
                'Bienvenue sur BudgetFlow ! Votre compte a été approuvé par un administrateur. Vous pouvez maintenant vous connecter.',
                []
            );
        }

        $this->flash('success', 'Compte activé.');
        $this->redirect('/admin');
    }

    public function suspend(): void
    {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        if ($id !== Auth::id()) {
            $user = User::findById($id);
            User::changeStatus($id, 'deleted');

            // Notify the user their account has been suspended
            if ($user) {
                Notification::create(
                    $id,
                    'account_suspended',
                    '⚠️ Compte suspendu',
                    'Votre compte BudgetFlow a été suspendu par un administrateur. Contactez le support pour plus d\'informations.',
                    []
                );
            }

            $this->flash('success', 'Compte suspendu.');
        }
        $this->redirect('/admin');
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        if ($id !== Auth::id()) {
            // Soft delete
            User::changeStatus($id, 'deleted');
            $this->flash('success', 'Compte supprimé.');
        }
        $this->redirect('/admin');
    }

    public function changeRole(): void
    {
        Auth::requireAdmin();
        $id   = (int)($_POST['id']   ?? 0);
        $role = $_POST['role'] ?? 'user';
        if ($id !== Auth::id() && in_array($role, ['admin','user'])) {
            User::changeRole($id, $role);
            $this->flash('success', 'Rôle modifié.');
        }
        $this->redirect('/admin');
    }

    public function users(): void
    {
        Auth::requireAdmin();
        $this->render('admin/users', [
            'title' => 'Gestion des Utilisateurs',
            'users' => User::all()
        ]);
    }

    public function addUser(): void
    {
        Auth::requireAdmin();
        
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';
        $statut = $_POST['statut'] ?? 'active';

        if (!$nom || !$prenom || !$email || !$password) {
            $this->flash('danger', 'Tous les champs obligatoires doivent être remplis.');
            $this->redirect('/admin/users');
            return;
        }

        if (User::findByEmail($email)) {
            $this->flash('danger', 'Un compte avec cet email existe déjà.');
            $this->redirect('/admin/users');
            return;
        }

        $userId = User::create([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'password' => $password,
            'role' => in_array($role, ['admin', 'user']) ? $role : 'user',
            'statut' => in_array($statut, ['active', 'pending', 'deleted']) ? $statut : 'active'
        ]);

        // If created as active, notify the user
        if ($statut === 'active') {
            Notification::create(
                $userId,
                'account_approved',
                '✅ Compte créé et approuvé',
                'Bienvenue sur BudgetFlow ! Un administrateur a créé votre compte. Connectez-vous avec votre email et votre mot de passe.',
                []
            );
        }

        $this->flash('success', 'Utilisateur ajouté avec succès.');
        $this->redirect('/admin/users');
    }
}
