@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Audit Logs', 'user' => $user ?? null])

@section('title', 'Audit Logs')

@section('content')
    <form class="mb-4 rounded-xl border border-slate-200 bg-white p-4" method="GET" action="{{ route('admin.audit.index') }}">
        <div class="grid gap-3 md:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-medium" for="action">Action</label>
                <select id="action" name="action" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">All Actions</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ $action }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2">
            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">Apply</button>
            <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.audit.index') }}">Reset</a>
        </div>
    </form>

    <x-table :headers="['When', 'Actor', 'Action', 'Affected']">
        @forelse ($logs as $log)
            <tr>
                <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">
                    {{ $log->acted_at?->format('Y-m-d H:i:s') }}
                </td>
                <td class="px-4 py-3 text-sm text-slate-800">
                    {{ $log->actor?->email ?? 'System' }}
                </td>
                <td class="px-4 py-3">
                    <span class="inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                        {{ $log->action }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    @if ($log->entity_type || $log->entity_id)
                        <div class="flex flex-col gap-0.5">
                            {{-- Name / email from meta (most descriptive) --}}
                            @if (!empty($log->meta['name']))
                                <span class="text-sm font-medium text-slate-800">{{ $log->meta['name'] }}</span>
                            @endif
                            @if (!empty($log->meta['email']))
                                <span class="text-sm text-slate-600">{{ $log->meta['email'] }}</span>
                            @endif
                            {{-- Technical reference as subtle hint --}}
                            <span class="text-xs text-slate-400">
                                {{ $log->entity_type ?? '' }}{{ $log->entity_id ? '#' . $log->entity_id : '' }}
                            </span>
                        </div>
                    @else
                        <span class="text-slate-400">—</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td class="px-4 py-3 text-slate-500" colspan="4">No audit logs found.</td></tr>
        @endforelse
    </x-table>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
