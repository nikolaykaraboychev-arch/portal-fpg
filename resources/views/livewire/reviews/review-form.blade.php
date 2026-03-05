<div class="max-w-3xl mx-auto">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $title }}</h1>
    </div>

    {{-- Form --}}
    <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-6">
        <form wire:submit.prevent="save" class="space-y-6">
            {{-- Title --}}
            <div>
                <label for="title" class="form-label">
                    Заглавие <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    wire:model="title"
                    id="title"
                    class="input-field w-full"
                    placeholder="Въведи заглавие на ревюто"
                >
                @error('title')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category" class="form-label">
                    Категория <span class="text-red-500">*</span>
                </label>
                <select wire:model="category" id="category" class="input-field w-full">
                    @foreach($categories as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Rating --}}
            <div>
                <label class="form-label mb-2 block">Рейтинг</label>
                <div class="flex items-center gap-1" x-data="{ rating: @entangle('rating') }">
                    @for($i = 1; $i <= 5; $i++)
                        <button
                            type="button"
                            @click="rating = {{ $i }}"
                            class="focus:outline-none transition-colors"
                        >
                            <svg
                                class="h-8 w-8"
                                :class="rating >= {{ $i }} ? 'text-yellow-400' : 'text-gray-300 hover:text-yellow-200'"
                                fill="currentColor"
                                viewBox="0 0 20 20"
                            >
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </button>
                    @endfor
                    <span class="ml-2 text-sm text-[var(--text-muted)]" x-show="rating" x-text="rating + ' от 5'"></span>
                </div>
                @error('rating')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Content --}}
            <div>
                <label for="content" class="form-label">
                    Съдържание <span class="text-red-500">*</span>
                </label>
                <textarea
                    wire:model="content"
                    id="content"
                    rows="8"
                    class="input-field w-full"
                    placeholder="Сподели мнението си..."
                ></textarea>
                <div class="mt-1 flex justify-between">
                    @error('content')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-[var(--text-muted)] ml-auto">{{ strlen($content) }}/5000</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-4 border-t border-[var(--border-default)] pt-4">
                <button type="button" wire:click="cancel" class="btn btn-secondary">
                    Отказ
                </button>
                <button type="submit" wire:loading.attr="disabled" class="btn btn-primary">
                    <span wire:loading.remove wire:target="save">
                        {{ $isEdit ? 'Запази промените' : 'Създай ревю' }}
                    </span>
                    <span wire:loading wire:target="save">Запазване...</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Guidelines --}}
    <div class="mt-6 rounded-2xl bg-blue-50 p-4">
        <h3 class="mb-2 text-sm font-medium text-blue-900">Насоки за ревюта</h3>
        <ul class="list-inside list-disc space-y-1 text-sm text-blue-700">
            <li>Бъди конкретен и обективен</li>
            <li>Сподели какво харесваш и какво не</li>
            <li>Избягвай нецензурен език</li>
            <li>Ревютата се проверяват преди публикуване</li>
        </ul>
    </div>
</div>