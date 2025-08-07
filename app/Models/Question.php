<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

        protected $fillable = [
            'form_id',
            'question_text',
            'question_type',
            'is_required',
            'options',
        ];

        protected $casts = [
            'options' => 'array',
            'is_required' => 'boolean',
        ];

        public function form()
        {
            return $this->belongsTo(Form::class);
        }
}
