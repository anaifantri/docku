<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Documentation extends Model
{
    protected $guarded = ['id'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function merchant(){
        return $this->belongsTo(Merchant::class);
    }
    
    // public function complaints(){
    //     return $this->hasMany(Complaint::class, 'documentation_id', 'id');
    // }
    
    public function getVideoAttribute($value){
        if(!$value){
            return null;
        }
        return url(Storage::url($value));
    }
}
