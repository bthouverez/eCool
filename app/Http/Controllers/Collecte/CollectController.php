<?php

namespace App\Http\Controllers\Collecte;

use App\Http\Controllers\Controller;
use App\Models\Collect\Bloc;
use App\Models\Collect\Sentence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CollectController extends Controller
{
    public function weeks() {
//        $dataWeeks = DB::table('blocs')
//            ->select('period', 'week')
//            ->groupBy('period')
//            ->groupBy('week')
//            ->get()
//            ->map->week;
//        $reset = 1;
//        $weeks = [];
//        $week = [];
//        foreach($dataWeeks as $w) {
//            echo $w;
//            if($w < $reset) {
//                $reset = 1;
//                $weeks[] = $week;
//                $week = [];
//            }
//            $week[] = $w;
//        }
//        dd('lol');
        $weeks = [5, 5, 5, 5, 4];
        return view('collect.weeks', compact('weeks'));
    }

    public function blocs($period, $week)
    {
        $blocs = Bloc::where('period', $period)
            ->where('week', $week)
            ->get();
        return view('collect.blocs', compact('blocs'));
    }

    public function collect(Bloc $bloc)
    {
        return view('collect.collect', compact('bloc'));
    }

    public function storeCollect(Request $request, Bloc $bloc) {
        $bloc->is_stored = true;
        $bloc->envelope_id = intval($request->radioEnvelope);
        $bloc->save();
        return redirect('/periode/'.$bloc->period.'/semaine/'.$bloc->week);
    }

    public function check() {
        $sentences = Sentence::all();
        return view('collect.check', compact('sentences'));
    }

    public function generatedata() {
        $sentences = Sentence::all();
        $data = [];

        $cpt = 0;
        $currentBloc = 1;
        $lastweek = 0;
        foreach($sentences as $sentence) {

            if($currentBloc != $sentence->bloc or $lastweek != $sentence->week) {
                $currentBloc = $sentence->bloc;
                $cpt++;
            }

            $query = '$s = new Sentence();<br>';
            $query.= '$s->value = "'.$sentence->value.'";<br>';
            $query.= '$s->bloc = '.$cpt.';<br>';
            $query.= '$s->notion_id = '.$sentence->notion_id.';<br>';
            $query.= '$s->save();<br><br>';
            $data[] = $query;
            $lastweek = $sentence->week;

        }


//        $cpt = -1;
//        $ii = 0;
//        $lastweek = 0;
//        $days = [1,1,1,2,2,2,3,1,1,2,2,3,3,1,1,1,2,3,3,1,1,1,2,2,1,1,1,2,2,1,2,2,2,3,3,1,2,2,2,1,2,1,2,2,2,3,1,1,2,2,2,1,1,1,1,1,1,2,2,1,1,1,2,2,1,1,1,2,1,1,2,2,1,1,2,1,1,1,2,2,1,1,1,1,2,1,1,2,1,1,1,1];
//        foreach($sentences as $sentence) {
//            if($cpt != $sentence->bloc or $lastweek != $sentence->week) {
//                $cpt = $sentence->bloc;
//                $query = '$b = new Bloc();<br>';
//                $query.= '$b->period = "'.$sentence->period.'";<br>';
//                $query.= '$b->week = '.$sentence->week.';<br>';
//                $query.= '$b->day = '.$days[$ii++].';<br>';
//                $query.= '$b->save();<br><br>';
//                $data[] = $query;
//            }
//            $lastweek = $sentence->week;
//        }
        return  view('collect.generatedata', compact('data'));
    }
}
