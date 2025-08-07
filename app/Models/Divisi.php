<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    use HasFactory;

    /**
     * Menentukan nama tabel yang digunakan oleh model ini secara eksplisit.
     *
     * @var string
     */
    protected $table = 'divisi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_divisi',
    ];


    /**
     * Relasi: Satu Divisi memiliki banyak User.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relasi: Satu Divisi bisa menjadi target dari banyak Form.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function targetedForms()
    {
        // Kita perlu spesifikasikan foreign key 'target_divisi_id'
        return $this->hasMany(Form::class, 'target_divisi_id');
    }
}