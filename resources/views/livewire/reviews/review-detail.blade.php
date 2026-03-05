<div class="max-w-4xl mx-auto space-y-6">
    {{-- Review Header --}}
    <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-6">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $review->title }}</h1>
                <div class="mt-2 flex items-center text-sm text-[var(--text-muted)]">
                    <span class="flex items-center">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--surface-muted)] text-xs font-medium text-[var(--text-secondary)]">
                            {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <span class="ml-2 text-[var(--text-primary)]">{{ $review->user->name }}</span>
                    </span>
                    <span class="mx-2">•</span>
                    <span>{{ $review->created_at->format('d.m.Y') }}</span>
                    <span class="mx-2">•</span>
                    @if($review->status === 'approved')
                        <span class="ui-chip ui-chip--success">Одобрено</span>
                    @elseif($review->status === 'pending')
                        <span class="ui-chip ui-chip--warning">Чакащо</span>
                    @else
                        <span class="ui-chip ui-chip--danger">Отхвърлено</span>
                    @endif
                </div>
            </div>
            @if($review->rating)
                <div class="flex items-center">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="h-6 w-6 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
            @endif
        </div>

        {{-- Content --}}
        <div class="mt-4 text-[var(--text-secondary)]">
            {!! nl2br(e($review->content)) !!}
        </div>

        {{-- Actions --}}
        <div class="mt-6 flex items-center gap-4 border-t border-[var(--border-default)] pt-4">
            <button wire:click="like" class="btn btn-secondary btn-sm">
                <span>👍</span>
                <span>{{ $review->likes_count }}</span>
            </button>
            <button wire:click="dislike" class="btn btn-secondary btn-sm">
                <span>👎</span>
                <span>{{ $review->dislikes_count }}</span>
            </button>
            <div class="flex items-center text-sm text-[var(--text-muted)]">
                <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span>{{ $review->views_count }} прегледа</span>
            </div>
        </div>
    </div>

    {{-- Comments Section --}}
    <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-6">
        <h2 class="mb-4 text-lg font-semibold text-[var(--text-primary)]">Коментари ({{ $review->comments_count }})</h2>

        {{-- Add Comment --}}
        <div class="mb-6">
            @if($replyTo)
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-sm text-[var(--accent)]">Отговаряш на коментар</span>
                    <button wire:click="cancelReply" class="text-sm text-[var(--text-muted)] hover:text-[var(--text-primary)]">Отказ</button>
                </div>
            @endif
            <textarea
                wire:model="commentContent"
                rows="3"
                class="input-field w-full"
                placeholder="Добави коментар..."
            ></textarea>
            <div class="mt-2 flex justify-end">
                <button wire:click="addComment" wire:loading.attr="disabled" class="btn btn-primary btn-sm">
                    Публикувай
                </button>
            </div>
        </div>

        {{-- Comments List --}}
        <div class="space-y-4">
            @forelse($review->comments as $comment)
                <div class="border-b border-[var(--border-default)] pb-4 last:border-0">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-[var(--surface-muted)] text-sm font-medium text-[var(--text-secondary)]">
                            {{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-[var(--text-primary)]">{{ $comment->user->name }}</span>
                                <span class="text-xs text-[var(--text-muted)]">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1 text-[var(--text-secondary)]">{{ $comment->content }}</p>
                            <div class="mt-2 flex items-center gap-4">
                                <button wire:click="startReply({{ $comment->id }})" class="text-sm text-[var(--accent)] hover:underline">Отговори</button>
                                @if(auth()->id() === $comment->user_id || auth()->user()->hasAccess('reviews.moderate'))
                                    <button wire:click="deleteComment({{ $comment->id }})" wire:confirm="Изтрий коментара?" class="text-sm text-red-500 hover:text-red-700">Изтрий</button>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Replies --}}
                    @if($comment->replies->count() > 0)
                        <div class="ml-12 mt-3 space-y-3">
                            @foreach($comment->replies as $reply)
                                <div class="flex items-start gap-3">
                                    <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-[var(--surface-muted)] text-xs font-medium text-[var(--text-secondary)]">
                                        {{ strtoupper(substr($reply->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium text-[var(--text-primary)]">{{ $reply->user->name }}</span>
                                            <span class="text-xs text-[var(--text-muted)]">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="mt-1 text-sm text-[var(--text-secondary)]">{{ $reply->content }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="py-8 text-center text-[var(--text-muted)]">
                    Няма коментари. Бъди първият коментирал!
                </div>
            @endforelse
        </div>
    </div>
</div>