@extends('layout')
@section('title','Overzicht Allergenen')
@section('content')
<h2>Overzicht Allergenen</h2>
<p>
    <span class="pill">Naam Product: {{ $product->Naam }}</span>
    <span class="pill">Barcode: {{ $product->Barcode }}</span>
</p>
<table>
    <thead><tr><th>Naam</th><th>Omschrijving</th></tr></thead>
    <tbody>
    @foreach($rows as $r)
        <tr><td>{{ $r->Naam }}</td><td>{{ $r->Omschrijving }}</td></tr>
    @endforeach
    </tbody>
</table>
<p><a href="{{ route('magazijn.index') }}">← Terug</a></p>
@endsection