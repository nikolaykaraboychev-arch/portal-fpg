<?php

namespace App\Livewire\Reviews;

use App\Models\Review;
use App\Models\ReviewComment;
use Livewire\Component;

class ReviewDetail extends Component
{
    public Review $review;
    public string $commentContent = '';
    public ?int $replyTo = null;
    
    public function mount(int $id)
    {
        $this->review = Review::with(['user', 'reviewer', 'comments.user', 'comments.replies.user'])->findOrFail($id);
        $this->review->incrementViews();
    }
    
    public function like()
    {
        $existing = $this->review->likes()->where('user_id', auth()->id())->first();
        
        if ($existing) {
            $existing->delete();
        } else {
            $this->review->likes()->create(['user_id' => auth()->id(), 'type' => 'like']);
            $this->review->dislikes()->where('user_id', auth()->id())->delete();
        }
        
        $this->review->refresh();
    }
    
    public function dislike()
    {
        $existing = $this->review->dislikes()->where('user_id', auth()->id())->first();
        
        if ($existing) {
            $existing->delete();
        } else {
            $this->review->dislikes()->create(['user_id' => auth()->id(), 'type' => 'dislike']);
            $this->review->likes()->where('user_id', auth()->id())->delete();
        }
        
        $this->review->refresh();
    }
    
    public function startReply(int $commentId)
    {
        $this->replyTo = $commentId;
        $this->commentContent = '';
    }
    
    public function cancelReply()
    {
        $this->replyTo = null;
        $this->commentContent = '';
    }
    
    public function addComment()
    {
        $this->validate(['commentContent' => 'required|string|min:3|max:2000']);
        
        ReviewComment::create([
            'review_id' => $this->review->id,
            'user_id' => auth()->id(),
            'content' => $this->commentContent,
            'parent_id' => $this->replyTo,
            'status' => 'active',
        ]);
        
        $this->commentContent = '';
        $this->replyTo = null;
        
        $this->review->refresh();
        
        $this->dispatch('notify', type: 'success', message: 'Коментарът е добавен.');
    }
    
    public function deleteComment(int $commentId)
    {
        $comment = ReviewComment::findOrFail($commentId);
        
        if ($comment->user_id === auth()->id() || auth()->user()->hasAccess('reviews.moderate')) {
            $comment->update(['status' => 'deleted']);
            $this->review->refresh();
            $this->dispatch('notify', type: 'success', message: 'Коментарът е изтрит.');
        }
    }
    
    public function render()
    {
        return view('livewire.reviews.review-detail')
            ->layout('layouts.portal');
    }
}
