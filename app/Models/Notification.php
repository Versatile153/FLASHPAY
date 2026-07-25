<?php
// app/Models/Notification.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'description',
        'data',
        'read_at',
    ];

    protected $casts = [
        'data' => 'json',
        'read_at' => 'datetime',
    ];

    // Types
    const TYPE_QUOTE = 'quote';
    const TYPE_PROJECT = 'project';
    const TYPE_MESSAGE = 'message';
    const TYPE_PAYMENT = 'payment';
    const TYPE_SYSTEM = 'system';
    const TYPE_AI = 'ai';
    const TYPE_BUSINESS = 'business';
    const TYPE_PROCUREMENT = 'procurement';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Helper methods
    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }

    public function markAsUnread()
    {
        $this->update(['read_at' => null]);
    }

    public function isRead()
    {
        return $this->read_at !== null;
    }

    public function isUnread()
    {
        return $this->read_at === null;
    }

    // Accessors
    public function getCreatedAtHumanAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getIconAttribute()
    {
        $icons = [
            self::TYPE_QUOTE => 'fa-file-invoice',
            self::TYPE_PROJECT => 'fa-folder-open',
            self::TYPE_MESSAGE => 'fa-envelope',
            self::TYPE_PAYMENT => 'fa-credit-card',
            self::TYPE_SYSTEM => 'fa-server',
            self::TYPE_AI => 'fa-robot',
            self::TYPE_BUSINESS => 'fa-store',
            self::TYPE_PROCUREMENT => 'fa-chart-line',
        ];
        return $icons[$this->type] ?? 'fa-bell';
    }

    public function getIconColorAttribute()
    {
        $colors = [
            self::TYPE_QUOTE => 'quote',
            self::TYPE_PROJECT => 'project',
            self::TYPE_MESSAGE => 'message',
            self::TYPE_PAYMENT => 'payment',
            self::TYPE_SYSTEM => 'system',
            self::TYPE_AI => 'ai',
            self::TYPE_BUSINESS => 'business',
            self::TYPE_PROCUREMENT => 'procurement',
        ];
        return $colors[$this->type] ?? 'system';
    }
}