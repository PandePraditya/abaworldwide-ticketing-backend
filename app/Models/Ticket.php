<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'title',
        'description',
        'status',
        'priority',
        'completed_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Scope to search tickets by title or code
    public function scopeSearch(Builder $query, $search)
    {
        if (!$search) return $query;

        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
        });
    }

    // Scope to filter tickets by status, if status is not provided, return all tickets
    public function scopeFilterStatus($query, $status)
    {
        if (!$status) return $query;

        return $query->where('status', $status);
    }

    // Scope to filter tickets by priority, if priority is not provided, return all tickets
    public function scopeFilterPriority($query, $priority)
    {
        if (!$priority) return $query;

        return $query->where('priority', $priority);
    }

    // Scope to sort tickets by allowed fields and direction(still not optimize)
    public function scopeSort($query, $sort, $direction)
    {
        $allowedSorts = ['created_at', 'title', 'status'];

        $sort = in_array($sort, $allowedSorts) ? $sort : 'created_at';
        $direction = $direction === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sort, $direction);
    }

    // Scope to filter tickets based on user role, in this case USER
    public function scopeVisibleTo($query, $user)
    {
        if ($user->role === 'user') {
            return $query->where('user_id', $user->id);
        }

        return $query;
    }

    // Method to check if the user is authorized to view the ticket
    public function authorizeView($user): void
    {
        if ($user->role !== 'admin' && $this->user_id !== $user->id) {
            abort(403, 'You are not authorized to view this ticket.');
        }
    }

    // Helper method to check if the ticket status is completed (resolved or rejected)
    public function isCompletedStatus(string $status): bool
    {
        return in_array($status, ['resolved', 'rejected']);
    }

    /**
     * Booted method to automatically generate a unique code for each ticket when creating a new ticket
     */
    protected static function booted()
    {
        static::creating(function ($ticket) {

            if (!$ticket->code) {

                $ticket->code =
                    'TCK-' .
                    now()->format('Ymd') .
                    '-' .
                    strtoupper(Str::random(6));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticketReplies()
    {
        return $this->hasMany(TicketReply::class);
    }
}
