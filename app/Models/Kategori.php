<?php

namespace App\Models;

use App\Models\Event as ModelsEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
    ];

    public function events()
    {
        return $this->hasMany(ModelsEvent::class);
    }
}
