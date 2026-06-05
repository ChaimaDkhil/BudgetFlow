/* ============================================================
   BudgetFlow - main.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  // ── Notifications System (AJAX) ────────────────────────────
  const notifBell = document.getElementById('notifBell');
  const notifDropdown = document.getElementById('notifDropdown');
  const notifCount = document.getElementById('notifCount');
  const notifList = document.getElementById('notifList');
  const markReadBtn = document.getElementById('markAllReadBtn');

  function fetchNotifications() {
    if (!notifBell || typeof BASE_URL === 'undefined') return;

    fetch(BASE_URL + '/api/notifications', { credentials: 'same-origin' })
      .then(r => {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
      })
      .then(data => {
        // Update badge
        if (data.unread_count > 0) {
          notifCount.textContent = data.unread_count > 99 ? '99+' : data.unread_count;
          notifCount.style.display = 'flex';
          notifBell.classList.add('has-unread');
        } else {
          notifCount.style.display = 'none';
          notifBell.classList.remove('has-unread');
        }

        // Fill dropdown
        if (!notifList) return;
        if (!data.notifications || data.notifications.length === 0) {
          notifList.innerHTML = '<div class="notif-empty"><i class="fa-solid fa-bell-slash"></i><p>Aucune notification</p></div>';
        } else {
          notifList.innerHTML = data.notifications.slice(0, 10).map(n => `
            <div class="notif-item ${n.is_read == '0' ? 'unread' : ''}" data-id="${n.id}">
              <div class="notif-icon"><i class="fa-solid ${getNotifIcon(n.type)}"></i></div>
              <div class="notif-content">
                <span class="notif-title">${escapeHTML(n.title)}</span>
                <span class="notif-msg">${escapeHTML(n.message)}</span>
                <span class="notif-time">${formatTime(n.created_at)}</span>
              </div>
            </div>
          `).join('');

          // Add click event to mark as read
          notifList.querySelectorAll('.notif-item').forEach(item => {
            item.addEventListener('click', () => {
              markAsRead(item.dataset.id);
              item.classList.remove('unread');
            });
          });
        }
      })
      .catch(err => console.warn('Notif fetch error:', err));
  }

  function getNotifIcon(type) {
    const icons = {
      budget_invite: 'fa-envelope-open-text',
      transaction: 'fa-receipt',
      shared_transaction: 'fa-receipt',
      limit_exceeded: 'fa-triangle-exclamation',
      limit_warning: 'fa-exclamation-circle',
      category_limit_exceeded: 'fa-triangle-exclamation',
      account_approved: 'fa-check-circle',
      account_suspended: 'fa-ban',
      new_user: 'fa-user-plus',
    };
    return icons[type] || 'fa-bell';
  }

  function escapeHTML(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }

  function formatTime(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return date.toLocaleDateString('fr-FR') + ' ' + date.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
  }

  function markAsRead(id) {
    const formData = new FormData();
    formData.append('id', id);
    fetch(BASE_URL + '/notifications/read', { method: 'POST', body: formData, credentials: 'same-origin' });
  }

  // Toggle dropdown
  if (notifBell) {
    notifBell.addEventListener('click', e => {
      e.stopPropagation();
      if (notifDropdown) {
        notifDropdown.classList.toggle('show');
        // Fetch fresh data when opening
        if (notifDropdown.classList.contains('show')) fetchNotifications();
      }
    });
  }

  // Mark all as read button
  if (markReadBtn) {
    markReadBtn.addEventListener('click', e => {
      e.preventDefault();
      e.stopPropagation();
      fetch(BASE_URL + '/notifications/read-all', { method: 'POST', credentials: 'same-origin' })
        .then(() => fetchNotifications());
    });
  }

  // Close dropdown when clicking outside
  document.addEventListener('click', () => {
    if (notifDropdown) notifDropdown.classList.remove('show');
  });

  // Initial fetch + polling every 30s
  fetchNotifications();
  setInterval(fetchNotifications, 30000);


  // ── Active nav highlight ──────────────────────────────────
  const currentPath = window.location.pathname;
  document.querySelectorAll('.nav-item').forEach(link => {
    const href = link.getAttribute('href');
    if (href && currentPath.includes(href.split('/').pop()) && href !== '/') {
      link.classList.add('active');
    }
  });

  // ── Animate KPI cards ─────────────────────────────────────
  document.querySelectorAll('.kpi-value, .stat-value').forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(12px)';
    el.style.transition = 'opacity .4s ease, transform .4s ease';
    setTimeout(() => {
      el.style.opacity = '1';
      el.style.transform = 'translateY(0)';
    }, 100 + i * 60);
  });

  // ── Progress bar animation ────────────────────────────────
  document.querySelectorAll('.progress-bar').forEach(bar => {
    const target = bar.style.width;
    bar.style.width = '0%';
    setTimeout(() => { bar.style.width = target; }, 300);
  });

  // ── Sidebar state restoration (desktop) ──────────────────
  const sidebar = document.getElementById('sidebar');
  const mainContent = document.getElementById('mainContent');

  if (sidebar) {
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
      sidebar.classList.add('collapsed');
      if (mainContent) mainContent.classList.add('sidebar-collapsed');
    }
  }

  // ── Mobile sidebar toggle ─────────────────────────────────
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  if (mobileMenuBtn && sidebar) {
    mobileMenuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      if (sidebarOverlay) sidebarOverlay.classList.toggle('show');
    });
    if (sidebarOverlay) {
      sidebarOverlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
      });
    }
  }

  // ── Auto-hide flash messages ──────────────────────────────
  const flash = document.getElementById('flashMsg');
  if (flash) {
    setTimeout(() => {
      flash.style.transition = 'opacity .5s';
      flash.style.opacity = '0';
      setTimeout(() => flash.remove(), 500);
    }, 4000);
  }

  // ── Theme Toggle ──────────────────────────────────────────
  const themeToggleBtn = document.getElementById('themeToggleBtn');

  function applyTheme(isLight) {
    // Un seul système : data-theme sur <html>
    document.documentElement.setAttribute('data-theme', isLight ? 'light' : 'dark');

    // Icônes du bouton
    if (themeToggleBtn) {
      const darkIcon = themeToggleBtn.querySelector('.dark-icon');
      const lightIcon = themeToggleBtn.querySelector('.light-icon');
      if (darkIcon) darkIcon.style.display = isLight ? 'none' : 'inline-block';
      if (lightIcon) lightIcon.style.display = isLight ? 'inline-block' : 'none';
    }
  }

  if (themeToggleBtn) {
    // Appliquer le thème sauvegardé au chargement
    applyTheme(localStorage.getItem('theme') === 'light');

    // Un seul listener au clic
    themeToggleBtn.addEventListener('click', function () {
      const isLight = document.documentElement.getAttribute('data-theme') !== 'light';
      localStorage.setItem('theme', isLight ? 'light' : 'dark');
      applyTheme(isLight);
    });
  }

}); // end DOMContentLoaded
