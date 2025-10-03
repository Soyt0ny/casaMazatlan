<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clientes extends Model
{
    use HasFactory;

    /**
     * The table doesn't have created_at/updated_at timestamps.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'nombre',
        'edad',
        'genero',
    ];

    /**
     * Get the creditos for the cliente.
     */
    public function creditos()
    {
        return $this->hasMany(Creditos::class, 'cliente_id');
    }
}
