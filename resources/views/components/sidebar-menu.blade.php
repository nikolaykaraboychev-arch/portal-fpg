<div class="h-full w-64 bg-slate-900 text-white flex flex-col shadow-xl">
    <!-- Logo Header -->
    <div class="h-16 flex items-center px-6 border-b border-slate-700">
        <svg class="h-8 w-8 text-blue-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
        </svg>
        <span class="text-xl font-bold tracking-wide">FPG Portal</span>
    </div>

    <!-- User Info -->
    <div class="px-4 py-4 border-b border-slate-700">
        <div class="flex items-center">
            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-sm font-bold">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium">{{ auth()->user()->name ?? 'Потребител' }}</p>
                <p class="text-xs text-slate-400">{{ auth()->user()->email ?? '' }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto py-4">
        <ul class="space-y-1">
            @foreach(\App\Services\MenuService::getMenuItems() as $item)
                @if(isset($item['type']) && $item['type'] === 'divider')
                    <li class="px-4 py-2 mt-4">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $item['label'] }}</span>
                    </li>
                @elseif(isset($item['children']))
                    <li x-data="{ open: false }" class="px-2">
                        <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition-colors hover:bg-slate-800 text-slate-300">
                            <span>{{ $item['label'] }}</span>
                            <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <ul x-show="open" x-collapse class="mt-1 ml-4 space-y-1">
                            @foreach($item['children'] as $subItem)
                                @if(isset($subItem['route']) && \Illuminate\Support\Facades\Route::has($subItem['route']))
                                    <li>
                                        <a href="{{ route($subItem['route'], $subItem['params'] ?? []) }}" 
                                           class="block px-3 py-2 rounded-lg text-sm text-slate-400 hover:bg-slate-800 hover:text-white transition-colors">
                                            {{ $subItem['label'] }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>
                @elseif(isset($item['route']) && \Illuminate\Support\Facades\Route::has($item['route']))
                    <li class="px-2">
                        <a href="{{ route($item['route'], $item['params'] ?? []) }}" 
                           class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </nav>

    <!-- Logout Button -->
    <div class="p-4 border-t border-slate-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 border border-slate-600 rounded-lg text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                Изход
            </button>
        </form>
    </div>
</div>
