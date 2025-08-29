<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class chambretabmodel extends Model
{
  protected $fillable=["type","etat"];
  protected $table='chambre';
  public $timestamps = false;

  public function resrevation(){
    return $this->hasMany(reservationtabmodel::class);
  }
}
