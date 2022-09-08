<?php

namespace App\Models\Collect;

use App\Models\Collect\Bloc;
use App\Models\Collect\Notion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sentence extends Model
{
    use HasFactory;

    public function bloc() {
        return $this->belongsTo(Bloc::class);
    }

    // TODO DELETE THAT
    public function notion() {
        return $this->belongsTo(Notion::class);
    }
}
