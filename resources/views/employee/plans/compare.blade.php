@extends('layouts.app', ['roleKey' => 'employee', 'roleLabel' => 'Employee', 'pageTitle' => $pageTitle ?? 'Compare plans', 'user' => $user ?? null])

@section('title', 'Compare plans')

@section('content')
    <div class="w-full max-w-none space-y-8 print:max-w-none">
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Plan comparison</h2>
                @if ($client)
                    <p class="mt-1 text-sm text-slate-600">{{ $client->name }}</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('employee.enrollment.form') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Back to enrollment
                </a>
            </div>
        </div>

        @foreach ($sections as $section)
            @php
                $headers = $section['comparison']['plan_headers'] ?? [];
                $rows = $section['comparison']['rows'] ?? [];
                $benefitRows = array_values(array_filter($rows, fn ($r) => empty($r['is_premium'])));
                $premiumRows = array_values(array_filter($rows, fn ($r) => !empty($r['is_premium'])));
            @endphp
            <section class="rounded-xl border border-slate-200 bg-white p-3 sm:p-4 lg:p-5 print:border-slate-400 print:shadow-none">
                <h3 class="text-base font-semibold text-slate-900">{{ $section['category_name'] }}</h3>

                @if (count($headers) === 0)
                    <p class="mt-3 text-sm text-slate-500">No plans in this category.</p>
                @elseif (count($rows) === 0)
                    <p class="mt-4 text-sm text-slate-500">No benefit rows or premiums to display for these plans.</p>
                @else
                    @if (count($benefitRows) > 0)
                        <div class="compare-table-scroll -mx-1 mt-4 overflow-x-auto print:overflow-visible">
                            <p class="mb-2 text-xs font-medium text-slate-700">Network benefits</p>
                            <table class="w-full min-w-[640px] border-collapse border border-slate-200 text-left text-xs sm:min-w-[720px] sm:text-sm">
                                <thead>
                                    <tr class="bg-slate-100">
                                        <th
                                            scope="col"
                                            rowspan="2"
                                            class="sticky left-0 z-20 min-w-[9rem] border border-slate-200 bg-slate-100 px-2 py-2 align-bottom text-xs font-semibold text-slate-900 sm:min-w-[11rem] sm:px-3 sm:text-sm"
                                        >
                                            Benefit
                                        </th>
                                        @foreach ($headers as $h)
                                            <th
                                                scope="colgroup"
                                                colspan="2"
                                                class="border border-slate-200 px-1 py-2 text-center text-xs font-semibold leading-tight text-slate-900 sm:px-2 sm:text-sm"
                                            >
                                                <div>{{ $h['name'] }}</div>
                                                @if (!empty($h['provider']))
                                                    <div class="mt-0.5 text-[11px] font-normal text-slate-600">{{ $h['provider'] }}</div>
                                                @endif
                                                @if (!empty($h['effective_from']) || !empty($h['effective_to']))
                                                    <div class="mt-1 text-[10px] font-normal text-slate-500">
                                                        @if (!empty($h['effective_from']))
                                                            {{ \Illuminate\Support\Carbon::parse($h['effective_from'])->format('M j, Y') }}
                                                        @endif
                                                        @if (!empty($h['effective_to']))
                                                            – {{ \Illuminate\Support\Carbon::parse($h['effective_to'])->format('M j, Y') }}
                                                        @endif
                                                    </div>
                                                @endif
                                                @if (!empty($h['plan_document_path']))
                                                    <div class="mt-1.5 print:hidden">
                                                        <a
                                                            href="{{ asset($h['plan_document_path']) }}"
                                                            target="_blank"
                                                            class="inline-flex items-center gap-1 rounded border border-blue-300 bg-blue-50 px-2 py-0.5 text-[10px] font-medium text-blue-700 hover:bg-blue-100 hover:border-blue-400"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                            </svg>
                                                            Download PDF
                                                        </a>
                                                    </div>
                                                @endif
                                            </th>
                                        @endforeach
                                    </tr>
                                    <tr class="bg-slate-50">
                                        @foreach ($headers as $h)
                                            <th scope="col" class="border border-slate-200 px-1 py-1.5 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-600 sm:px-2 sm:text-xs">In-network</th>
                                            <th scope="col" class="border border-slate-200 px-1 py-1.5 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-600 sm:px-2 sm:text-xs">Out-of-network</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($benefitRows as $row)
                                        <tr class="bg-white">
                                            <th
                                                scope="row"
                                                class="sticky left-0 z-10 border border-slate-200 bg-white px-2 py-1.5 text-left text-[11px] font-medium text-slate-800 sm:px-3 sm:text-xs"
                                            >
                                                {{ $row['label'] }}
                                            </th>
                                            @foreach ($headers as $planIndex => $h)
                                                @if (isset($row['cells_in_out']) && is_array($row['cells_in_out']) && isset($row['cells_in_out'][$planIndex]))
                                                    @php $io = $row['cells_in_out'][$planIndex]; @endphp
                                                    <td class="border border-slate-200 px-1.5 py-1.5 align-top text-slate-900 sm:px-2">{{ $io['in'] ?? '—' }}</td>
                                                    <td class="border border-slate-200 px-1.5 py-1.5 align-top text-slate-900 sm:px-2">{{ $io['out'] ?? '—' }}</td>
                                                @else
                                                    <td class="border border-slate-200 px-1.5 py-1.5 align-top text-slate-900 sm:px-2" colspan="2">
                                                        {{ $row['cells'][$planIndex] ?? '—' }}
                                                    </td>
                                                @endif
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if (count($premiumRows) > 0)
                        <div class="compare-table-scroll -mx-1 overflow-x-auto print:overflow-visible {{ count($benefitRows) > 0 ? 'mt-6' : 'mt-4' }}">
                            <p class="mb-2 text-xs font-medium text-slate-700">Premiums <span class="font-normal text-slate-500">(monthly; per-pay shown when applicable)</span></p>
                            <table class="w-full min-w-[640px] border-collapse border border-slate-200 text-left text-xs sm:min-w-[720px] sm:text-sm">
                                <thead>
                                    <tr class="bg-amber-50">
                                        <th
                                            scope="col"
                                            rowspan="2"
                                            class="sticky left-0 z-20 min-w-[9rem] border border-slate-200 bg-amber-50 px-2 py-2 align-bottom text-xs font-semibold text-slate-900 sm:min-w-[11rem] sm:px-3 sm:text-sm"
                                        >
                                            Premium
                                        </th>
                                        @foreach ($headers as $h)
                                            <th
                                                scope="colgroup"
                                                colspan="2"
                                                class="border border-slate-200 px-1 py-2 text-center text-xs font-semibold leading-tight text-slate-900 sm:px-2 sm:text-sm"
                                            >
                                                <div>{{ $h['name'] }}</div>
                                                @if (!empty($h['provider']))
                                                    <div class="mt-0.5 text-[11px] font-normal text-slate-600">{{ $h['provider'] }}</div>
                                                @endif
                                                @if (!empty($h['effective_from']) || !empty($h['effective_to']))
                                                    <div class="mt-1 text-[10px] font-normal text-slate-500">
                                                        @if (!empty($h['effective_from']))
                                                            {{ \Illuminate\Support\Carbon::parse($h['effective_from'])->format('M j, Y') }}
                                                        @endif
                                                        @if (!empty($h['effective_to']))
                                                            – {{ \Illuminate\Support\Carbon::parse($h['effective_to'])->format('M j, Y') }}
                                                        @endif
                                                    </div>
                                                @endif
                                            </th>
                                        @endforeach
                                    </tr>
                                    <tr class="bg-amber-100/80">
                                        @foreach ($headers as $h)
                                            <th scope="col" class="border border-slate-200 px-1 py-1.5 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-700 sm:px-2 sm:text-xs">Current</th>
                                            <th scope="col" class="border border-slate-200 px-1 py-1.5 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-700 sm:px-2 sm:text-xs">Renewal</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($premiumRows as $row)
                                        <tr class="bg-amber-50/80">
                                            <th
                                                scope="row"
                                                class="sticky left-0 z-10 border border-slate-200 bg-amber-50 px-2 py-1.5 text-left text-[11px] font-medium text-slate-800 sm:px-3 sm:text-xs"
                                            >
                                                {{ $row['label'] }}
                                            </th>
                                            @foreach ($headers as $planIndex => $h)
                                                @if (isset($row['cells_in_out']) && is_array($row['cells_in_out']) && isset($row['cells_in_out'][$planIndex]))
                                                    @php $io = $row['cells_in_out'][$planIndex]; @endphp
                                                    <td class="border border-slate-200 px-1.5 py-1.5 align-top text-slate-900 sm:px-2">{{ $io['in'] ?? '—' }}</td>
                                                    <td class="border border-slate-200 px-1.5 py-1.5 align-top text-slate-900 sm:px-2">{{ $io['out'] ?? '—' }}</td>
                                                @else
                                                    <td class="border border-slate-200 bg-amber-50/50 px-1.5 py-1.5 align-top text-slate-900 sm:px-2" colspan="2">
                                                        {{ $row['cells'][$planIndex] ?? '—' }}
                                                    </td>
                                                @endif
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @endif
            </section>
        @endforeach

        <p class="text-xs text-slate-500 print:hidden">
            For complete plan documents, refer to your Summary of Benefits and Coverage (SBC) or carrier materials.
        </p>
    </div>

@endsection
