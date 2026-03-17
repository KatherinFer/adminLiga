<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class President extends Model
{
    //Relacion Uno a Muchos con Team
    public function teams(){
        return $this->hasMany('App\Models\Team');
    }
}
