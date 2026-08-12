@extends('layouts.app')

@section('title', 'Upload Scan — Vehicle Scan')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Upload a scan</h1>
                <p class="mt-1 text-sm text-slate-500">We'll extract the plate number automatically.</p>
            </div>
            <a href="{{ route('vehicle-scans.index') }}" class="text-sm font-medium text-slate-500 transition hover:text-slate-900">
                &larr; Back to list
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('vehicle-scans.store') }}" enctype="multipart/form-data">
                @csrf

                <label for="image"
                       class="relative flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center transition hover:border-indigo-400 hover:bg-indigo-50/40"
                       id="dropzone">
                    <div id="dropzone-empty" class="flex flex-col items-center">
                        <span class="mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M9.25 13.25a.75.75 0 001.5 0V4.636l2.955 3.129a.75.75 0 001.09-1.03l-4.25-4.5a.75.75 0 00-1.09 0l-4.25 4.5a.75.75 0 101.09 1.03L9.25 4.636v8.614z" clip-rule="evenodd" /><path d="M3.5 12.75a.75.75 0 00-1.5 0v2.5A2.75 2.75 0 004.75 18h10.5A2.75 2.75 0 0018 15.25v-2.5a.75.75 0 00-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5z" /></svg>
                        </span>
                        <p class="text-sm font-medium text-slate-700">
                            <span class="text-indigo-600">Click to upload</span> or drag and drop
                        </p>
                        <p class="mt-1 text-xs text-slate-400">JPG or PNG, up to 10MB</p>
                    </div>

                    <img id="dropzone-preview" class="hidden max-h-56 rounded-lg object-contain" alt="Selected image preview">
                    <p id="dropzone-filename" class="mt-3 hidden text-sm font-medium text-slate-700"></p>

                    <input id="image" type="file" name="image" accept="image/*" required class="sr-only">
                </label>

                <button type="submit"
                        class="mt-6 w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
                    Upload &amp; scan
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const input = document.getElementById('image');
            const empty = document.getElementById('dropzone-empty');
            const preview = document.getElementById('dropzone-preview');
            const filename = document.getElementById('dropzone-filename');

            input.addEventListener('change', function () {
                const file = input.files && input.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    empty.classList.add('hidden');
                    filename.textContent = file.name;
                    filename.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endsection
