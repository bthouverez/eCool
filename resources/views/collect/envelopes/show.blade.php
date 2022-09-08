{{--@extends('Collecte.resources.views.layout')--}}
@extends('layouts.layout')

@section('title', 'Une envelope')

@section('main')

    <h1 class="text-center pt-8 text-8xl">{{ $envelope->title }}</h1>
    <h2 class="text-center pb-8 text-5xl">{{ $envelope->subtitle }}</h2>

    <div class="flex">
        <div class="flex flex-col items-stretch w-fit m-auto">
        @php($ii = 0)
        @if($envelope->blocs->count())
            @foreach($envelope->blocs as $bloc)
                @foreach($bloc->sentences as $sentence)
                    <p class="text-xl p-1">{{ $sentence->value }}</p>
                    @if($ii++ == intval($envelope->blocs->map->sentences->collapse()->count()/2))
                        </div>
                        <div class="flex  flex-col items-stretch w-fit m-auto">
                    @endif

                @endforeach
            @endforeach
        @else
            <p class="text-xl p-3">Aucune phrase ajoutée</p>
        @endif
        </div>
    </div>

@endsection
