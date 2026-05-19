@extends('layouts.app', ['roleKey' => 'admin', 'roleLabel' => 'Admin', 'pageTitle' => 'Admin Dashboard', 'user' => $user])

@section('title', 'Admin Dashboard')

@section('content')
    <div class="grid gap-4 md:grid-cols-3">
        <x-stat-card label="Total Clients" :value="$metrics['total_clients'] ?? 0" hint="Add and manage employer companies." />
        <x-stat-card label="Total Employees" :value="$metrics['total_employees'] ?? 0" hint="View employees by client." />
        <x-stat-card label="Submitted Forms" :value="$metrics['submitted_forms'] ?? 0" hint="Track enrollment progress globally." />
    </div>
@endsection
