@extends('layouts.container')

@section('title', 'Vjezba 3')

@section('content')

<x-profile-card name="Ana Kovač" photo="C:\Users\marko\Downloads\4874907.png">
  <x-slot:bio>Voditeljica tima, stručnjakinja za Laravel</x-slot:bio>
  <x-slot:footer>Član od 2020.</x-slot:footer>
</x-profile-card>

@endsection