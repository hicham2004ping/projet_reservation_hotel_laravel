<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class reservationtabmodel extends Model
{
    
    protected $fillable=["la_duree_du_sejour","date_de_reservation","date_de_checkout","id_client","id_chambre",];
    protected $table="reservation";
     public $timestamps = false;
    public function client(){
            return $this->belongsTo(clienttabmodel::class);
    }
    public function chambre(){
        return $this->belongsTo(chambretabmodel::class);
    }
}
