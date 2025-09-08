@extends('layouts.container')

@section('title', 'Vjezba broj 1')

@section('content')
    <div>
        Dobrodošli na ovu stranicu gdje vjezbam zadatak
    </div>

    <hr> <br>

    <x-button text="Pošalji podatke">
        <x-slot:ikona>Mjesto za slanje podataka</x-slot:ikona>
        <p>Ovo je glavni sadržaj</p>
    </x-button>
    <hr> <br>

    @if($broj > 10)
        <p>Broj je veći od 10</p>
    @elseif ($broj === 5)
        <p>Broj je točno 5</p>
    @else 
        <p>Broj je manji od 10</p>
    @endif

    @empty($poruka)
        <p>Poruka je prazna</p>
    @endempty

    @isset($ime)
       <p>Ime {{$ime}} postoji i definirano je</p> 
    @endisset
    <br>

    <ul>
        @foreach ($filmovi as $film)
            <li>{{$loop->iteration}}. {{$film}}</li>
        @endforeach
    </ul> <br>
    
    @forelse ($komentari as $komentar)
       <p>{{$komentar}}</p> 
    @empty
        <p>Nema komentara</p>
    @endforelse 
    <br><hr><br>

    @include('components.error-message', ['message' => 'Došlo je do pogreške'])

@endsection
