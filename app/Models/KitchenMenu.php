<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KitchenMenu extends Model
{
    protected $table = 'tbl_jasa';

    protected $fillable = [
        'id_user',
        'nama_jasa',
        'deskripsi_singkat',
        'uraian_deskripsi',
        'rating',
        'gambar',
    ];

    protected $casts = [
        'id' => 'integer',
        'id_user' => 'integer',
        'rating' => 'integer',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(KitchenUser::class, 'id_user');
    }
}
