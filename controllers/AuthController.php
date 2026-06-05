<?php
class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) $this->redirect('/dashboard');
        $this->render('auth/login', ['title' => 'Connexion'], 'auth');
    }

    public function login(): void
    {
        $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $error    = null;

        if (!$email || !$password) {
            $error = 'Veuillez remplir tous les champs.';
        } else {
            $user = User::findByEmail($email);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'Email ou mot de passe incorrect.';
            } elseif ($user['statut'] === 'pending') {
                $error = 'Votre compte est en attente de validation par l\'administrateur.';
            } elseif ($user['statut'] === 'deleted') {
                $error = 'Ce compte a été suspendu. Contactez l\'administrateur.';
            } else {
                Auth::login($user);
                $this->redirect('/dashboard');
            }
        }

        $this->render('auth/login', ['title' => 'Connexion', 'error' => $error], 'auth');
    }

    public function registerForm(): void
    {
        if (Auth::check()) $this->redirect('/dashboard');
        $this->render('auth/register', ['title' => 'Inscription'], 'auth');
    }

    public function register(): void
    {
        $nom      = trim($_POST['nom']      ?? '');
        $prenom   = trim($_POST['prenom']   ?? '');
        $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password = $_POST['password']      ?? '';
        $confirm  = $_POST['confirm']       ?? '';
        $errors   = [];

        if (!$nom)    $errors[] = 'Le nom est requis.';
        if (!$prenom) $errors[] = 'Le prénom est requis.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
        if (strlen($password) < 6) $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
        if ($password !== $confirm)  $errors[] = 'Les mots de passe ne correspondent pas.';

        if (empty($errors) && User::findByEmail($email)) {
            $errors[] = 'Cet email est déjà utilisé.';
        }

        if (empty($errors)) {
            $userId = User::create([
                'nom'      => htmlspecialchars($nom),
                'prenom'   => htmlspecialchars($prenom),
                'email'    => $email,
                'password' => $password,
                'statut'   => 'pending',
            ]);

            // Notify all admins about the new registration
            Notification::notifyAdmins(
                'new_user',
                '🧑 Nouvelle inscription en attente',
                htmlspecialchars($prenom . ' ' . $nom) . ' (' . $email . ') vient de s\'inscrire et attend votre validation.',
                ['user_id' => $userId]
            );

            $success = 'Compte créé ! Un administrateur doit valider votre inscription avant que vous puissiez vous connecter.';
            $this->render('auth/register', ['title' => 'Inscription', 'success' => $success], 'auth');
            return;
        }

        $this->render('auth/register', [
            'title'  => 'Inscription',
            'errors' => $errors,
            'old'    => compact('nom', 'prenom', 'email'),
        ], 'auth');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }
}
