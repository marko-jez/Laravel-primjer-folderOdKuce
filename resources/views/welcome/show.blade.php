
<div>
    <h1>Bok svima</h1>
    <p>Moj nadraži hobi je: <strong>{{$hobi}}</strong></p>
    <p>A moje nadraže voće je: <strong>{{$voce}}</strong></p>
</div>

@include('error')

<ul>
    @foreach ($niz as $prijatelj)
        <li>{{ $prijatelj }}
            @if ($loop->last)
                (posljednji u nizu)
            @endif
            @if ($loop->first)
                (prvi u nizu)
            @endif
        </li>
    @endforeach
</ul>
