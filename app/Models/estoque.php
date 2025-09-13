<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    protected $fillable = ['nome_prod', 'marca_prod', 'desc_prod', 'qtd_prod', 'data_ent_prod', 'data_saida_prod'];

    public $timestamps = false;

    protected $table = 'estoque'; 
}



