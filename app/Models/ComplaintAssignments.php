<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintAssignments extends Model
{
    protected $fillable = [
        'complaint_id',
        'assigned_to_id',
        'assigned_by_id',
        'assigned_at',
        'note',
    ];

    protected $dates = [
        'assigned_at',
    ];

    /**
     * The complaint that this assignment belongs to.
     */
    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    /**
     * The user who was assigned the complaint.
     */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    /**
     * The user who made the assignment.
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_id');
    }
}
