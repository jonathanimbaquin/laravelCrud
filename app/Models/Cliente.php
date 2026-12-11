<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    //
    protected $fillable = [
        'identificacion',
        'nombre',
        'correo',
    ];

    protected $primaryKey = 'identificacion';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;
}
