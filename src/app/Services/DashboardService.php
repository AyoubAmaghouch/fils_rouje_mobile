<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\Quote;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class DashboardService
{
    /**
     * @return array{active_projects: int, upcoming_tasks: int, pending_quotes: int, overdue_invoices: int}
     */
    public function summaryFor(User $user): array
    {
        $today = Carbon::today();

        return [
            'active_projects' => Project::query()
                ->where('user_id', $user->getKey())
                ->whereIn('status', ['planned', 'in_progress'])
                ->count(),
            'upcoming_tasks' => Task::query()
                ->where('user_id', $user->getKey())
                ->whereNotIn('status', ['done', 'cancelled'])
                ->whereBetween('due_at', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()])
                ->count(),
            'pending_quotes' => Quote::query()
                ->where('user_id', $user->getKey())
                ->whereIn('status', ['sent', 'under_review'])
                ->count(),
            'overdue_invoices' => Invoice::query()
                ->where('user_id', $user->getKey())
                ->whereNotIn('status', ['paid', 'void'])
                ->whereDate('due_at', '<', $today->toDateString())
                ->count(),
        ];
    }
}
