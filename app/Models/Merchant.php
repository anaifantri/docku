<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Merchant extends Model
{
    protected $guarded = ['id'];

    public function user(){
        return $this->belongsTo(User::class);
    }
    
    public function documentations(){
        return $this->hasMany(Documentation::class, 'merchant_id', 'id');
    }
    
    public function complaints(){
        return $this->hasMany(Complaint::class, 'merchant_id', 'id');
    }
    
    public function getLogoAttribute($value){
        if(!$value){
            return null;
        }
        return url(Storage::url($value));
    }
}
