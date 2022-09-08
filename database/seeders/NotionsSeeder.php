<?php

namespace Database\Seeders;

use App\Models\Collect\Notion;
use Illuminate\Database\Seeder;

class NotionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $n = new Notion();
        $n->label = 'Les temps';
        $n->color = 'yellow';
        $n->save();

        $n = new Notion();
        $n->label = 'Les groupes nominaux';
        $n->color = 'PaleGreen';
        $n->save();

        $n = new Notion();
        $n->label = 'Les compléments';
        $n->color = 'LightCoral';
        $n->save();
    }
}
