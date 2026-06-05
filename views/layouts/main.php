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
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
  <script>
  (function() {
    var t = localStorage.getItem('theme');
    if (t === 'light') {
      document.documentElement.setAttribute('data-theme', 'light');
    }
  })();
</script>
</head>
<body>

<?php
// Flash message
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= BASE_URL ?>/dashboard" class="logo" style="text-decoration: none; color: inherit;">
            <div class="logo-icon"><i class="fa-solid fa-wallet"></i></div>
            <span class="logo-text">BudgetFlow</span>
        </a>
        <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <span class="nav-label">Principal</span>
            <a href="<?= BASE_URL ?>/dashboard" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'],'dashboard') ? 'active':'' ?>">
                <i class="fa-solid fa-chart-pie"></i><span>Tableau de bord</span>
            </a>
            <a href="<?= BASE_URL ?>/transactions" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'],'transactions') ? 'active':'' ?>">
                <i class="fa-solid fa-arrow-right-arrow-left"></i><span>Transactions</span>
            </a>
            <a href="<?= BASE_URL ?>/budgets" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'],'budgets') ? 'active':'' ?>">
                <i class="fa-solid fa-piggy-bank"></i><span>Budgets</span>
            </a>
            <a href="<?= BASE_URL ?>/categories" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'],'categories') ? 'active':'' ?>">
                <i class="fa-solid fa-tags"></i><span>Catégories</span>
            </a>
        </div>

        <div class="nav-section">
            <span class="nav-label">Compte</span>
            <a href="<?= BASE_URL ?>/profile" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'],'profile') ? 'active':'' ?>">
                <i class="fa-solid fa-user-circle"></i><span>Mon Profil</span>
            </a>
            <?php if (Auth::role() === 'admin'): ?>
            <a href="<?= BASE_URL ?>/admin/users" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'],'admin/users') ? 'active':'' ?>">
                <i class="fa-solid fa-users"></i><span>Utilisateurs</span>
            </a>
            <a href="<?= BASE_URL ?>/admin" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'],'admin') && !str_contains($_SERVER['REQUEST_URI'],'admin/users') ? 'active':'' ?>">
                <i class="fa-solid fa-shield-halved"></i><span>Administration</span>
            </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/logout" class="nav-item nav-logout">
                <i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-user">
        <div class="user-avatar">
            <img src="<?= htmlspecialchars(User::getAvatarUrl(Auth::user())) ?>" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
        </div>
        <div class="user-info">
            <span class="user-name"><?= htmlspecialchars(Auth::user()['prenom'] . ' ' . Auth::user()['nom']) ?></span>
            <span class="user-role"><?= Auth::role() === 'admin' ? 'Administrateur' : 'Utilisateur' ?></span>
        </div>
    </div>
</aside>

<!-- Main Content -->
<main class="main-content" id="mainContent">
    <!-- Top Bar -->
    <header class="topbar">
        <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fa-solid fa-bars"></i></button>
        <div class="topbar-title"><?= htmlspecialchars($title ?? '') ?></div>
        <div class="topbar-right">
            
            <!-- Theme Toggle -->
            <button class="theme-toggle-btn" id="themeToggleBtn" title="Basculer le thème (clair / sombre)">
                <i class="fa-solid fa-moon dark-icon"></i>
                <i class="fa-solid fa-sun light-icon"></i>
            </button>
            
            <div class="budget-notifs-btn" id="notifBell">
                <i class="fa-solid fa-bell"></i>
                <span class="badge-count" id="notifCount" style="display:none">0</span>
            </div>
            
            <!-- Dropdown Notifications -->
            <div class="notif-dropdown" id="notifDropdown">
                <div class="notif-header">
                    <h4>Notifications</h4>
                    <button class="btn-link" id="markAllReadBtn">Tout marquer comme lu</button>
                </div>
                <div class="notif-list" id="notifList">
                    <!-- Les notifs seront chargées en JS -->
                    <div class="notif-empty">Chargement...</div>
                </div>
                <div class="notif-footer">
                    <a href="<?= BASE_URL ?>/notifications" class="btn-link">Voir toutes les notifications</a>
                </div>
            </div>
            <div class="topbar-date"><i class="fa-regular fa-calendar"></i> <?= date('d/m/Y') ?></div>
        </div>
    </header>

    <!-- Flash Message -->
    <?php if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] ?>" id="flashMsg">
        <i class="fa-solid <?= $flash['type']==='success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
        <?= htmlspecialchars($flash['message']) ?>
        <button onclick="this.parentElement.remove()" class="flash-close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <?php endif; ?>

    <!-- Page Content -->
    <div class="page-content">
        <?= $content ?>
    </div>
</main>

<!-- Overlay mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
    const BASE_URL = '<?= BASE_URL ?>';

    // Global sidebar toggle
    function toggleSidebar() {
        var sb   = document.getElementById('sidebar');
        var mc   = document.getElementById('mainContent');
        var btn  = document.getElementById('sidebarToggle');
        var topbarTitle = document.querySelector('.topbar-title');
        if (!sb || !btn) return;

        var isCollapsed = sb.classList.toggle('collapsed');
        if (mc) mc.classList.toggle('sidebar-collapsed', isCollapsed);
        localStorage.setItem('sidebarCollapsed', isCollapsed);

        if (isCollapsed) {
            // Move toggle button into topbar, before the title
            topbarTitle.parentNode.insertBefore(btn, topbarTitle);
        } else {
            // Move toggle button back into sidebar header, before the logo
            var sidebarHeader = document.querySelector('.sidebar-header');
            sidebarHeader.appendChild(btn);
        }
    }

    // Restore sidebar state on page load
    (function() {
        var sb   = document.getElementById('sidebar');
        var mc   = document.getElementById('mainContent');
        var btn  = document.getElementById('sidebarToggle');
        var topbarTitle = document.querySelector('.topbar-title');
        if (localStorage.getItem('sidebarCollapsed') === 'true' && sb && btn) {
            sb.classList.add('collapsed');
            if (mc) mc.classList.add('sidebar-collapsed');
            topbarTitle.parentNode.insertBefore(btn, topbarTitle);
        }
    })();
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="<?= BASE_URL ?>/public/js/main.js"></script>
<script src="<?= BASE_URL ?>/public/js/charts.js"></script>
</body>
</html>
