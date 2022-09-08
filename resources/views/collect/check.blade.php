@extends('layouts.layout')

@section('main')
    <table>
        <tr>
            <th>Période</th>
            <th>Semaine</th>
            <th>Bloc</th>
            <th>Phrase</th>

        </tr>
        @php($color='white')
        @php($lastbloc=-1)
        @php($lastweek=-1)
    @foreach($sentences as $sentence)
        @if($lastbloc != $sentence->bloc_id OR $lastweek != $sentence->week)
           {{ $color = $color == 'white' ? 'lightgrey' : 'white' }}
        @endif
        <tr style="background-color: {{ $color }}">
            <td>{{ $sentence->bloc->period }}</td>
            <td>{{ $sentence->bloc->week }}</td>
            <td>{{ $sentence->bloc->id }}</td>
            <td>{{ $sentence->value }}</td>
        </tr>
            @php($lastbloc = $sentence->bloc_id)
            @php($lastweek = $sentence->week)
    @endforeach
    </table>
@endsection
