<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'address',
        'image',
        'ticket_price',
        'trek_length',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'ticket_price' => 'integer',
            'trek_length' => 'float',
        ];
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (!$term) {
            return $query;
        }

        $like = '%' . mb_strtolower($term) . '%';

        return $query->where(function ($q) use ($like) {
            $q->whereRaw('LOWER(destinations.name) LIKE ?', [$like])
              ->orWhereRaw('LOWER(destinations.address) LIKE ?', [$like])
              ->orWhereRaw('LOWER(destinations.description) LIKE ?', [$like]);
        });
    }

    public function scopeWithVotes($query)
    {
        return $query->withCount([
            'reactions as likes_count' => fn ($q) => $q->where('type', 'like'),
            'reactions as dislikes_count' => fn ($q) => $q->where('type', 'dislike'),
            'reviews',
        ]);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getTicketLabelAttribute(): string
    {
        return $this->ticket_price > 0
            ? 'Rp ' . number_format($this->ticket_price, 0, ',', '.')
            : 'Gratis';
    }

    public function getTrekLabelAttribute(): ?string
    {
        if ($this->trek_length === null) {
            return null;
        }

        return rtrim(rtrim(number_format($this->trek_length, 2, ',', '.'), '0'), ',') . ' km';
    }
}
