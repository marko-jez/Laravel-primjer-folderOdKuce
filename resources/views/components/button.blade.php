@props(['text' => 'Pošalji'])

<div>
  <h3>{{ $ikona }}</h3>
  <div>{{ $slot }}</div>
</div>

<input type="submit" value="{{ $text }}">