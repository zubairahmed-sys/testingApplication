@extends('layouts.app', ['roleKey' => 'employee', 'roleLabel' => 'Employee', 'pageTitle' => 'Employee Dashboard', 'user' => $user])

@section('title', 'Employee Dashboard')

@section('content')
    @if (!empty($enrollmentWindow))
        <div class="mb-4">
            <x-enrollment-window-callout :window="$enrollmentWindow" />
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-3">
        <x-stat-card
            label="Profile Status"
            :value="$metrics['profile_status'] ?? 'In Progress (0%)'"
            :hint="$metrics['profile_hint'] ?? 'Complete and keep profile updated.'"
            iconBg="bg-emerald-500/10"
            iconColor="text-emerald-600"
        >
            <x-slot:icon><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg></x-slot:icon>
        </x-stat-card>
        <x-stat-card
            label="Enrollment Form"
            :value="$metrics['enrollment_status'] ?? 'Not Started'"
            :hint="$metrics['enrollment_hint'] ?? 'Submission is mandatory.'"
            iconBg="bg-amber-500/10"
            iconColor="text-amber-600"
        >
            <x-slot:icon>@include('partials.icons.document')</x-slot:icon>
        </x-stat-card>
        <x-stat-card
            label="Plan Elections"
            :value="$metrics['plan_elections'] ?? '0/0'"
            :hint="$metrics['plan_hint'] ?? 'Selected plans out of assigned active plans.'"
            iconBg="bg-primary/10"
            iconColor="text-primary"
        >
            <x-slot:icon>@include('partials.icons.briefcase')</x-slot:icon>
        </x-stat-card>
    </div>
@endsection
