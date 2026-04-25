<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // العلاقات
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Helpers (اختياري لكن مفيد)
    public function isStudent()
    {
        return $this->role->name === 'student';
    }

    public function isAdmin()
    {
        return $this->role->name === 'admin';
    }

    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function adminProfile()
    {
        return $this->hasOne(AdminProfile::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
    // عير مستخدم
    // public function scopeStudents($query)
    // {
    //     return $query->whereHas('role', fn($q) => $q->where('name', 'student'));
    // }
}
