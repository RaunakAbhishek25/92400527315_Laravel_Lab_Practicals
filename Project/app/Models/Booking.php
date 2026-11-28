<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * Allowed booking statuses.
     */
    public const STATUS_PENDING = 'Pending';
    public const STATUS_ACCEPTED = 'Accepted';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_PICKED_UP = 'in_progress'; // Legacy alias
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_REJECTED = 'Rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_ACCEPTED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_REJECTED,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'service_name',
        'customer_name',
        'phone_number',
        'preferred_date',
        'garden_size',
        'address',
        'special_instructions',
        'status',
        'admin_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'preferred_date' => 'date',
    ];

    /**
     * Scope a query to search bookings by customer name, phone, service or address.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $cleanTerm = trim($term);

        return $query->where(function (Builder $q) use ($cleanTerm) {
            $q->where('customer_name', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('phone_number', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('service_name', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('address', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('id', 'LIKE', "%{$cleanTerm}%");
        });
    }

    /**
     * Scope a query to filter bookings by status.
     */
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (blank($status) || strtolower($status) === 'all') {
            return $query;
        }

        // Support 'in_progress', 'In Progress', and legacy 'picked_up'/'Picked Up'
        $clean = strtolower(str_replace([' ', '_', '-'], '', $status));
        if ($clean === 'inprogress' || $clean === 'pickedup') {
            return $query->whereIn('status', ['in_progress', 'In Progress', 'picked_up', 'Picked Up']);
        }

        return $query->where('status', $status);
    }

    /**
     * Human-friendly display label for the status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_IN_PROGRESS, 'In Progress', 'picked_up', 'Picked Up' => 'In Progress',
            default => $this->status,
        };
    }

    /**
     * Human-friendly status badge styling class.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'badge-booking-pending',
            self::STATUS_ACCEPTED => 'badge-booking-accepted',
            self::STATUS_IN_PROGRESS, 'In Progress', 'picked_up', 'Picked Up' => 'badge-booking-inprogress',
            self::STATUS_COMPLETED => 'badge-booking-completed',
            self::STATUS_REJECTED => 'badge-booking-rejected',
            default => 'badge-booking-pending',
        };
    }

    /**
     * Human-friendly garden size label.
     */
    public function getFormattedGardenSizeAttribute(): string
    {
        return match (strtolower($this->garden_size)) {
            'small' => 'Small (< 500 sq ft)',
            'medium' => 'Medium (500 - 2,000 sq ft)',
            'large' => 'Large (> 2,000 sq ft)',
            'commercial' => 'Commercial / Institutional',
            default => ucfirst($this->garden_size),
        };
    }
}
