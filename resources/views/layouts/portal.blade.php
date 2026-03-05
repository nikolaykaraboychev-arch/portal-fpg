<!DOCTYPE html>
<html lang="bg" data-theme="light" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FPG Portal · @yield('title', 'Начало')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-[var(--bg-app)] text-[var(--text-primary)] antialiased transition-colors duration-300">
@php
    $navigation = [
        'Основни' => [
            ['label' => 'Табло', 'icon' => '📊', 'route' => 'home'],
            ['label' => 'Клиенти', 'icon' => '👥', 'route' => 'clients.index'],
            ['label' => 'Консултанти', 'icon' => '👤', 'route' => 'consultants.index'],
            ['label' => 'Полици', 'icon' => '🛡', 'route' => 'policies.index'],
            ['label' => 'Оферти', 'icon' => '📋', 'route' => 'offers.index'],
            ['label' => 'Комисионни', 'icon' => '💰', 'route' => 'commissions.index'],
            ['label' => 'Документи', 'icon' => '📁', 'route' => 'documents.index'],
        ],
        'Управление' => [
            ['label' => 'Потребители', 'icon' => '🔐', 'route' => 'users.index'],
            ['label' => 'Ревюта', 'icon' => '⭐', 'route' => 'reviews.index'],
            ['label' => 'Маркетинг', 'icon' => '📢', 'route' => 'marketing.index'],
            ['label' => 'Плащания', 'icon' => '💳', 'route' => 'pay-accounts.index'],
            ['label' => 'Дебитни бележки', 'icon' => '📄', 'route' => 'debit-notes.index'],
        ],
        'Ресурси' => [
            ['label' => 'Библиотека', 'icon' => '📚', 'route' => 'library.index'],
            ['label' => 'Презентации', 'icon' => '🎬', 'route' => 'presentations.index'],
            ['label' => 'Връзки', 'icon' => '🔗', 'route' => 'links.index'],
            ['label' => 'Съдържание', 'icon' => '📝', 'route' => 'content.index'],
            ['label' => 'FPG Директория', 'icon' => '📇', 'route' => 'fpg-directory.index'],
            ['label' => 'ZK Контакти', 'icon' => '📞', 'route' => 'zk-contacts.index'],
        ],
        'Система' => [
            ['label' => 'Одит', 'icon' => '🔍', 'route' => 'audit.index'],
            ['label' => 'Настройки', 'icon' => '⚙️', 'route' => 'settings.index'],
            ['label' => 'Профил', 'icon' => '🧑', 'route' => 'profile.show'],
            ['label' => 'Доклади', 'icon' => '📊', 'route' => 'reports.index'],
            ['label' => 'Известия', 'icon' => '🔔', 'route' => 'notifications.index'],
        ],
        'Инструменти' => [
            ['label' => 'Калкулатори', 'icon' => '🧮', 'route' => 'calculators.index'],
            ['label' => 'Поддръжка', 'icon' => '🛠️', 'route' => 'maintenance.index'],
            ['label' => 'Архив', 'icon' => '🗂️', 'route' => 'archive.index'],
            ['label' => 'Помощ', 'icon' => '❓', 'route' => 'help.index'],
        ],
    ];
@endphp

<div class="min-h-screen lg:flex">
    {{-- Sidebar --}}
    <aside 
        data-portal-sidebar
        data-open="false"
        class="fixed inset-y-0 left-0 z-40 w-80 -translate-x-full overflow-y-auto border-r border-[var(--border-default)] bg-[var(--surface-card)] shadow-sm transition-transform duration-300 lg:static lg:translate-x-0"
    >
        <div class="flex h-20 items-center justify-between border-b border-[var(--border-default)] px-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-[var(--text-muted)]">Админ система</p>
                <h1 class="mt-1 text-xl font-semibold text-[var(--text-primary)]">FPG Portal</h1>
            </div>
            <button 
                type="button"
                data-nav-toggle
                class="rounded-2xl p-2 hover:bg-[var(--surface-muted)] lg:hidden"
            >✕</button>
        </div>

        <div class="p-5">
            {{-- Workspace Card --}}
            <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-muted)] p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-[var(--text-muted)]">Работно пространство</p>
                <h2 class="mt-2 text-lg font-semibold text-[var(--text-primary)]">Премиум Insurance Portal</h2>
                <p class="mt-2 text-sm text-[var(--text-secondary)]">Управление на клиенти, полици и комисионни.</p>
            </div>

            {{-- Navigation Groups --}}
            <nav class="mt-6 space-y-2">
                @foreach($navigation as $groupName => $links)
                    @php 
                        $groupSlug = Str::slug($groupName);
                        $hasActiveLink = false;
                        foreach ($links as $link) {
                            if (\Illuminate\Support\Facades\Route::has($link['route'])) {
                                $isActive = $link['route'] === 'home' 
                                    ? request()->is('/') 
                                    : request()->routeIs($link['route']) || request()->is(str_replace('.index', '*', $link['route']));
                                if ($isActive) {
                                    $hasActiveLink = true;
                                    break;
                                }
                            }
                        }
                    @endphp
                    <div x-data="{ open: {{ $hasActiveLink ? 'true' : 'false' }} }" class="nav-group">
                        <button 
                            @click="open = !open" 
                            class="flex w-full items-center justify-between px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-[var(--text-muted)] hover:text-[var(--text-primary)] transition-colors"
                        >
                            <span>{{ $groupName }}</span>
                            <svg 
                                class="h-4 w-4 transition-transform duration-200" 
                                :class="open ? 'rotate-180' : ''" 
                                fill="none" 
                                viewBox="0 0 24 24" 
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div 
                            x-show="open" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            class="space-y-1 overflow-hidden"
                        >
                            @foreach($links as $link)
                                @php 
                                    $routeExists = \Illuminate\Support\Facades\Route::has($link['route']);
                                    $active = $link['route'] === 'home' 
                                        ? request()->is('/') 
                                        : request()->routeIs($link['route']) || request()->is(str_replace('.index', '*', $link['route']));
                                @endphp
                                @if($routeExists)
                                    <a
                                        href="{{ route($link['route']) }}"
                                        class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-left text-sm font-medium transition {{ $active ? 'bg-[var(--surface-muted)] text-[var(--text-primary)]' : 'text-[var(--text-secondary)] hover:bg-[var(--surface-muted)]' }}"
                                    >
                                        <span class="text-lg">{{ $link['icon'] }}</span>
                                        <span>{{ $link['label'] }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
        </div>
    </aside>

    {{-- Mobile Overlay --}}
    <div data-nav-overlay class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

    {{-- Main Content --}}
    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Header --}}
        <header class="sticky top-0 z-20 border-b border-[var(--border-default)] bg-[var(--surface-card)] px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button 
                    type="button"
                    data-nav-toggle
                    class="rounded-2xl border border-[var(--border-default)] bg-[var(--surface-card)] p-3 hover:bg-[var(--surface-muted)] lg:hidden"
                >
                    <svg class="h-5 w-5 text-[var(--text-primary)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M4 6h16M4 12h16M4 18h10" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-[var(--text-muted)]">Премиум портал</p>
                    <h2 class="truncate text-lg font-semibold sm:text-xl text-[var(--text-primary)]">@yield('page-title', 'FPG Insurance Platform')</h2>
                </div>
                <div class="hidden items-center gap-3 md:flex">
                    <div class="relative w-72">
                        <input 
                            type="text" 
                            placeholder="Търсене..." 
                            class="w-full rounded-2xl border border-[var(--border-default)] bg-[var(--surface-muted)] px-4 py-3 text-sm text-[var(--text-primary)] outline-none focus:border-[var(--accent)] placeholder:text-[var(--text-muted)]"
                        />
                    </div>
                    <button 
                        type="button"
                        data-theme-toggle 
                        class="rounded-2xl border border-[var(--border-default)] bg-[var(--surface-card)] px-4 py-3 text-sm font-medium hover:bg-[var(--surface-muted)] text-[var(--text-primary)]"
                    >
                        <span class="theme-icon-light">🌙</span>
                        <span class="theme-icon-dark hidden">☀️</span>
                    </button>
                </div>
            </div>
        </header>

        {{-- Main Content Area --}}
        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts
</body>
</html>
