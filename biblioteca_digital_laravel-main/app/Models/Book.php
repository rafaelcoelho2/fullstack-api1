<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model {
    protected $fillable = ['ol_key', 'title', 'author', 'year', 'cover_url'];

    public function favoritedBy() {
        return $this->belongsToMany(User::class, 'favorites');
    }
}