<?php

namespace App\Livewire\Reviews;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Review;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class ReviewList extends BaseComponent
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $categoryFilter = '';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';

    // Modal properties
    public bool $showModal = false;
    public ?int $editingReview = null;
    public string $title = '';
    public string $content = '';
    public string $category = 'general';
    public int $rating = 0;
    public bool $is_featured = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
    ];

    protected function getPermission(): string
    {
        return 'reviews.view';
    }

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:255',
            'content' => 'required|string|min:10',
            'category' => 'required|string',
            'rating' => 'integer|min:0|max:5',
            'is_featured' => 'boolean',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function sortBy(string $field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openModal(?int $reviewId = null)
    {
        $this->resetValidation();
        $this->editingReview = $reviewId;
        
        if ($reviewId) {
            $review = Review::findOrFail($reviewId);
            $this->title = $review->title;
            $this->content = $review->content;
            $this->category = $review->category;
            $this->rating = $review->rating ?? 0;
            $this->is_featured = $review->is_featured;
        } else {
            $this->reset(['title', 'content', 'category', 'rating', 'is_featured']);
        }
        
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->editingReview = null;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        if ($this->editingReview) {
            $review = Review::findOrFail($this->editingReview);
            $review->update([
                'title' => $this->title,
                'content' => $this->content,
                'category' => $this->category,
                'rating' => $this->rating,
                'is_featured' => $this->is_featured,
            ]);
            $this->dispatch('notify', type: 'success', message: 'Ревюто е обновено.');
        } else {
            $review = Review::create([
                'user_id' => auth()->id(),
                'title' => $this->title,
                'content' => $this->content,
                'category' => $this->category,
                'rating' => $this->rating,
                'is_featured' => $this->is_featured,
                'status' => 'pending',
            ]);
            $this->dispatch('notify', type: 'success', message: 'Ревюто е създадено.');
        }

        $this->closeModal();
    }

    public function approve(int $reviewId)
    {
        $this->authorize('reviews.approve');
        
        $review = Review::findOrFail($reviewId);
        $oldStatus = $review->status;
        $review->approve(auth()->id());
        
        $this->logActivity('approve', $review, ['old_status' => $oldStatus, 'new_status' => $review->status]);
        $this->dispatch('notify', type: 'success', message: 'Ревюто е одобрено.');
    }

    public function reject(int $reviewId)
    {
        $this->authorize('reviews.reject');
        
        $review = Review::findOrFail($reviewId);
        $oldStatus = $review->status;
        $review->reject(auth()->id());
        
        $this->logActivity('reject', $review, ['old_status' => $oldStatus, 'new_status' => $review->status]);
        $this->dispatch('notify', type: 'success', message: 'Ревюто е отхвърлено.');
    }

    public function delete(int $reviewId)
    {
        $this->authorize('reviews.delete');
        
        $key = 'review-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $review = Review::findOrFail($reviewId);
        
        $this->logActivity('delete', $review);
        $review->delete();
        $this->dispatch('notify', type: 'success', message: 'Ревюто е изтрито.');
    }

    protected function logActivity(string $action, $review, array $extra = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => 'Review',
            'entity_id' => $review->id,
            'old_values' => $action !== 'create' ? $review->getOriginal() : null,
            'new_values' => $action !== 'delete' ? $review->fresh()->toArray() : null,
            'ip_address' => request()->ip(),
            'url' => request()->url(),
            'metadata' => $extra,
        ]);
    }

    public function render()
    {
        $query = Review::with(['user', 'reviewer']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('content', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function ($uq) {
                      $uq->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->categoryFilter) {
            $query->where('category', $this->categoryFilter);
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        $reviews = $query->paginate(10);

        $categories = Review::distinct()->pluck('category')->filter();

        return view('livewire.reviews.review-list', [
            'reviews' => $reviews,
            'categories' => $categories,
        ])->layout('layouts.portal');
    }
}