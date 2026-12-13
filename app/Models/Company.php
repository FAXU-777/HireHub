<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'location',
        'industry',
    ];

     public function jobListings()
    {
        return $this->hasMany(JobListing::class);
    }
}
