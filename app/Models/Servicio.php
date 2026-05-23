<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $connection = 'sqlsrv';
    protected $fillable = ['nombre', 'descripcion', 'precio'];
}
