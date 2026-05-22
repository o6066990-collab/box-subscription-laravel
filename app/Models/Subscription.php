<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = ['user_id', 'box_id', 'status', 'next_delivery_at'];

    // Ajoute aussi cette relation pour que le dashboard puisse afficher le nom de la box

    public function user() {
    return $this->belongsTo(User::class);
}
    public function box()
    {
        return $this->belongsTo(Box::class);
    }
}
