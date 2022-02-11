<?php

namespace App\Http\Controllers;

use DateTime;
use Illuminate\Http\Request;

class DistancielController extends Controller
{
    public function index() {
        $HIDE = true;
        $info_messages = [
            'Lundi 10 janvier 2022' => '21h02 : La correction comportait une erreur et est désormais correcte.',
            'Jeudi 13 janvier 2022' => 'GREVE : pas d\'école ni de travail ce jour.',
            'Jeudi 20 janvier 2022' => '20h25 : Un bug empêchait l\'accès aux corrections, il est désormais réparé. Je vous prie d\'excuser le dérangement occasionné.',
            'Mercredi 26 janvier 2022' => 'Arrêt maladie : la classe est fermée jusqu\'au mercredi 2 février et rouvrira le jeudi 3 février. Pas d\'accueil des enfants à l\'école
            ni de travail à distance pour cette période.'

        ];

        $dirs = scandir('distanciel/');
        $today = new DateTime('now');

        $heurecorrection = new DateTime('now');
        $heurecorrection->setTime(16, 30, 00);
        $documents = [];
        foreach(array_reverse($dirs) as $dir) if($dir[0] != '.') {
            $date = new DateTime($dir);
            if($HIDE) if($date > $today ) {
                continue;
            }
            //if(intval(date('H')) < 16 or (intval(date('H')) == 16 and intval(date('i')) < 30)) {

            $daydir = scandir('distanciel/'.$dir);
            $docs = [];
            foreach(array_reverse($daydir) as $doc) if($doc[0] != '.') {
                    if($doc[0] == '#' and $today < $heurecorrection and $dir == date('Y-m-d')) continue;
                    $titre = explode('.', $doc)[0];
                    $docs[] = [
                        'titre' => $titre,
                        'lien' => 'distanciel/'.$dir.'/'.$doc
                    ];
                }
                $documents[self::writeDate($dir)] = $docs;
            }
        return view('pages.distanciel', [
                'documents' => $documents,
                'heurecorrection' => $heurecorrection,
                'info_messages' => $info_messages ]);
    }

    public static function writeDate($date, $type="long") {
        if(!$date) return null;
        $d = new \DateTime($date);
        $imois = $d->format('n');
        $ijour = $d->format('w');
        $annee = $d->format('Y');
        $jour = $d->format('j');
        $JOURS = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        $MOIS = ['', 'janvier', 'fevrier', 'mars', 'avril', 'mai', 'juin', 'juillet', 'aout', 'septembre', 'octobre', 'novembre', 'decembre'];
        if($type == "short")
            return $jour . ' '.substr($MOIS[$imois], 0, 3). ' ' . $annee;
        else
            return ucfirst($JOURS[$ijour]). ' ' . $jour . ' '.$MOIS[$imois]. ' ' . $annee;
    }

}
