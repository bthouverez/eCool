@extends('layouts.layout')

@section('title', 'Les blocs')

@section('main')

    <div class="text-center text-3xl py-10">
        @foreach($bloc->sentences as $sentence)
            <p class="py-2">{{ $sentence->value }}</p>
        @endforeach
    </div>

        {{--            TODO REDO WITH ENVELOPE --}}
        <form action="/collect/{{ $bloc->id }}" method="post">
            <div class="flex flex-wrap justify-center">
            @csrf
            @foreach($bloc->sentences->first()->notion->envelopes as $envelope)
                    <label for="{{ $envelope->id }}" style="background-color: {{ $envelope->notion->color }}" class="envelope" >
                        <h2 class="text-3xl">{{ $envelope->title }}</h2>
                        <p class="text-xl">{{ $envelope->subtitle }}</p>
                    </label>
                    <input type="radio" name="radioEnvelope" class="hidden" id="{{ $envelope->id }}" value="{{ $envelope->id }}">
                @endforeach
            </div>
            <p class="text-center">
                <button
                    class="hidden">
                    Mettre dans l'enveloppe
                </button>
            </p>
        </form>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $('label').click(function (event) {
            $('label').css('background-color', '{{ $bloc->sentences->first()->notion->color }}')
            $(this).css('background-color', 'lightgreen')
            $('button').removeClass('hidden')
        })
    </script>
@endsection
