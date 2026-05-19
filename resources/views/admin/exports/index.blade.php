@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Exports', 'user' => $user ?? null])

@section('title', 'Exports')

@section('content')
    <form class="mb-4 rounded-xl border border-slate-200 bg-white p-4" method="GET" action="{{ route('admin.exports.index') }}">
        <div class="grid gap-3 md:grid-cols-5">
            <div>
                <label class="mb-1 block text-sm font-medium" for="company_id">Company</label>
                <select id="company_id" name="company_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">All Companies</option>
                    <option value="unassigned" @selected(($filters['company_id'] ?? '') === 'unassigned')>Unassigned</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) ($filters['company_id'] ?? '') === (string) $client->id)>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="from_date">From Date</label>
                <input id="from_date" name="from_date" type="date"
                       value="{{ $filters['from_date'] ?? '' }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="to_date">To Date</label>
                <input id="to_date" name="to_date" type="date"
                       value="{{ $filters['to_date'] ?? '' }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="benefit_type">Benefit Type</label>
                <select id="benefit_type" name="benefit_type" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">All Types</option>
                    @foreach ($benefitTypes as $type)
                        <option value="{{ $type }}" @selected(($filters['benefit_type'] ?? '') === $type)>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="status">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->code }}" @selected(($filters['status'] ?? '') === $status->code)>
                            {{ $status->label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-2">
            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                Apply Filters
            </button>
            <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.exports.index') }}">
                Reset
            </a>

            <a class="rounded-lg border border-emerald-300 px-4 py-2 text-sm text-emerald-700 hover:bg-emerald-50"
               href="{{ route('admin.exports.download', array_merge(request()->query(), ['format' => 'csv'])) }}">
                Download CSV
            </a>
            <a class="rounded-lg border border-indigo-300 px-4 py-2 text-sm text-indigo-700 hover:bg-indigo-50"
               href="{{ route('admin.exports.download', array_merge(request()->query(), ['format' => 'xlsx'])) }}">
                Download XLSX
            </a>
        </div>
    </form>

    <x-table :headers="['Company', 'Employee', 'Benefit Type', 'Plan', 'Coverage', 'Monthly Cost', 'Per Pay', 'Status', 'Submitted At']">
        @forelse ($rows as $row)
            <tr>
                <td class="px-4 py-3">{{ $row->client_name ?? 'Unassigned' }}</td>
                <td class="px-4 py-3">
                    <div class="font-medium">{{ $row->employee_name }}</div>
                    <div class="text-xs text-slate-500">{{ $row->employee_email }}</div>
                </td>
                <td class="px-4 py-3">{{ $row->benefit_type ?? 'N/A' }}</td>
                <td class="px-4 py-3">{{ $row->plan_name ?? 'N/A' }}</td>
                <td class="px-4 py-3">{{ $row->coverage_tier ?? 'N/A' }}</td>
                <td class="px-4 py-3">${{ number_format((float) ($row->monthly_cost ?? 0), 2) }}</td>
                <td class="px-4 py-3">${{ number_format((float) ($row->pay_period_deduction ?? 0), 2) }}</td>
                <td class="px-4 py-3"><x-status-badge :status="$row->form_status ?? 'not_started'" /></td>
                <td class="px-4 py-3">{{ $row->submitted_at ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td class="px-4 py-3 text-slate-500" colspan="9">No data available for selected filters.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-4">
        {{ $rows->links() }}
    </div>
@endsection
