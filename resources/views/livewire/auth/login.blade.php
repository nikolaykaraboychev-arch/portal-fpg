<div class="min-h-screen bg-[var(--bg-app)] text-[var(--text-primary)]">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <div class="relative hidden w-full flex-1 flex-col justify-between overflow-hidden bg-gradient-to-br from-[var(--accent)] to-violet-600 px-10 py-12 text-white lg:flex">
            <div class="flex items-center gap-3 text-lg font-semibold">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-2xl">F</span>
                FPG Portal
            </div>
            <div>
                <p class="text-sm uppercase tracking-widest text-white/70">Портал за професионалисти</p>
                <h1 class="mt-4 text-4xl font-semibold leading-tight">Сигурен достъп до вашата работа и екипи</h1>
                <p class="mt-3 text-base text-white/80">
                    Централизирано табло за клиенти, документи, комисионни и маркетинг. Светкавично бързо, защитено, готово за всекидневна работа.
                </p>
            </div>
            <dl class="grid grid-cols-2 gap-6 pt-10 text-white">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/70">Активни клиенти</dt>
                    <dd class="text-4xl font-semibold">{{ \App\Models\Client::count() }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/70">Документи</dt>
                    <dd class="text-4xl font-semibold">{{ \App\Models\Document::count() }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex w-full flex-1 items-center justify-center px-6 py-12 sm:px-10 lg:px-16">
            <div class="w-full max-w-md">
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] shadow-layer p-8">
                    <div class="mb-8 space-y-2 text-center">
                        <p class="text-sm uppercase tracking-[0.2em] text-[var(--text-muted)]">Вход в портала</p>
                        <h2 class="text-3xl font-semibold text-[var(--text-primary)]">Добре дошли</h2>
                        <p class="text-sm text-[var(--text-muted)]">Въведете вашите данни за достъп до контролното табло.</p>
                    </div>
                    <form wire:submit.prevent="login" class="space-y-6">
                        @csrf
                        <div class="space-y-1">
                            <label for="email" class="form-label">Имейл или потребителско име</label>
                            <div class="relative">
                                <input
                                    wire:model="email"
                                    id="email"
                                    name="email"
                                    type="text"
                                    autocomplete="username"
                                    required
                                    class="input-field w-full"
                                    placeholder="username@fpg.bg"
                                >
                            </div>
                            @error('email')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label for="password" class="form-label">Парола</label>
                            <input
                                wire:model="password"
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                class="input-field w-full"
                                placeholder="********"
                            >
                            @error('password')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <label class="inline-flex items-center gap-2 text-[var(--text-muted)]">
                                <input type="checkbox" wire:model="remember" class="rounded border-[var(--border-default)]">
                                Запомни ме
                            </label>
                            <a href="#" class="font-medium text-[var(--text-primary)] hover:underline">Забравена парола?</a>
                        </div>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="btn btn-primary w-full"
                        >
                            <span wire:loading.remove wire:target="login">Вход</span>
                            <span wire:loading wire:target="login">Свързване...</span>
                        </button>
                    </form>
                </div>
                <p class="mt-6 text-center text-xs text-[var(--text-muted)]">© {{ now()->year }} FPG Insurance. Всички права запазени.</p>
            </div>
        </div>
    </div>
</div>