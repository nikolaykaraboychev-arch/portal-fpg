<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--text-primary)]">Ревюта</h1>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Управление на потребителски ревюта и оценки</p>
        </div>
        <button wire:click="openModal()" class="btn btn-primary">
            <span>➕</span>
            <span>Ново ревю</span>
        </button>
    </div>

    {{-- Filters --}}
    <div class="command-bar" x-data="{ openFilters: false }">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field text-sm" placeholder="Търси по заглавие, съдържание..." wire:model.debounce.300ms="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-4 h-4">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                </label>
                <select wire:model.live="statusFilter" class="input-field text-sm lg:w-48">
                    <option value="">Всички статуси</option>
                    <option value="pending">Чакащи</option>
                    <option value="approved">Одобрени</option>
                    <option value="rejected">Отхвърлени</option>
                </select>
                <select wire:model.live="categoryFilter" class="input-field text-sm lg:w-48">
                    <option value="">Всички категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}">{{ ucfirst($category) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Reviews Table --}}
    <x-ui.card title="Ревюта" subtitle="Списък на всички ревюта">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Заглавие</th>
                        <th>Автор</th>
                        <th>Категория</th>
                        <th>Рейтинг</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    @if($review->is_featured)
                                        <span class="text-yellow-500" title="Featured">★</span>
                                    @endif
                                    <div>
                                        <p class="font-medium text-[var(--text-primary)]">{{ Str::limit($review->title, 40) }}</p>
                                        <p class="text-sm text-[var(--text-muted)]">{{ $review->excerpt }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--surface-muted)] text-sm font-medium text-[var(--text-secondary)]">
                                        {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="text-sm">{{ $review->user->name ?? 'Неизвестен' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="ui-chip">{{ ucfirst($review->category) }}</span>
                            </td>
                            <td>
                                @if($review->rating)
                                    <div class="flex items-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="h-4 w-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                @else
                                    <span class="text-[var(--text-muted)]">—</span>
                                @endif
                            </td>
                            <td>
                                @if($review->status === 'approved')
                                    <span class="ui-chip ui-chip--success">Одобрено</span>
                                @elseif($review->status === 'pending')
                                    <span class="ui-chip ui-chip--warning">Чакащо</span>
                                @else
                                    <span class="ui-chip ui-chip--danger">Отхвърлено</span>
                                @endif
                            </td>
                            <td class="text-sm text-[var(--text-muted)]">
                                {{ $review->created_at->format('d.m.Y') }}
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    @if($review->status === 'pending' && auth()->user()->hasAccess('reviews.moderate'))
                                        <button wire:click="approve({{ $review->id }})" class="btn btn-secondary btn-sm" title="Одобри">✓</button>
                                        <button wire:click="reject({{ $review->id }})" class="btn btn-danger btn-sm" title="Отхвърли">✕</button>
                                    @endif
                                    <button wire:click="delete({{ $review->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-[var(--text-muted)]">Няма намерени ревюта</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($reviews as $review)
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-2">
                            @if($review->is_featured)
                                <span class="text-yellow-500">★</span>
                            @endif
                            <div>
                                <p class="font-medium text-[var(--text-primary)]">{{ Str::limit($review->title, 30) }}</p>
                                <p class="text-sm text-[var(--text-muted)]">{{ $review->user->name ?? 'Неизвестен' }}</p>
                            </div>
                        </div>
                        @if($review->status === 'approved')
                            <span class="ui-chip ui-chip--success">Одобрено</span>
                        @elseif($review->status === 'pending')
                            <span class="ui-chip ui-chip--warning">Чакащо</span>
                        @else
                            <span class="ui-chip ui-chip--danger">Отхвърлено</span>
                        @endif
                    </div>
                    <div class="mt-2 flex items-center gap-2 text-sm">
                        <span class="ui-chip">{{ ucfirst($review->category) }}</span>
                        @if($review->rating)
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="h-3 w-3 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        @endif
                    </div>
                    <div class="mt-3 flex justify-end gap-2">
                        @if($review->status === 'pending' && auth()->user()->hasAccess('reviews.moderate'))
                            <button wire:click="approve({{ $review->id }})" class="btn btn-secondary btn-sm">Одобри</button>
                            <button wire:click="reject({{ $review->id }})" class="btn btn-danger btn-sm">Отхвърли</button>
                        @endif
                        <button wire:click="delete({{ $review->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-[var(--border-default)] px-4 py-6 text-center text-[var(--text-muted)]">Няма намерени ревюта</p>
            @endforelse
        </div>

        @if($reviews->hasPages())
            <div class="border-t border-[var(--border-default)] pt-4">
                {{ $reviews->links() }}
            </div>
        @endif
    </x-ui.card>

    {{-- Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-40 bg-black/40" wire:click="closeModal"></div>
        <div class="fixed inset-y-0 right-0 z-50 w-full max-w-xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $editingReview ? 'Редакция' : 'Ново ревю' }}</p>
                    <h3 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $editingReview ? 'Обнови ревюто' : 'Създай ревю' }}</h3>
                </div>
                <button type="button" class="btn btn-tertiary" wire:click="closeModal">✕</button>
            </div>

            <form wire:submit="save" class="mt-6 space-y-4">
                <div>
                    <label class="form-label">Заглавие</label>
                    <input type="text" wire:model="title" class="input-field" placeholder="Заглавие на ревюто">
                    @error('title')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Съдържание</label>
                    <textarea wire:model="content" class="input-field" rows="4" placeholder="Съдържание на ревюто..."></textarea>
                    @error('content')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Категория</label>
                        <select wire:model="category" class="input-field">
                            <option value="general">Общо</option>
                            <option value="product">Продукт</option>
                            <option value="service">Услуга</option>
                            <option value="support">Поддръжка</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Рейтинг</label>
                        <select wire:model="rating" class="input-field">
                            <option value="0">Без оценка</option>
                            <option value="1">1 ★</option>
                            <option value="2">2 ★★</option>
                            <option value="3">3 ★★★</option>
                            <option value="4">4 ★★★★</option>
                            <option value="5">5 ★★★★★</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="is_featured" class="rounded border-[var(--border-default)]">
                        <span class="text-sm text-[var(--text-secondary)]">Избрано ревю</span>
                    </label>
                </div>

                <div class="mt-8 flex justify-end gap-2">
                    <button type="button" class="btn btn-tertiary" wire:click="closeModal">Откажи</button>
                    <button type="submit" class="btn btn-primary">{{ $editingReview ? 'Запази' : 'Създай' }}</button>
                </div>
            </form>
        </div>
    @endif
</div>