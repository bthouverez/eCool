@extends('layouts.layout')

@section('title', 'Les blocs')

@section('main')

    <h1 class="text-center py-8 text-5xl">
        Période {{ $blocs->first()->period }} -
        Semaine {{ $blocs->first()->week }}
    </h1>

    <div class="flex justify-center items-center text-3xl">
        <a href="/semaines"><button>Retour</button></a>
        @foreach($blocs as $ii => $bloc)
            <a href="/blocs/{{ $bloc->id }}"
               class="hover:text-purple-500">
                <div class="border border-solid border-gray-800 hover:border-purple-500 rounded m-4 p-4 text-center
                {{ $bloc->is_stored ? 'line-through' : '' }}"
{{--                     TODO CHANGE WITH ENVELOPE ?--}}
                style="background-color: {{ $bloc->sentences->first()->notion->color }};">
                    <p class="font-bold">Bloc {{ $ii+1 }}</p>
                </div>
            </a>
        @endforeach
    </div>

@endsection
