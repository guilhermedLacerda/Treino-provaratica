<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
      'nome',
      'quantidade',
      'valor'
    ];

    use HasFactory;

    public function movimentacao(){
        return $this->hasOne(Movimentacao::class);
    }
}
