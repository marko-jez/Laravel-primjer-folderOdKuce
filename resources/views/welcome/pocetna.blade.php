@extends('layouts.app')

@section('title', 'početna stranica')

@section('content')
  <div>
    Dobrosdošli na početnu stranicu gdje isprobavamo Laravel layoute.
  </div>

  <hr> <br>

  <x-badge type="danger" text="UPOZORENJE" />
  <x-badge type="info" text="INFO" />
  <x-badge type="success" text="Uspješno je učitano" />

  <hr> <br>

  <x-card>
    <x-slot:title>Naslov kartice</x-slot:title>
    <x-slot:actions>
      <x-badge type="danger" text="UPOZORENJE" />
      <x-badge type="info" text="INFO" />
    </x-slot:actions>
    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolore eveniet molestiae ipsum aliquam officiis quidem vitae ducimus inventore doloribus rerum! Qui laudantium, repellendus animi voluptatum voluptate dignissimos laboriosam? Aspernatur dicta ducimus ullam, et architecto eum ut nihil explicabo debitis, necessitatibus, ab possimus nam error assumenda? Aliquid odio ex mollitia voluptas.</p>
  </x-card><br>

  <hr>
  <br><br>

  @forelse ($posts as $post)
      <p>{{$post->title}} - {{$post->content}}</p>
  @empty
      <p>Nema postova u bazi.</p>
  @endforelse 

@endsection  