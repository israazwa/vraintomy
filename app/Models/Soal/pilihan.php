<?php

namespace App\Models\Soal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class pilihan extends Model
{
    //
    use HasFactory;

    protected $table = 'choices';
    protected $fillable = [
        'question_id',
        'choice_text',
        'is_correct',
    ];

    public function question()
    {
        return $this->belongsTo(soal::class);
    }

    public function answers()
    {
        return $this->hasMany(jawaban::class);
    }
    public function jawaban()
    {
        return $this->hasMany(\App\Models\Soal\Jawaban::class, 'choice_id');
    }


}
