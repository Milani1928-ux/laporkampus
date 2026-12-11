<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Complaint extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_REJECTED = 'rejected';

    /**
     * Map status keys to Indonesian labels and Bootstrap badge classes.
     *
     * @var array<string, array{label: string, badge: string}>
     */
    public const STATUS_META = [
        self::STATUS_PENDING => [
            'label' => 'Menunggu',
            'badge' => 'bg-warning text-dark',
        ],
        self::STATUS_IN_PROGRESS => [
            'label' => 'Diproses',
            'badge' => 'bg-primary text-white',
        ],
        self::STATUS_RESOLVED => [
            'label' => 'Selesai',
            'badge' => 'bg-success text-white',
        ],
        self::STATUS_REJECTED => [
            'label' => 'Ditolak',
            'badge' => 'bg-danger text-white',
        ],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ticket_number',
        'user_id',
        'category_id',
        'title',
        'location',
        'description',
        'attachment',
        'status',
    ];

    /**
     * Reporter who submitted this complaint.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Category of this complaint.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Discussion responses for this complaint.
     */
    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class);
    }

    /**
     * Status history logs for this complaint.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(ComplaintLog::class);
    }

    /**
     * Generate a unique ticket number in format ADU-YYYYMMDD-XXXX.
     */
    public static function generateTicketNumber(?Carbon $date = null): string
    {
        $datePrefix = ($date ?? now())->format('Ymd');
        $prefix = "ADU-{$datePrefix}-";

        $lastTicket = static::query()
            ->where('ticket_number', 'like', "{$prefix}%")
            ->orderByDesc('ticket_number')
            ->value('ticket_number');

        $nextSequence = 1;
        if ($lastTicket !== null) {
            $lastSequence = (int) substr($lastTicket, strlen($prefix));
            $nextSequence = $lastSequence + 1;
        }

        return $prefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get Indonesian label for a given status key.
     */
    public static function labelForStatus(?string $status): string
    {
        if ($status === null) {
            return '-';
        }

        return self::STATUS_META[$status]['label'] ?? ucfirst($status);
    }

    /**
     * Get Bootstrap badge classes for a given status key.
     */
    public static function badgeClassForStatus(?string $status): string
    {
        return self::STATUS_META[$status]['badge'] ?? 'bg-secondary text-white';
    }

    public function statusLabel(): string
    {
        return self::labelForStatus($this->status);
    }

    public function statusBadgeClass(): string
    {
        return self::badgeClassForStatus($this->status);
    }
}
