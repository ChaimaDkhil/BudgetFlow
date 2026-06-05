<?php
class ProfileController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $user = User::findById(Auth::id());
        $this->render('profile/index', ['title' => 'Mon Profil', 'user' => $user]);
    }

    public function update(): void
    {
        Auth::requireLogin();
        $uid   = Auth::id();
        $nom   = htmlspecialchars(trim($_POST['nom']   ?? ''));
        $prenom= htmlspecialchars(trim($_POST['prenom']?? ''));
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);

        $errors = [];
        if (!$nom)   $errors[] = 'Nom requis.';
        if (!$prenom)$errors[] = 'Prénom requis.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';

        $existing = User::findByEmail($email);
        if ($existing && $existing['id'] != $uid) $errors[] = 'Email déjà utilisé.';

        if (empty($errors)) {
            User::update($uid, compact('nom','prenom','email'));
            $_SESSION['user_nom']    = $nom;
            $_SESSION['user_prenom'] = $prenom;
            $_SESSION['user_email']  = $email;
            $this->flash('success', 'Profil mis à jour.');
            $this->redirect('/profile');
        }

        $user = User::findById($uid);
        $this->render('profile/index', ['title' => 'Mon Profil', 'user' => $user, 'errors' => $errors]);
    }

    public function uploadAvatar(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();

        if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $this->flash('error', 'Aucun fichier reçu ou erreur d\'upload.');
            $this->redirect('/profile');
            return;
        }

        $file     = $_FILES['avatar'];
        $maxSize  = 2 * 1024 * 1024; // 2MB
        $allowed  = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        if ($file['size'] > $maxSize) {
            $this->flash('error', 'L\'image ne doit pas dépasser 2 Mo.');
            $this->redirect('/profile');
            return;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed)) {
            $this->flash('error', 'Format non autorisé. Utilisez JPG, PNG, WEBP ou GIF.');
            $this->redirect('/profile');
            return;
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . $uid . '_' . time() . '.' . strtolower($ext);
        $destDir  = ROOT_PATH . '/public/uploads/avatars/';
        $destPath = $destDir . $filename;

        if (!is_dir($destDir)) mkdir($destDir, 0755, true);

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            $this->flash('error', 'Impossible de sauvegarder le fichier.');
            $this->redirect('/profile');
            return;
        }

        // Delete old avatar file if exists
        $current = User::findById($uid);
        if ($current && $current['avatar']) {
            $oldPath = $destDir . basename($current['avatar']);
            if (file_exists($oldPath)) @unlink($oldPath);
        }

        User::updateAvatar($uid, '/public/uploads/avatars/' . $filename);
        $_SESSION['user_avatar'] = '/public/uploads/avatars/' . $filename;

        $this->flash('success', 'Photo de profil mise à jour !');
        $this->redirect('/profile');
    }

    public function changePassword(): void
    {
        Auth::requireLogin();
        $uid     = Auth::id();
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $user   = User::findById($uid);
        $errors = [];

        if (!password_verify($current, $user['password_hash'])) $errors[] = 'Mot de passe actuel incorrect.';
        if (strlen($new) < 6)  $errors[] = 'Nouveau mot de passe : 6 caractères minimum.';
        if ($new !== $confirm) $errors[] = 'Les mots de passe ne correspondent pas.';

        if (empty($errors)) {
            User::changePassword($uid, $new);
            $this->flash('success', 'Mot de passe modifié avec succès.');
            $this->redirect('/profile');
        }

        $this->render('profile/index', ['title' => 'Mon Profil', 'user' => $user, 'pwd_errors' => $errors]);
    }

    public function requestDelete(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        User::changeStatus($uid, 'deleted');
        Auth::logout();
        $this->redirect('/login');
    }
}
