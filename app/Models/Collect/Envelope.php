<?php

namespace App\Models\Collect;

use App\Models\Collect\Bloc;
use App\Models\Collect\Notion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Envelope extends Model
{
    use HasFactory;

    public function notion() {
        return $this->belongsTo(Notion::class);
    }

    public function blocs() {
        return $this->hasMany(Bloc::class);
    }
}
