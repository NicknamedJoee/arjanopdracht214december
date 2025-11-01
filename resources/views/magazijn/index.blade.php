@extends('layout')
@section('title','Overzicht Magazijn Jamin')
@section('content')
<h1>Overzicht Magazijn Jamin</h1>

<table role="grid">
    <thead>
    <tr>
        <th>Barcode</th>
        <th>Naam</th>
        <th>Verpakkings-eenheid (kg)</th>
        <th>Aantal aanwezig</th>
        <th>Allergenen Info</th>
        <th>Leverantie Info</th>
    </tr>
    </thead>
    <tbody>
    @foreach($producten as $p)
        <tr>
            <td>{{ $p->Barcode }}</td>
            <td>{{ $p->Naam }}</td>
            <td>{{ number_format($p->magazijn->VerpakkingsEenheid ?? 0, 2) }}</td>
            <td>{{ $p->magazijn->AantalAanwezig ?? '—' }}</td>
            <td>
                <a class="icon" href="{{ route('allergenen.show',$p->Id) }}" title="Allergenen">
                    ❌
                </a>
            </td>
            <td>
                <a class="icon" href="{{ route('leveringen.show',$p->Id) }}" title="Levering Informatie">
                    ❓
                </a>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection