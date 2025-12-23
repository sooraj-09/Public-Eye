<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'is_verified',
        'password',
        'picture',
        'role',
        'office_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin()
    {
        return $this->role == 'admin';
    }

    public function isSuperadmin()
    {
        return $this->role == 'superadmin';
    }

    public function isOfficer()
    {
        return $this->role == 'officer';
    }

    public function isStaff()
    {
        return $this->role == 'staff';
    }
    // 1 user can has many complaints
    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    // 1 user can create many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function office() {
        return $this->belongsTo('office_id');
    }
}
