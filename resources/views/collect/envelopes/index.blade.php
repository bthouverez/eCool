@extends('layouts.layout')

@section('title', 'Les enveloppes')

@section('main')

    <h1 class="text-center py-8 text-8xl">@yield('title')</h1>

    <div class="flex flex-wrap justify-center items-center text-3xl">

        @foreach($envelopes as $envelope)
            <a href="/envelopes/{{ $envelope->id }}">
                <div class="envelope"  style="background-color: {{ $envelope->notion->color }}; height: 150px;" >
                    <h2 class="text-3xl">{{ $envelope->title }}</h2>
                    <p class="text-xl">{{ $envelope->subtitle }}</p>
                </div>
            </a>
        @endforeach
    </div>

@endsection
