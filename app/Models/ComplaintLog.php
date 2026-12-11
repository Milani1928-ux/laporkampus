<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'complaint_id',
        'user_id',
        'old_status',
        'new_status',
        'note',
    ];

    /**
     * Complaint associated with this status log.
     */
    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    /**
     * User who performed the status change.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function oldStatusLabel(): string
    {
        return Complaint::labelForStatus($this->old_status);
    }

    public function newStatusLabel(): string
    {
        return Complaint::labelForStatus($this->new_status);
    }
}
