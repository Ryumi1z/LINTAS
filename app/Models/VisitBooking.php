<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisitBooking extends Model
{
    protected $fillable = [
        'booking_code',
        'visit_type',
        'institution_name',
        'institution_category',
        'pic_name',
        'pic_phone',
        'participant_count',
        'topic_id',
        'target_person_or_unit',
        'purpose_notes',
        'visit_session_id',
        'visit_date',
        'proposal_pdf_path',
        'badge_code',
        'checked_in_at',
        'checked_out_at',
        'status',
        'rejection_reason',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'participant_count' => 'integer',
            'visit_date' => 'date',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function visitSession(): BelongsTo
    {
        return $this->belongsTo(VisitSession::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(VisitStatusLog::class);
    }
}
