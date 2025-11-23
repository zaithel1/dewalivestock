<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Breed extends Model
{
    use HasFactory;

    protected $fillable = [
        'livestock_id',
        'name',
        'description',
    ];

    public function livestock()
    {
        return $this->belongsTo(Livestock::class);
    }
}
