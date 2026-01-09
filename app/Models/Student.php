<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'roll_number',
        'phone',
        'class',
    ];

    // Relationship: ek student ke multiple subjects ho sakte hain
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}
