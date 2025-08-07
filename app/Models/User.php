<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'divisi_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    /**
     * Relasi: Satu User tergabung dalam satu Divisi.
     * Mendapatkan data divisi dari user ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function divisi()
    {
        return $this->belongsTo(Divisi::class);
    }

    /**
     * Relasi: Satu User (Admin) bisa membuat banyak Form.
     * Mendapatkan semua form yang dibuat oleh user ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function createdForms()
    {
        // Kita perlu spesifikasikan foreign key 'created_by'
        return $this->hasMany(Form::class, 'created_by');
    }

    /**
     * Relasi: Satu User bisa memiliki banyak FormSubmission.
     * Mendapatkan semua submission yang dimiliki oleh user ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }
}