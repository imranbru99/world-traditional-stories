<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CultureEntry extends Model
{
    protected $table = 'culture_entries';

    protected $fillable = ['title', 'happened_on', 'place', 'summary', 'practice', 'source'];

    protected $casts = [];
}
