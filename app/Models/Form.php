<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'judul',
        'deskripsi',
        'start_date',
        'end_date',
        'created_by',
        'target_divisi_id',
    ];

    /**
     * Relasi: Satu Form dibuat oleh satu User (creator).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    protected $casts = [
        'start_date' => 'datetime', // <-- TAMBAHKAN INI
        'end_date' => 'datetime',   // <-- DAN INI
    ];
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi: Satu Form ditargetkan untuk satu Divisi.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function targetDivisi()
    {
        return $this->belongsTo(Divisi::class, 'target_divisi_id');
    }

    /**
     * Relasi: Satu Form memiliki banyak FormSubmission.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }

    public function questions()
{
    return $this->hasMany(Question::class);
}
}