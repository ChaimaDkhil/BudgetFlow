/* ============================================================
   BudgetFlow - charts.js  (Chart.js 4)
   ============================================================ */

// Defaults dark theme
Chart.defaults.color = '#94a3b8';
Chart.defaults.borderColor = 'rgba(255,255,255,0.07)';
Chart.defaults.font.family = 'Inter, sans-serif';
Chart.defaults.plugins.legend.labels.boxWidth = 12;
Chart.defaults.plugins.legend.labels.padding = 16;

document.addEventListener('DOMContentLoaded', () => {

  if (typeof window.dashboardData === 'undefined') return;

  const { categories, evolution } = window.dashboardData;

  // ── Camembert : Dépenses par catégorie ───────────────────
  const ctxPie = document.getElementById('categoryChart');
  if (ctxPie && categories.labels.length > 0) {
    new Chart(ctxPie, {
      type: 'doughnut',
      data: {
        labels: categories.labels,
        datasets: [{
          data: categories.data,
          backgroundColor: categories.colors.map(c => c + 'cc'),
          borderColor: categories.colors,
          borderWidth: 2,
          hoverOffset: 8,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
          legend: { position: 'bottom' },
          tooltip: {
            callbacks: {
              label: ctx => {
                const val = ctx.parsed;
                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                const pct = ((val / total) * 100).toFixed(1);
                return ` ${val.toLocaleString('fr-FR')} DT (${pct}%)`;
              }
            }
          }
        }
      }
    });
  }

  // ── Courbe : Évolution 6 mois ─────────────────────────────
  const ctxLine = document.getElementById('evolutionChart');
  if (ctxLine && evolution.labels.length > 0) {
    // Format month labels (YYYY-MM → Mois)
    const monthNames = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
    const labels = evolution.labels.map(m => {
      const [y, mo] = m.split('-');
      return monthNames[parseInt(mo) - 1] + ' ' + y.slice(2);
    });

    new Chart(ctxLine, {
      type: 'line',
      data: {
        labels,
        datasets: [
          {
            label: 'Revenus',
            data: evolution.revenus,
            borderColor: '#10b981',
            backgroundColor: 'rgba(16,185,129,0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#10b981',
            pointRadius: 4,
            pointHoverRadius: 6,
          },
          {
            label: 'Dépenses',
            data: evolution.depenses,
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239,68,68,0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#ef4444',
            pointRadius: 4,
            pointHoverRadius: 6,
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: { position: 'top' },
          tooltip: {
            callbacks: {
              label: ctx => ` ${ctx.dataset.label} : ${ctx.parsed.y.toLocaleString('fr-FR')} DT`
            }
          }
        },
        scales: {
          x: { grid: { color: 'rgba(255,255,255,0.04)' } },
          y: {
            grid: { color: 'rgba(255,255,255,0.04)' },
            ticks: { callback: v => v.toLocaleString('fr-FR') + ' DT' }
          }
        }
      }
    });
  }

});
