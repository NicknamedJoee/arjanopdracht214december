@extends('layout')
@section('title','Producten')
@section('content')
<h1>Producten</h1>

@if(session('ok'))
<article aria-busy="false">{{ session('ok') }}</article>
@endif

<p><a href="{{ route('products.create') }}">+ Nieuw product</a></p>

<table role="grid">
    <thead>
    <tr>
        <th>Naam</th>
        <th>Barcode</th>
        <th>Actief</th>
        <th>Opmerking</th>
        <th style="width:160px">Acties</th>
    </tr>
    </thead>
    <tbody>
    @foreach($products as $p)
        <tr>
            <td>{{ $p->Naam }}</td>
            <td>{{ $p->Barcode }}</td>
            <td>{{ $p->IsActief ? 'Ja' : 'Nee' }}</td>
            <td>{{ $p->Opmerking }}</td>
            <td>
                <a href="{{ route('products.edit',$p->Id) }}">Bewerken</a>
                <form method="POST" action="{{ route('products.destroy',$p->Id) }}" style="display:inline" onsubmit="return confirm('Verwijderen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Verwijderen</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $products->links() }}

<p><a href="{{ route('magazijn.index') }}">← Terug naar Magazijn</a></p>
@endsection