<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';
    
    public $timestamps = false;
    
    protected $primaryKey = 'SN';
    
    public $incrementing = true;
    
    protected $keyType = 'int';
    
    protected $fillable = [
        'SN', 'NAME', 'PSN', 'MDA', 'PROPOSED_RANK', 'GL', 
        'MDA_Code', 'GSM_NO', 'disability', 'passport', 
        'has_disability', 'disability_description', 'is_profile_complete',
        'profile_completed_at'
    ];
    
    protected $guarded = [];
    
    protected $casts = [
        'SN' => 'integer',
        'GL' => 'integer',
        'has_disability' => 'boolean',
        'is_profile_complete' => 'boolean',
        'profile_completed_at' => 'datetime'
    ];
}