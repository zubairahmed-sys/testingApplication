@props(['headers' => []])

<div class="min-w-0 overflow-x-auto rounded-card bg-white shadow-card">
    <table class="w-max min-w-full text-left text-sm">
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th class="px-6 py-4 font-semibold text-muted">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100/80 text-navy [&_td]:px-6 [&_td]:py-4">
            {{ $slot }}
        </tbody>
    </table>
</div>
