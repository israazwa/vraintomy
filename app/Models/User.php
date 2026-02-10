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
    public function nilai()
    {
        return $this->hasOne(\App\Models\Nilai::class);
    }
    public function jawaban()
    {
        return $this->hasMany(\App\Models\Soal\Jawaban::class, 'user_id');
    }
    protected static string $sodiumKey;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        static::$sodiumKey = base64_decode(env('SODIUM_KEY'));
    }

    // Override getter untuk name
    public function getNameAttribute($value)
    {
        if (!$value) {
            return null;
        }

        $decoded = base64_decode($value);
        $nonce = substr($decoded, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = substr($decoded, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

        $decrypted = sodium_crypto_secretbox_open($cipher, $nonce, static::$sodiumKey);

        return $decrypted !== false ? $decrypted : null;
    }

    // Override setter untuk name
    public function setNameAttribute($value)
    {
        if (!$value) {
            $this->attributes['name'] = null;
            return;
        }

        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = sodium_crypto_secretbox($value, $nonce, static::$sodiumKey);

        $this->attributes['name'] = base64_encode($nonce . $cipher);
    }

}

