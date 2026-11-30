<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table ="staff";
    
    protected $fillable = ["name", "position", "phone", "email", "photo"];
    
    public function getPhotoUrlAttribute(): string {
        return asset("storage/" . $this->photo);
    }
    
    public function getPhoneLinkAttribute(): ?string {
        if (! $this->phone) {
            return null;
        }
        $digits = preg_replace("/\D+/", "", $this->phone);
        
        if ($digits === "") {
            return null;
        }
        if (strlen($digits) === 10){
            return "+1" . $digits;
        }
        if (strlen($digits) === 11 && $digits[0] === "1"){
            return "+" . $digits;
        }
        return $digits;
    }  
}
