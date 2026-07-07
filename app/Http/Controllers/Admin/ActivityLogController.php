<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $query = ActivityLog::with('user')
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('activity', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                });
            });

        $logs = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $summaryQuery = ActivityLog::query();

        if (request('search')) {
            $search = request('search');
            $summaryQuery->where(function ($subQuery) use ($search) {
                $subQuery->where('activity', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $totalLogs = (clone $summaryQuery)->count();
        $todayLogs = (clone $summaryQuery)->whereDate('created_at', now()->toDateString())->count();
        $loginLogs = (clone $summaryQuery)->where('activity', 'like', '%login%')->count();
        $distinctUsers = (clone $summaryQuery)->distinct('user_id')->count('user_id');

        return view('admin.activity-logs.index', compact(
            'logs',
            'totalLogs',
            'todayLogs',
            'loginLogs',
            'distinctUsers'
        ));
    }
}
