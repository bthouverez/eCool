<?php

namespace App\Models\Collect;

use App\Models\Collect\Envelope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notion extends Model
{
    use HasFactory;

    public function envelopes() {
        return $this->hasMany(Envelope::class);
    }
}
