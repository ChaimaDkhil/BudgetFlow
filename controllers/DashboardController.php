<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $uid   = Auth::id();
        $month = date('Y-m');

        $revenus  = Transaction::sumByType($uid, 'income',  $month);
        $depenses = Transaction::sumByType($uid, 'expense', $month);
        $solde    = $revenus - $depenses;

        $recent       = Transaction::forUser($uid, 8);
        $byCategory   = Transaction::byCategory($uid, $month);
        $evolution    = Transaction::monthlyEvolution($uid, 6);
        $budgets      = Budget::forUser($uid);

        // Calcul alertes budgets
        $alerts = [];
        foreach ($budgets as $b) {
            $spent  = Budget::getSpent($b['id']);
            $plafond = (float)$b['plafond_global'];
            if ($plafond > 0) {
                $pct = ($spent / $plafond) * 100;
                if ($pct >= 100) {
                    $alerts[] = ['type' => 'danger',  'budget' => $b['nom'], 'pct' => round($pct)];
                } elseif ($pct >= 80) {
                    $alerts[] = ['type' => 'warning', 'budget' => $b['nom'], 'pct' => round($pct)];
                }
            }
        }

        $this->render('dashboard/index', [
            'title'     => 'Tableau de bord',
            'revenus'   => $revenus,
            'depenses'  => $depenses,
            'solde'     => $solde,
            'recent'    => $recent,
            'byCategory'=> $byCategory,
            'evolution' => $evolution,
            'budgets'   => $budgets,
            'alerts'    => $alerts,
            'month'     => $month,
        ]);
    }

    public function apiChartData(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();

        $byCategory = Transaction::byCategory($uid, date('Y-m'));
        $evolution  = Transaction::monthlyEvolution($uid, 6);

        $this->json([
            'categories' => [
                'labels' => array_column($byCategory, 'nom'),
                'data'   => array_column($byCategory, 'total'),
                'colors' => array_column($byCategory, 'couleur'),
            ],
            'evolution'  => [
                'labels'   => array_column($evolution, 'mois'),
                'revenus'  => array_column($evolution, 'revenus'),
                'depenses' => array_column($evolution, 'depenses'),
            ],
        ]);
    }
}
