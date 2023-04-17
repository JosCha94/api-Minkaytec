<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepuestoEntrada extends Model
{
    use HasFactory;

    use HasFactory;

    protected $primaryKey = 'idRepuestoEntrada';
    protected $fillable = [
        'idRepuesto',
        'idEntrada',
        'precio',
        'cantidad',
        'subtotal'
    ];

    public function Repuesto()
    {
        return $this->belongsTo(Repuesto::class, 'idRepuesto');
    }

    public function Entrada()
    {
        return $this->belongsTo(Entrada::class, 'idEntrada');
    }

    public function Devoluciones()
    {
        return $this->belongsToMany(Devolucion::class, 'repuesto_entrada_devolucion', 'idRepuEntrada', 'idDevolucion')
            ->withTimestamps();
    }
}
