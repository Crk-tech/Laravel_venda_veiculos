<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    protected $fillable = [
        'marca_id',
        'modelo_id',
        'cor_id',
        'ano',
        'quilometragem',
        'valor',
        'descricao',
        'foto_principal',
        'foto_dois',
        'foto_tres',
    ];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function modelo()
    {
        return $this->belongsTo(Modelo::class);
    }

    public function cor()
    {
        return $this->belongsTo(Cor::class);
    }
}
