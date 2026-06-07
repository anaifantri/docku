<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $guarded = ['id'];
    
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function documentation(){
        return $this->belongsTo(Documentation::class);
    }

    public function merchant(){
        return $this->belongsTo(Merchant::class);
    }
}
