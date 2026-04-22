<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Cuota
 *
 * @property $id
 * @property $id_prestamo
 * @property $numero_cuota
 * @property $fecha_vencimiento
 * @property $monto_cuota
 * @property $estado
 * @property $created_at
 * @property $updated_at
 *
 * @property Prestamo $prestamo
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Cuota extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_prestamo', 'numero_cuota', 'fecha_vencimiento', 'monto_cuota', 'estado'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function prestamo()
    {
        return $this->belongsTo(\App\Models\Prestamo::class, 'id_prestamo', 'id');
    }
    
}
