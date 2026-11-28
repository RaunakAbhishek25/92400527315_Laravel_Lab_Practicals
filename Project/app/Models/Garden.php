<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Garden extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'location',
        'size',
        'description',
        'status',
        'image',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'size' => 'decimal:2',
    ];

    /**
     * Get the maintenance tasks for this garden.
     */
    public function maintenances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    /**
     * Scope a query to search by garden name or location.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|null  $term
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $cleanTerm = trim($term);

        return $query->where(function (Builder $q) use ($cleanTerm) {
            $q->where('name', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('location', 'LIKE', "%{$cleanTerm}%");
        });
    }

    /**
     * Accessor to get the full storage URL for the garden photo, or null.
     *
     * @return string|null
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image && str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        return null;
    }

    /**
     * Human-friendly status badge CSS class.
     *
     * @return string
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return $this->status === 'active' ? 'badge-nature-active' : 'badge-nature-inactive';
    }
}
