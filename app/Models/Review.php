<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'title', 'content', 'category', 'rating', 'status',
        'reviewed_by', 'reviewed_at', 'moderation_note', 'views_count', 'is_featured',
    ];

    protected $casts = [
        'rating' => 'integer',
        'views_count' => 'integer',
        'is_featured' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    public function scopeApproved($query) { return $query->where('status', 'approved'); }
    public function scopePending($query) { return $query->where('status', 'pending'); }
    public function scopeFeatured($query) { return $query->where('is_featured', true); }
    public function scopeByCategory($query, $category) { return $query->where('category', $category); }

    public function user() { return $this->belongsTo(User::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function comments() { return $this->hasMany(ReviewComment::class)->whereNull('parent_id'); }
    public function allComments() { return $this->hasMany(ReviewComment::class); }
    public function likes() { return $this->hasMany(ReviewLike::class)->where('type', 'like'); }
    public function dislikes() { return $this->hasMany(ReviewLike::class)->where('type', 'dislike'); }

    public function getLikesCountAttribute() { return $this->likes()->count(); }
    public function getDislikesCountAttribute() { return $this->dislikes()->count(); }
    public function getCommentsCountAttribute() { return $this->allComments()->where('status', 'active')->count(); }
    public function getExcerptAttribute() { return \Str::limit(strip_tags($this->content), 200); }

    public function isApproved() { return $this->status === 'approved'; }
    public function approve($reviewerId, $note = null) { $this->update(['status' => 'approved', 'reviewed_by' => $reviewerId, 'reviewed_at' => now(), 'moderation_note' => $note]); }
    public function reject($reviewerId, $note = null) { $this->update(['status' => 'rejected', 'reviewed_by' => $reviewerId, 'reviewed_at' => now(), 'moderation_note' => $note]); }
    public function incrementViews() { $this->increment('views_count'); }
}
