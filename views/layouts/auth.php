<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'BudgetFlow') ?> — BudgetFlow</title>
    <meta name="description" content="Gestion collaborative de budget personnel">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-brand">
            <div class="auth-logo"><i class="fa-solid fa-wallet"></i></div>
            <h1 class="auth-brand-name">BudgetFlow</h1>
            <p class="auth-brand-tagline">Gérez votre argent avec élégance.</p>
        </div>

        <div class="auth-card">
            <?= $content ?>
        </div>

        <p class="auth-footer">
            &copy; <?= date('Y') ?> BudgetFlow — Votre compagnon financier
        </p>
    </div>
</body>
</html>
