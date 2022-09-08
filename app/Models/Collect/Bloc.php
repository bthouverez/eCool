<?php

namespace App\Models\Collect;

use App\Models\Collect\Envelope;
use App\Models\Collect\Sentence;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bloc extends Model
{
    use HasFactory;

    public function envelope() {
        return $this->belongsTo(Envelope::class);
    }

    public function sentences() {
        return $this->hasMany(Sentence::class);
    }
}
