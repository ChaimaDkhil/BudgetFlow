<?php
/**
 * Script d'installation - Créer l'admin et initialiser la BDD
 * Accès : http://localhost/pfa2/setup.php  (une seule fois)
 */
require_once __DIR__ . '/config/database.php';

$messages = [];
$errors   = [];

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Créer la base si elle n'existe pas
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");
    $messages[] = "✅ Base de données <strong>" . DB_NAME . "</strong> prête.";

    // Exécuter schema.sql
    $schema = file_get_contents(__DIR__ . '/sql/schema.sql');
    // Ignorer les USE statements
    $schema = preg_replace('/USE\s+\w+\s*;/i', '', $schema);
    foreach (array_filter(array_map('trim', explode(';', $schema))) as $stmt) {
        if ($stmt) $pdo->exec($stmt);
    }
    $messages[] = "✅ Tables créées avec succès.";

    // Exécuter seed.sql
    $seed = file_get_contents(__DIR__ . '/sql/seed.sql');
    $seed = preg_replace('/USE\s+\w+\s*;/i', '', $seed);
    // Éviter les doublons
    $check = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($check == 0) {
        foreach (array_filter(array_map('trim', explode(';', $seed))) as $stmt) {
            if ($stmt) $pdo->exec($stmt);
        }
        $messages[] = "✅ Catégories par défaut insérées.";
    } else {
        $messages[] = "ℹ️ Catégories déjà présentes, ignorées.";
    }

    // Créer le compte admin
    $adminEmail = 'admin@budget.local';
    $existing = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $existing->execute([$adminEmail]);
    if (!$existing->fetch()) {
        $hash = password_hash('Admin123!', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, password_hash, role, statut) VALUES (?,?,?,?,?,?)");
        $stmt->execute(['Admin', 'Système', $adminEmail, $hash, 'admin', 'active']);
        $messages[] = "✅ Compte admin créé : <strong>admin@budget.local</strong> / <strong>Admin123!</strong>";
    } else {
        $messages[] = "ℹ️ Compte admin déjà existant.";
    }

} catch (PDOException $e) {
    $errors[] = "❌ Erreur : " . htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Installation - BudgetFlow</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0d0d1a; color: #e2e8f0; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
        .box { background: #1e1e38; border-radius: 16px; padding: 40px; max-width: 560px; width:100%; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        h1 { color: #6366f1; margin-top:0; }
        .msg { padding: 12px 16px; border-radius: 8px; margin: 8px 0; background: rgba(16,185,129,0.1); border-left: 3px solid #10b981; }
        .err { background: rgba(239,68,68,0.1); border-color: #ef4444; }
        .btn { display:inline-block; margin-top:20px; padding:12px 28px; background:#6366f1; color:#fff; border-radius:8px; text-decoration:none; font-weight:600; }
        .btn:hover { background:#4f46e5; }
    </style>
</head>
<body>
<div class="box">
    <h1>🚀 Installation BudgetFlow</h1>
    <?php foreach ($messages as $m): ?>
        <div class="msg"><?= $m ?></div>
    <?php endforeach; ?>
    <?php foreach ($errors as $e): ?>
        <div class="msg err"><?= $e ?></div>
    <?php endforeach; ?>
    <?php if (empty($errors)): ?>
        <p style="color:#94a3b8; margin-top:20px;">Installation terminée. Vous pouvez maintenant accéder à l'application.</p>
        <a href="<?= BASE_URL ?>/login" class="btn">Aller à la connexion →</a>
    <?php endif; ?>
</div>
</body>
</html>
