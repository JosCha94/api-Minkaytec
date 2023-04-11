<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    use HasFactory;

    protected $table = 'imagenes';

    protected $primaryKey = 'idimagen';

    protected $fillable = [
        'imagen_url',
    ];

    public $timestamps = true;
}
