@extends('layouts.app')

@section('title', ($scan->plate_number ?? 'Scan') . ' — Vehicle Scan')

@php
    $badgeClasses = [
        'processed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20',
        'pending' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20',
        'failed' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20',
    ];

    $fields = [
        'Vehicle type' => $scan->vehicle_type,
        'Confidence' => $scan->confidence,
        'Address' => $scan->address,
        'Speed' => $scan->speed,
        'Captured at' => $scan->captured_at?->format('Y-m-d H:i:s'),
        'Uploaded' => $scan->created_at->format('Y-m-d H:i:s'),
    ];
@endphp

@section('content')
    <div class="mb-6">
        <a href="{{ route('vehicle-scans.index') }}" class="text-sm font-medium text-slate-500 transition hover:text-slate-900">
            &larr; Back to list
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
        <div class="lg:col-span-3">
            <button type="button" id="scan-image-trigger"
                    class="group relative block w-full cursor-zoom-in overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-sm">
                <img src="{{ Storage::url($scan->image_path) }}" alt="Vehicle scan"
                     class="max-h-[520px] w-full object-contain">
                <span class="absolute bottom-3 right-3 flex items-center gap-1.5 rounded-lg bg-slate-900/70 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 transition group-hover:opacity-100">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" /></svg>
                    Click to enlarge
                </span>
            </button>
        </div>

        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $badgeClasses[$scan->status] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ ucfirst($scan->status) }}
                    </span>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-400">Scan #{{ $scan->id }}</span>
                        <form method="POST" action="{{ route('vehicle-scans.destroy', $scan) }}"
                              onsubmit="return confirm('Delete this scan and its photo? This can\'t be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Delete scan" aria-label="Delete scan"
                                    class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 transition hover:bg-rose-50 hover:text-rose-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" /></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div id="scan-view">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-3xl font-bold tracking-tight text-slate-900">
                                {{ $scan->plate_number ?? '—' }}
                            </p>
                            <p class="mt-0.5 text-sm text-slate-500">Plate number</p>
                        </div>
                        <button type="button" id="scan-edit-trigger"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                            Edit
                        </button>
                    </div>

                    @if ($scan->status === 'failed')
                        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            We couldn't extract a plate number from this image.
                        </div>
                    @endif

                    <dl class="mt-6 divide-y divide-slate-100 border-t border-slate-100">
                        @foreach ($fields as $label => $value)
                            <div class="flex items-center justify-between gap-4 py-3 text-sm">
                                <dt class="text-slate-500">{{ $label }}</dt>
                                <dd class="font-medium text-slate-900">{{ $value ?? '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <form id="scan-edit-form" method="POST" action="{{ route('vehicle-scans.update', $scan) }}" class="hidden">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label for="plate_number" class="mb-1 block text-sm font-medium text-slate-700">Plate number</label>
                            <input id="plate_number" type="text" name="plate_number" value="{{ old('plate_number', $scan->plate_number) }}"
                                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>

                        <div>
                            <label for="vehicle_type" class="mb-1 block text-sm font-medium text-slate-700">Vehicle type</label>
                            <input id="vehicle_type" type="text" name="vehicle_type" value="{{ old('vehicle_type', $scan->vehicle_type) }}"
                                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>

                        <div>
                            <label for="confidence" class="mb-1 block text-sm font-medium text-slate-700">Confidence</label>
                            <select id="confidence" name="confidence"
                                    class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                                @foreach (['' => '—', 'high' => 'High', 'medium' => 'Medium', 'low' => 'Low'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('confidence', $scan->confidence) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="address" class="mb-1 block text-sm font-medium text-slate-700">Address</label>
                            <input id="address" type="text" name="address" value="{{ old('address', $scan->address) }}"
                                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>

                        <div>
                            <label for="speed" class="mb-1 block text-sm font-medium text-slate-700">Speed</label>
                            <input id="speed" type="text" name="speed" value="{{ old('speed', $scan->speed) }}"
                                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>

                        <div>
                            <label for="captured_at" class="mb-1 block text-sm font-medium text-slate-700">Captured at</label>
                            <input id="captured_at" type="datetime-local" name="captured_at"
                                   value="{{ old('captured_at', $scan->captured_at?->format('Y-m-d\TH:i')) }}"
                                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="submit"
                                class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
                            Save changes
                        </button>
                        <button type="button" id="scan-edit-cancel"
                                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="image-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/80 p-6" role="dialog" aria-modal="true">
        <button type="button" id="image-modal-close" aria-label="Close"
                class="absolute right-5 top-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" /></svg>
        </button>
        <img src="{{ Storage::url($scan->image_path) }}" alt="Vehicle scan (enlarged)"
             class="max-h-full max-w-full rounded-lg object-contain shadow-2xl">
    </div>

    <script>
        (function () {
            const trigger = document.getElementById('scan-image-trigger');
            const modal = document.getElementById('image-modal');
            const closeBtn = document.getElementById('image-modal-close');

            function openModal() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }

            trigger.addEventListener('click', openModal);
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeModal();
            });
        })();

        (function () {
            const view = document.getElementById('scan-view');
            const form = document.getElementById('scan-edit-form');
            const editBtn = document.getElementById('scan-edit-trigger');
            const cancelBtn = document.getElementById('scan-edit-cancel');

            function showForm() {
                view.classList.add('hidden');
                form.classList.remove('hidden');
            }

            function showView() {
                form.classList.add('hidden');
                view.classList.remove('hidden');
            }

            editBtn.addEventListener('click', showForm);
            cancelBtn.addEventListener('click', showView);

            @if ($errors->any() || request()->boolean('edit'))
                showForm();
            @endif
        })();
    </script>
@endsection
