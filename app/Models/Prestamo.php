<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    //
	public function usuario() { return $this->belongsTo(\App\Models\User::class, 'user_id'); }
	public function detalles() { return $this->hasMany(DetallePrestamo::class); }
}
