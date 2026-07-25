<?php
// app/Models/Project.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'code',
        'description',
        'location',
        'budget',
        'spent',
        'status',
        'start_date',
        'end_date',
        'deadline',
        'supplier_id',
        'contractor_id',
        'metadata',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'deadline' => 'date',
        'budget' => 'decimal:2',
        'spent' => 'decimal:2',
        'metadata' => 'json',
    ];

    // Status constants
    const STATUS_PLANNING = 'planning';
    const STATUS_ONGOING = 'ongoing';
    const STATUS_ON_HOLD = 'on_hold';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    const STATUSES = [
        self::STATUS_PLANNING => 'Planning',
        self::STATUS_ONGOING => 'Ongoing',
        self::STATUS_ON_HOLD => 'On Hold',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    const STATUS_COLORS = [
        self::STATUS_PLANNING => 'info',
        self::STATUS_ONGOING => 'warning',
        self::STATUS_ON_HOLD => 'danger',
        self::STATUS_COMPLETED => 'success',
        self::STATUS_CANCELLED => 'secondary',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function contractor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'contractor_id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(ProjectMaterial::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class);
    }

    public function timeline(): HasMany
    {
        return $this->hasMany(ProjectTimeline::class)->orderBy('created_at', 'desc');
    }

    // Accessors
    public function getProgressAttribute(): int
    {
        $totalTasks = $this->tasks()->count();
        if ($totalTasks === 0) return 0;

        $completedTasks = $this->tasks()->where('status', 'completed')->count();
        return (int) round(($completedTasks / $totalTasks) * 100);
    }

    public function getBudgetRemainingAttribute(): float
    {
        return max(0, $this->budget - $this->spent);
    }

    public function getBudgetUsedPercentageAttribute(): float
    {
        if ($this->budget <= 0) return 0;
        return round(($this->spent / $this->budget) * 100, 2);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    public function getIsOverBudgetAttribute(): bool
    {
        return $this->spent > $this->budget;
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->deadline && $this->deadline->isPast() && $this->status !== self::STATUS_COMPLETED;
    }

    // Scopes
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_PLANNING, self::STATUS_ONGOING]);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeUpcomingDeadline($query, $days = 7)
    {
        return $query->where('deadline', '>=', now())
            ->where('deadline', '<=', now()->addDays($days))
            ->where('status', '!=', self::STATUS_COMPLETED);
    }

    // Helper methods
    public function addTimelineEvent(string $event, ?string $description = null): void
    {
        $this->timeline()->create([
            'event' => $event,
            'description' => $description,
            'user_id' => auth()->id(),
        ]);
    }

    public function updateSpent(): void
    {
        $totalSpent = $this->quotes()
            ->where('status', 'accepted')
            ->sum('amount');
        
        $this->update(['spent' => $totalSpent]);
    }

    public function generateCode(): string
    {
        $prefix = 'PRJ';
        $year = now()->format('Y');
        $lastProject = self::whereYear('created_at', now()->year)
            ->orderBy('id', 'desc')
            ->first();
        
        $number = $lastProject ? intval(substr($lastProject->code, -4)) + 1 : 1;
        return $prefix . $year . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    protected static function booted(): void
    {
        static::creating(function ($project) {
            if (empty($project->code)) {
                $project->code = $project->generateCode();
            }
        });
    }
}