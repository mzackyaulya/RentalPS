<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Console extends Model
{
    use HasUuids;

    protected $table = 'consoles';

    /**
     * Primary key UUID
     */
    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * Kolom yang boleh diisi (fillable)
     */
    protected $fillable = [
        'id',
        'kode',
        'nama',
        'lokasi',
        'status',
    ];

    /**
     * Relasi: satu console punya banyak session
     */
    // public function sessions()
    // {
    //     return $this->hasMany(SessionRent::class, 'console_id');
    // }

    // /**
    //  * Relasi: session yang sedang berjalan
    //  */
    // public function currentSession()
    // {
    //     return $this->hasOne(SessionRent::class, 'console_id')
    //         ->where('status', 'running');
    // }
}
