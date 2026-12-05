<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Persona extends ModelBase
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = ['dni', 'nombre', 'fecha_nacimiento'];

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function eliminador()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
