<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = ['user_id', 'pretest', 'posttest', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Setter untuk pretest
    public function setPretestAttribute($value)
    {
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = sodium_crypto_secretbox((string) $value, $nonce, base64_decode(env('SODIUM_KEY')));
        $this->attributes['pretest'] = base64_encode($nonce . $cipher);
    }

    // Getter untuk pretest
    public function getPretestAttribute($value)
    {
        if (!$value)
            return null;
        $decoded = base64_decode($value);
        $nonce = substr($decoded, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = substr($decoded, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $decrypted = sodium_crypto_secretbox_open($cipher, $nonce, base64_decode(env('SODIUM_KEY')));
        return $decrypted !== false ? (int) $decrypted : null;
    }

    // Sama untuk posttest
    public function setPosttestAttribute($value)
    {
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = sodium_crypto_secretbox((string) $value, $nonce, base64_decode(env('SODIUM_KEY')));
        $this->attributes['posttest'] = base64_encode($nonce . $cipher);
    }

    public function getPosttestAttribute($value)
    {
        if (!$value)
            return null;
        $decoded = base64_decode($value);
        $nonce = substr($decoded, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = substr($decoded, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $decrypted = sodium_crypto_secretbox_open($cipher, $nonce, base64_decode(env('SODIUM_KEY')));
        return $decrypted !== false ? (int) $decrypted : null;
    }
}
