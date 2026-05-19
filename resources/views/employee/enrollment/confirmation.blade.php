@extends('layouts.app', ['roleKey' => $roleKey ?? 'employee', 'roleLabel' => $roleLabel ?? 'Employee', 'pageTitle' => $pageTitle ?? 'Enrollment Submitted', 'user' => $user ?? null])

@section('title', 'Enrollment Submitted')

@section('content')
    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Thank you</h2>
        <p class="mt-1 text-sm text-slate-600">Your benefit enrollment has been submitted successfully.</p>

        <div class="mt-6 rounded-lg border border-slate-200 bg-slate-50 p-4">
            <h3 class="text-sm font-medium text-slate-800">Summary</h3>
            <ul class="mt-2 space-y-1 text-sm text-slate-700">
                <li><strong>Plans elected:</strong> {{ $electedCount }}</li>
                <li><strong>Dependents:</strong> {{ $dependentsCount }}</li>
                <li><strong>Beneficiaries:</strong> {{ $beneficiariesCount }}</li>
                <li class="flex items-center gap-2">
                    <strong>Form status:</strong>
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusBadgeClass }}">{{ $statusLabel }}</span>
                </li>
            </ul>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('employee.enrollment.form') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                View enrollment
            </a>
            <a href="{{ route('employee.dashboard') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Go to dashboard
            </a>
        </div>
    </div>
@endsection
