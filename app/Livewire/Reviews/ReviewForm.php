<?php

namespace App\Livewire\Reviews;

use App\Models\Review;
use Livewire\Component;

class ReviewForm extends Component
{
    public ?int $reviewId = null;
    public string $title = '';
    public string $content = '';
    public string $category = 'general';
    public ?int $rating = null;
    public bool $isEdit = false;
    
    protected $rules = [
        'title' => 'required|string|min:5|max:255',
        'content' => 'required|string|min:20|max:5000',
        'category' => 'required|string|in:general,product,service,experience',
        'rating' => 'nullable|integer|between:1,5',
    ];
    
    protected $messages = [
        'title.required' => 'Заглавието е задължително.',
        'title.min' => 'Заглавието трябва да е поне 5 символа.',
        'content.required' => 'Съдържанието е задължително.',
        'content.min' => 'Съдържанието трябва да е поне 20 символа.',
        'category.required' => 'Категорията е задължителна.',
        'rating.between' => 'Рейтингът трябва да е между 1 и 5.',
    ];
    
    public function mount(?int $id = null)
    {
        if ($id) {
            $review = Review::findOrFail($id);
            
            // Check if user can edit
            if ($review->user_id !== auth()->id() && !auth()->user()->hasAccess('reviews.update')) {
                abort(403);
            }
            
            $this->reviewId = $review->id;
            $this->title = $review->title;
            $this->content = $review->content;
            $this->category = $review->category;
            $this->rating = $review->rating;
            $this->isEdit = true;
        }
    }
    
    public function save()
    {
        $this->validate();
        
        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'category' => $this->category,
            'rating' => $this->rating,
        ];
        
        if ($this->isEdit) {
            $review = Review::findOrFail($this->reviewId);
            $review->update($data);
            $message = 'Ревюто е обновено успешно.';
        } else {
            $data['user_id'] = auth()->id();
            $data['status'] = 'pending';
            $review = Review::create($data);
            $message = 'Ревюто е създадено успешно и чака одобрение.';
        }
        
        $this->dispatch('notify', type: 'success', message: $message);
        
        return redirect()->route('reviews.show', ['id' => $review->id]);
    }
    
    public function cancel()
    {
        if ($this->isEdit && $this->reviewId) {
            return redirect()->route('reviews.show', ['id' => $this->reviewId]);
        }
        return redirect()->route('reviews.index');
    }
    
    public function render()
    {
        $categories = [
            'general' => 'Общо',
            'product' => 'Продукт',
            'service' => 'Услуга',
            'experience' => 'Преживяване',
        ];
        
        return view('livewire.reviews.review-form', [
            'categories' => $categories,
            'title' => $this->isEdit ? 'Редактирай ревю' : 'Ново ревю',
        ])->layout('layouts.portal');
    }
}
