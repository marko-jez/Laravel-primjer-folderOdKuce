@props(['name', 'photo'])

<div>
  <img src="{{$photo}}" alt="X">
  <h2>{{ $name }}</h2>
  <p>{{ $bio }}</p>
  <footer>{{ $footer }}</footer>
</div>