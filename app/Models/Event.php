<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
protected $fillable = ['title', 'description', 'location', 'event_date', 'seats', 'category_id'];

protected function casts(): array
{
    return ['event_date' => 'date'];
}

public function category()
{
    return $this->belongsTo(Category::class);
}
}
