<?php

namespace App\Http\Controllers;

use App\Models\AdminLog;
use Illuminate\Http\Request;

class AdminLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AdminLog::with('admin')->orderByDesc('created_at');

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('search')) {
            $s = '%'.$request->search.'%';
            $query->where(function($q) use ($s) {
                $q->where('description', 'like', $s)
                  ->orWhere('target_type', 'like', $s)
                  ->orWhere('module', 'like', $s)
                  ->orWhere('action', 'like', $s);
            });
        }

        $logs = $query->paginate(15)->withQueryString();

        return view('admin.log.index', compact('logs'));
    }

    public function export(Request $request)
    {
        $query = AdminLog::with('admin')->orderByDesc('created_at');

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('search')) {
            $s = '%'.$request->search.'%';
            $query->where(function($q) use ($s) {
                $q->where('description', 'like', $s)
                  ->orWhere('target_type', 'like', $s)
                  ->orWhere('module', 'like', $s)
                  ->orWhere('action', 'like', $s);
            });
        }

        $filename = 'admin_logs_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($query) {
            $handle = fopen('php://output', 'w');
            // Header kolom
            fputcsv($handle, ['Waktu', 'Admin', 'Action', 'Module', 'Target', 'Deskripsi', 'IP', 'User Agent']);

            $query->chunk(500, function($rows) use ($handle) {
                foreach ($rows as $log) {
                    $target = $log->target_type && $log->target_id ? (class_basename($log->target_type) . ' #' . $log->target_id) : '-';
                    fputcsv($handle, [
                        optional($log->created_at)->format('Y-m-d H:i:s'),
                        optional($log->admin)->name,
                        $log->action,
                        $log->module,
                        $target,
                        $log->description,
                        $log->ip,
                        $log->user_agent,
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
