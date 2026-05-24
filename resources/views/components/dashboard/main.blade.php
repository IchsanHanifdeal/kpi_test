<!DOCTYPE html>
<html lang="en" data-theme="cupcake" id="html-root">

@include('components.head')

<body class="bg-base-200 min-h-dvh">

    <header class="navbar bg-base-100 border-b border-base-200 sticky top-0 z-30 h-14 px-4 md:px-6 shadow-sm">
        <div class="navbar-start gap-2">
            <a href="/" class="flex items-center gap-2.5 group">
                <div class="w-8 h-8 rounded-xl bg-primary flex items-center justify-center shadow shadow-primary/20 group-hover:shadow-md transition-shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary-content" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>
                    </svg>
                </div>
                <span class="font-bold text-base-content text-sm font-[Onest] hidden sm:block">KPI Marketing</span>
            </a>
        </div>

        <div class="navbar-center">
            <span class="text-sm font-semibold text-base-content/40 hidden md:block tracking-wide">{{ $title ?? 'Dashboard' }}</span>
        </div>

        <div class="navbar-end gap-2">
        </div>
    </header>

    <main class="max-w-screen-2xl mx-auto p-4 md:p-6">
        <div class="flex flex-col gap-5">
            {{ $slot }}
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100 py-4 px-6 text-center text-xs text-base-content/35 mt-4">
        Copyright © {{ date('Y') }} <span class="font-semibold text-base-content/50">KPI Marketing Dashboard</span>. All Rights Reserved.
    </footer>

    @stack('scripts')

</body>
</html>