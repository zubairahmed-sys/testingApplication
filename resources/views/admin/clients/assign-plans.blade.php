@extends('layouts.app', ['roleKey' => $roleKey ?? 'admin', 'roleLabel' => $roleLabel ?? 'Admin', 'pageTitle' => $pageTitle ?? 'Assign Plans to Client', 'user' => $user ?? null])

@section('title', 'Assign Plans')

@section('content')
    <div class="max-w-4xl rounded-xl border border-slate-200 bg-white p-5">
        <div class="flex items-center gap-3">
            @if ($client->profile_image)
                <img
                    src="{{ asset($client->profile_image) }}"
                    alt="Client image"
                    class="h-14 w-14 rounded-full border border-slate-200 object-cover"
                >
            @else
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-200 text-sm font-semibold text-slate-600">
                    {{ strtoupper(substr((string) $client->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 class="text-lg font-semibold">Assign Plans to {{ $client->name }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $client->email }}</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-5 space-y-4" method="POST" action="{{ route('admin.clients.assign-plans.update', $client) }}">
            @csrf
            @method('PUT')

            @if ($plans->isEmpty())
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-700">
                    No plans found. Please create plans first.
                </div>
            @else
                <div class="grid gap-3 md:grid-cols-2">
                    @foreach ($plans as $plan)
                        <label class="flex items-start gap-3 rounded-lg border border-slate-200 p-3 hover:bg-slate-50">
                            <input
                                class="mt-1"
                                type="checkbox"
                                name="plan_ids[]"
                                value="{{ $plan->id }}"
                                @checked(in_array($plan->id, old('plan_ids', $assignedPlanIds)))
                            >
                            <span>
                                <span class="block font-medium">{{ $plan->name }}</span>
                                <span class="block text-sm text-slate-500">
                                    {{ $plan->provider ?? 'No provider' }} · {{ $plan->benefitCategory?->name ?? $plan->category }} · ${{ number_format((float) $plan->monthly_cost, 2) }}
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif

            <div class="flex items-center gap-2">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700" type="submit">
                    Save Assignments
                </button>
                <a class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50" href="{{ route('admin.clients.index') }}">
                    Back
                </a>
            </div>
        </form>
    </div>
@endsection
