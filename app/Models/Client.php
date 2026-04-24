<?php

namespace App\Models;

use App\Models\User;
use App\Models\DemanderService;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'telephone',
        'adresse', // Si tu as prévu ce champ dans ta migration
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }



    public function demandes()
    {
        return $this->hasMany(DemanderService::class);
    }
}
