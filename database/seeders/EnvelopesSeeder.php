<?php

namespace Database\Seeders;

use App\Models\Collect\Envelope;
use Illuminate\Database\Seeder;

class EnvelopesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $e = new Envelope();
        $e->title = 'Présent 1';
        $e-> subtitle = '(-er)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Présent 2';
        $e-> subtitle = '(-ir, -dre, -oir, -re)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Présent 3';
        $e-> subtitle = '(être, avoir, aller)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Imparfait';
        $e-> subtitle = null;
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Passé composé 1';
        $e-> subtitle = '(Le verbe être, -er)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Passé composé 2';
        $e-> subtitle = '(Le verbe avoir, -ir,-dre,-oir,-re)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Passé composé 3';
        $e-> subtitle = '(Les verbes avec l’auxiliaire être)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Passé simple 1';
        $e-> subtitle = '(Verbe aller)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Passé simple 2';
        $e-> subtitle = '(Verbes être et avoir, -ir,-dre,-oir, -re)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Futur 1';
        $e-> subtitle = '(Le verbe être, -er)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'Futur 2';
        $e-> subtitle = '(Le verbe avoir, aller, -ir, -dre, -oir, -re)';
        $e->notion_id = 1;
        $e->save();

        $e = new Envelope();
        $e->title = 'G.N. 1';
        $e-> subtitle = '(Déterminant + Nom ou Déterminant + Nom + Adjectif)';
        $e->notion_id = 2;
        $e->save();

        $e = new Envelope();
        $e->title = 'G.N. 2';
        $e-> subtitle = '(Déterminant + Nom + Complément du nom)';
        $e->notion_id = 2;
        $e->save();

        $e = new Envelope();
        $e->title = 'Les compléments de phrase';
        $e-> subtitle = '(Compléments circonstanciels)';
        $e->notion_id = 3;
        $e->save();

        $e = new Envelope();
        $e->title = 'Les compléments du verbe';
        $e-> subtitle = '(C.O.D, C.O.I, C.O.S)';
        $e->notion_id = 3;
        $e->save();

        $e = new Envelope();
        $e->title = 'Les attributs du sujet';
        $e-> subtitle = null;
        $e->notion_id = 3;
        $e->save();
    }
}
