<?php

namespace App\Http\Controllers\Admin;

use App\Models\AuditLog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $action = (string) $request->input('action', '');

        $logs = AuditLog::query()
            ->with('actor:id,name,email')
            ->when($action !== '', fn ($query) => $query->where('action', $action))
            ->orderByDesc('acted_at')
            ->paginate(25);

        $logs->appends($request->query());

        $actions = AuditLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.audit.index', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Audit Logs',
            'user' => auth('admin')->user(),
            'logs' => $logs,
            'actions' => $actions,
            'filters' => ['action' => $action],
        ]);
    }
}
