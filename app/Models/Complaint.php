<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'reporting_user',
        'detail',
        'status',
        'department_id',
        'section_id',
        'office_id',
        'title',
        'priority',
    ];

    // each and every complaint belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // each and every complaint belongs to a panel
    public function panel()
    {
        return $this->belongsTo(Panel::class);
    }

    // each and every complaint is belongs to a guest
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    // each and every complaint has 1 category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    // a complaint can have many comments
    // morph
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable')->whereNull('parent_id');
    }

    // a complaint can have many attachments
    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function reportingUser()
    {
        return $this->belongsTo(User::class);
    }

    public function assignments()
    {
        return $this->hasMany(ComplaintAssignments::class, 'complaint_id');
    }

}
