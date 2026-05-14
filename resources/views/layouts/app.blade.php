<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CLT Manager') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        <script defer src="https://unpkg.com/lucide@latest"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen font-sans antialiased">
        <div class="min-h-screen bg-[#eef0e9]">
            <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                @include('layouts.navigation')
            </div>

            @isset($header)
                <header class="border-b border-slate-200 bg-[#f7f8f4]">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        <ul class="list-disc space-y-1 ps-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>

        @if (session('toast'))
            @php
                $toast = session('toast');
                $toastIcon = ($toast['type'] ?? 'success') === 'success' ? 'check-circle-2' : 'info';
            @endphp
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 3600)"
                x-show="show"
                x-transition
                class="toast-wrap"
                role="status"
                aria-live="polite"
            >
                <div class="toast-card">
                    <div class="toast-icon">
                        <i data-lucide="{{ $toastIcon }}" class="icon h-5 w-5"></i>
                    </div>
                    <div class="flex-1">
                        <p class="toast-title">{{ $toast['title'] ?? 'Update' }}</p>
                        <p class="toast-message">{{ $toast['message'] ?? '' }}</p>
                    </div>
                    <button type="button" @click="show = false" class="toast-close" aria-label="Close notification">
                        <i data-lucide="x" class="icon"></i>
                    </button>
                </div>
            </div>
        @endif

        <div id="confirm-card-overlay" class="confirm-card-overlay hidden" aria-hidden="true">
            <div class="confirm-card">
                <div class="confirm-card-icon-wrap">
                    <i data-lucide="triangle-alert" class="icon h-5 w-5 text-rose-700"></i>
                </div>
                <div class="confirm-card-content">
                    <h3 id="confirm-card-title" class="confirm-card-title">Confirm Action</h3>
                    <p id="confirm-card-message" class="confirm-card-message">Are you sure you want to continue?</p>
                </div>
                <div class="confirm-card-actions">
                    <button type="button" id="confirm-card-cancel" class="btn-secondary">Cancel</button>
                    <button type="button" id="confirm-card-submit" class="btn-danger">Confirm</button>
                </div>
            </div>
        </div>
    </body>
</html>
