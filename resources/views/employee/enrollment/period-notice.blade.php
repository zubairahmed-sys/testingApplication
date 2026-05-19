@extends('layouts.app', ['roleKey' => 'employee', 'roleLabel' => 'Employee', 'pageTitle' => $pageTitle ?? 'Enrollment', 'user' => $user ?? null])

@section('title', $pageTitle ?? 'Enrollment')

@section('content')
    @php
        $labels = $enrollmentWindow->labelsForDisplay();
    @endphp

    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">{{ $pageTitle }}</h2>

        @if ($enrollmentWindow->phase === 'before')
            <p class="mt-2 text-sm text-slate-600">
                Open enrollment for your company has not started yet.
            </p>
            @if ($labels['opens_on'])
                <p class="mt-3 text-sm font-medium text-slate-800">
                    Enrollment opens on {{ $labels['opens_on'] }}
                    @if ($labels['closes_on'])
                        and closes on {{ $labels['closes_on'] }}.
                    @endif
                </p>
            @endif
        @else
            <p class="mt-2 text-sm text-slate-600">
                The open enrollment period for your company has ended.
            </p>
            @if ($labels['closes_on'])
                <p class="mt-3 text-sm font-medium text-slate-800">
                    Enrollment closed on {{ $labels['closes_on'] }}.
                </p>
            @endif
        @endif

        @if (!empty($labels['coverage_effective']))
            <p class="mt-4 text-sm text-slate-600">
                Coverage effective date: <span class="font-medium text-slate-800">{{ $labels['coverage_effective'] }}</span>
            </p>
        @endif

        @if ($client?->name)
            <p class="mt-4 text-xs text-slate-500">Employer: {{ $client->name }}</p>
        @endif

        <div class="mt-6">
            <a href="{{ route('employee.dashboard') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Back to dashboard
            </a>
        </div>
    </div>
@endsection
