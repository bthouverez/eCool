@extends('layouts.layout')

@section('title', 'Les semaines')

@section('main')

    <h1 class="text-center py-8 text-8xl">@yield('title')</h1>

    <div class="flex justify-center text-3xl">

    @for($period = 0; $period < count($weeks); $period++)
        <div class="border border-solid border-gray-800 rounded m-4 p-4 text-center">
            <p class="pb-2 font-bold">Période {{ $period+1 }}</p>
            <hr class=" border-gray-800">
        <ul class="p-2">
            @for($ii = 0; $ii < $weeks[$period]; $ii++)
                @php($week_done = !in_array(0, App\Models\Collect\Bloc::where('period', $period+1)->where('week', $ii+1)->get()->map->is_stored->toArray()))
                <a href="/periode/{{ $period+1 }}/semaine/{{ $ii+1 }}"
                class="hover:text-purple-500
                {{ $week_done ? 'line-through' : '' }}">
                    <li class="p-2">Semaine {{ $ii+1 }}</li>
                </a>
            @endfor
        </ul>
        </div>
    @endfor
    </div>
    <p class="text-center">
        <a href="/envelopes">
            <button>Ouvrir les enveloppes</button>
        </a>
    </p>

@endsection
