<?php

namespace App\Models\Soal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class jawaban extends Model
{
    //
    use HasFactory;
    protected $table = 'answers';
    protected $fillable = [
        'user_id',
        'question_id',
        'choice_id',
        'tipe',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(soal::class);
    }

    public function choice()
    {
        return $this->belongsTo(pilihan::class);
    }


}
