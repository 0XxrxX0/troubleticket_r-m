<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketFeedback extends Model
{
    use HasFactory;

    protected $table = 'ticket_feedbacks';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'rating',
        'notes',
        'is_accepted',
        'confirmed_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_accepted' => 'boolean',
        'confirmed_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
