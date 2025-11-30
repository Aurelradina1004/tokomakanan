<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DashboardMetrics;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        Gate::authorize('manage-moderation');

        $metrics = DashboardMetrics::gather();

        return view('admin.dashboard', $metrics);
    }

    public function exportCsv(): Response
    {
        Gate::authorize('manage-moderation');

        $metrics = DashboardMetrics::gather();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="dashboard-metrics.csv"',
        ];

        $callback = function () use ($metrics) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Metric', 'Value']);
            fputcsv($handle, ['Total Users', $metrics['usersTotal']]);
            foreach ($metrics['usersByRole'] as $role => $count) {
                fputcsv($handle, ["Users ({$role})", $count]);
            }
            fputcsv($handle, ['New Users (7 days)', $metrics['newUsers']]);
            fputcsv($handle, ['Total Recipes', $metrics['recipesTotal']]);
            fputcsv($handle, ['Published Recipes', $metrics['recipesPublished']]);
            fputcsv($handle, ['Draft Recipes', $metrics['recipesDraft']]);
            fputcsv($handle, ['Total Recipe Views', $metrics['totalViews']]);
            fputcsv($handle, ['Average Rating', number_format($metrics['avgRating'] ?? 0, 2)]);

            fputcsv($handle, []);
            fputcsv($handle, ['Top Recipes']);
            fputcsv($handle, ['Title', 'Views', 'Average Rating']);
            foreach ($metrics['topRecipes'] as $recipe) {
                fputcsv($handle, [$recipe->title, $recipe->view_count, number_format($recipe->average_rating, 1)]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(): Response
    {
        Gate::authorize('manage-moderation');

        $metrics = DashboardMetrics::gather();

        $pdf = Pdf::loadView('admin.dashboard_pdf', $metrics)->setPaper('a4');

        return $pdf->download('dashboard-metrics.pdf');
    }
}
