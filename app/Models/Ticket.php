<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'created_by',
        'reporter_id',
        'machine_id',
        'problem_category_id',
        'priority',
        'status',
        'pending_reason',
        'pending_notes',
        'description',
        'sla_target_at',
        'claimed_at',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'sla_target_at' => 'datetime',
        'claimed_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function problemCategory(): BelongsTo
    {
        return $this->belongsTo(ProblemCategory::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TicketAssignment::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(TicketAssignment::class)->where('status', 'active')->latestOfMany();
    }

    public function currentTechnician()
    {
        return $this->activeAssignment?->technician;
    }

    public function getProblemTypeAttribute(): ?string
    {
        if (preg_match('/^\[Jenis:\s*([^\]]+)\]/i', $this->description ?? '', $matches)) {
            return trim($matches[1]);
        }

        return null;
    }

    public function getCleanDescriptionAttribute(): string
    {
        $desc = preg_replace('/^\[Jenis:\s*[^\]]+\]\s*/i', '', $this->description ?? '');

        return trim($desc);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(TicketStatusHistory::class)->latest();
    }

    public function repairReport(): HasOne
    {
        return $this->hasOne(RepairReport::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function damageAttachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class)->where('file_type', 'damage_photo');
    }

    public function repairAttachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class)->where('file_type', 'repair_photo');
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(TicketFeedback::class);
    }

    public static function generateTicketNumber(): string
    {
        $year = date('Y');
        $prefix = "TRB-{$year}-";

        $latest = self::where('ticket_number', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('ticket_number');

        if ($latest) {
            $number = (int) substr($latest, strlen($prefix)) + 1;
        } else {
            $number = 1;
        }

        return $prefix.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    public function getPriorityBadgeColorAttribute(): string
    {
        return match ($this->priority) {
            'critical' => 'bg-red-600 text-white',
            'high' => 'bg-orange-500 text-white',
            'medium' => 'bg-yellow-500 text-gray-900',
            'low' => 'bg-blue-500 text-white',
            default => 'bg-gray-500 text-white',
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'open' => 'bg-blue-100 text-blue-800 border-blue-300',
            'in_progress' => 'bg-amber-100 text-amber-800 border-amber-300',
            'pending' => 'bg-orange-100 text-orange-800 border-orange-300',
            'resolved' => 'bg-purple-100 text-purple-800 border-purple-300',
            'closed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}
