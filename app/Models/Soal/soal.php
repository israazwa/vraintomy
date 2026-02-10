<?php

namespace App\Models\Soal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class soal extends Model
{
    use HasFactory;

    protected $table = 'questions';
    protected $fillable = [
        'question_text',
        'image_path',
        'category',
        'tipe',
    ];

    public function choices()
    {
        return $this->hasMany(pilihan::class, 'question_id');
    }

    public function answers()
    {
        return $this->hasMany(jawaban::class);
    }
    public function jawaban()
    {
        return $this->hasMany(\App\Models\Soal\Jawaban::class, 'question_id');
    }


}
