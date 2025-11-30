<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SystemLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        Gate::authorize('manage-users');

        $filters = [
            'search' => $request->string('search')->toString(),
            'level' => $request->string('level')->toString(),
            'action' => $request->string('action')->toString(),
        ];

        $logs = SystemLog::with('user')
            ->level($filters['level'] ?: null)
            ->action($filters['action'] ?: null)
            ->search($filters['search'] ?: null)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $availableLevels = ['info', 'warning', 'error'];
        $availableActions = SystemLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.logs.index', [
            'logs' => $logs,
            'filters' => $filters,
            'availableLevels' => $availableLevels,
            'availableActions' => $availableActions,
        ]);
    }
}
