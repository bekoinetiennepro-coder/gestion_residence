<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Residence;
use App\Models\ResidenceStatusHistory;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Statistiques globales
        $stats = [
            'total_residences' => Residence::count(),

            'pending_residences' => Residence::where('status', 'draft')->count(),

            'approved_residences' => Residence::where('status', 'approved')->count(),

            'rejected_residences' => Residence::where('status', 'rejected')->count(),

            'total_users' => User::count(),
        ];

        // 2. Évolution des inscriptions sur les 12 derniers mois
        $startDate = CarbonImmutable::now()
            ->startOfMonth()
            ->subMonths(11);

        $monthlyCounts = DB::table('residences')
            ->selectRaw("TO_CHAR(created_at, 'YYYY-MM') AS month_key")
            ->selectRaw('COUNT(*) AS total')
            ->where('created_at', '>=', $startDate)
            ->whereNull('deleted_at')
            ->groupByRaw("TO_CHAR(created_at, 'YYYY-MM')")
            ->orderBy('month_key')
            ->pluck('total', 'month_key');

        $chartLabels = [];
        $chartRegistrations = [];

        for ($i = 0; $i < 12; $i++) {
            $month = $startDate->addMonths($i);
            $monthKey = $month->format('Y-m');

            $chartLabels[] = $month->locale('fr')->translatedFormat('M Y');

            $chartRegistrations[] = (int) ($monthlyCounts[$monthKey] ?? 0);
        }

        // 3. Répartition des établissements par statut
        $chartStatuses = [
            'labels' => [
                'Approuvés',
                'En attente',
                'Refusés',
            ],
            'values' => [
                $stats['approved_residences'],
                $stats['pending_residences'],
                $stats['rejected_residences'],
            ],
        ];

        // 4. Les 5 dernières résidences
        $recentResidences = Residence::with('owner')
            ->latest()
            ->take(5)
            ->get();

        // 5. Les 8 dernières décisions administratives
        $recentDecisions = ResidenceStatusHistory::with([
                'residence',
                'admin',
            ])
            ->orderByDesc('decided_at')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'chartLabels',
            'chartRegistrations',
            'chartStatuses',
            'recentResidences',
            'recentDecisions'
        ));
    }
}
