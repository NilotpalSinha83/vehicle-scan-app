@extends('layouts.app')

@section('title', 'My Scans — Vehicle Scan')

@php
    $badgeClasses = [
        'processed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20',
        'pending' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20',
        'failed' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20',
    ];
@endphp

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">My Scans</h1>
            <p class="mt-1 text-sm text-slate-500">Every plate you've scanned, newest first.</p>
        </div>
        <a href="{{ route('vehicle-scans.create') }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" /></svg>
            Upload scan
        </a>
    </div>

    <form method="GET" action="{{ route('vehicle-scans.index') }}" class="mb-6">
        <div class="relative max-w-sm">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                 class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
            </svg>
            <input type="text" name="q" value="{{ $search }}" placeholder="Search by vehicle number…"
                   class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-9 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
            @if ($search !== '')
                <a href="{{ route('vehicle-scans.index') }}"
                   class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-slate-600"
                   aria-label="Clear search">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" /></svg>
                </a>
            @endif
        </div>
    </form>

    @if ($scans->isEmpty() && $search !== '')
        <div class="flex flex-col items-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-6 w-6">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                </svg>
            </span>
            <p class="text-sm font-medium text-slate-700">No matches for "{{ $search }}"</p>
            <p class="mt-1 max-w-xs text-sm text-slate-500">Try a different plate number, or clear the search to see all scans.</p>
            <a href="{{ route('vehicle-scans.index') }}"
               class="mt-5 inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                Clear search
            </a>
        </div>
    @elseif ($scans->isEmpty())
        <div class="flex flex-col items-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" class="h-6 w-6">
                    <path d="M3 13l1.5-4.5A2 2 0 0 1 6.4 7h11.2a2 2 0 0 1 1.9 1.5L21 13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="3" y="13" width="18" height="6" rx="1.5" stroke="currentColor" stroke-width="1.8"/>
                    <circle cx="7.5" cy="19" r="1.2" fill="currentColor"/>
                    <circle cx="16.5" cy="19" r="1.2" fill="currentColor"/>
                </svg>
            </span>
            <p class="text-sm font-medium text-slate-700">No scans yet</p>
            <p class="mt-1 max-w-xs text-sm text-slate-500">Upload a photo of a vehicle and we'll extract the plate number automatically.</p>
            <a href="{{ route('vehicle-scans.create') }}"
               class="mt-5 inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700">
                Upload your first scan
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($scans as $scan)
                <div class="group relative flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-slate-300 hover:shadow-md">
                    <a href="{{ route('vehicle-scans.show', $scan) }}" class="absolute inset-0 rounded-2xl"
                       aria-label="View {{ $scan->plate_number ?? 'scan' }}"></a>

                    <img src="{{ Storage::url($scan->image_path) }}" alt="Vehicle scan"
                         class="h-20 w-28 shrink-0 rounded-xl border border-slate-200 object-cover">

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="truncate text-lg font-semibold text-slate-900">
                                {{ $scan->plate_number ?? 'Unrecognized plate' }}
                            </span>
                            <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-medium {{ $badgeClasses[$scan->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst($scan->status) }}
                            </span>
                        </div>
                        <p class="mt-0.5 truncate text-sm text-slate-500">
                            {{ $scan->vehicle_type ?? 'Vehicle type unknown' }}
                        </p>

                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-400">
                            <span class="flex items-center gap-1 truncate">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 shrink-0"><path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.274 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" clip-rule="evenodd" /></svg>
                                {{ $scan->address ?? '—' }}
                            </span>
                            <span class="flex items-center gap-1 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 shrink-0"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-13a.75.75 0 00-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 000-1.5h-3.25V5z" clip-rule="evenodd" /></svg>
                                {{ $scan->captured_at?->format('Y-m-d H:i:s') ?? $scan->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>

                    <div class="relative z-10 flex shrink-0 items-center gap-2">
                        <a href="{{ route('vehicle-scans.show', $scan) }}?edit=1" title="Edit details" aria-label="Edit details"
                           class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-500 shadow-sm transition hover:border-slate-400 hover:bg-slate-50 hover:text-slate-900">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                        </a>
                        <form method="POST" action="{{ route('vehicle-scans.destroy', $scan) }}"
                              onsubmit="return confirm('Delete this scan and its photo? This can\'t be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Delete scan" aria-label="Delete scan"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-500 shadow-sm transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" /></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $scans->links() }}
        </div>
    @endif
@endsection
