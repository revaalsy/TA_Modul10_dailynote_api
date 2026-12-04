<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    protected $table = 'catatan';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
        'kategori',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];
}
