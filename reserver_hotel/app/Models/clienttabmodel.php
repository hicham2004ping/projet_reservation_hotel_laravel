<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class clienttabmodel extends Model
{
    protected  $fillable=["nom","prenom","mail","telephone","password"];
    protected $table = 'client';
    public function reservation(){
        return $this->hasMany(reservationtabmodel::class);
    }
}
