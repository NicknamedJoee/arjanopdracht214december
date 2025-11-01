@extends('layout')
@section('title','Levering Informatie')
@section('content')
<h2>Levering Informatie</h2>

<p>
    <span class="pill">Naam leverancier: {{ $header?->Naam ?? '-' }}</span>
    <span class="pill">Contactpersoon: {{ $header?->ContactPersoon ?? '-' }}</span>
    <span class="pill">Leveranciernummer: {{ $header?->LeverancierNummer ?? '-' }}</span>
    <span class="pill">Mobiel: {{ $header?->Mobiel ?? '-' }}</span>
</p>

<table>
    <thead>
        <tr>
            <th>Datum laatste levering</th>
            <th>Leverancier</th>
            <th>Datum eerstvolgende levering</th>
        </tr>
    </thead>
    <tbody>
        @foreach($leveringen as $l)
            <tr>
                <td>{{ \Carbon\Carbon::parse($l->DatumLevering)->format('d-m-Y') }}</td>
                <td>{{ $l->Naam ?? '-' }}</td>
                <td>{{ $l->DatumEerstVolgendeLevering ? \Carbon\Carbon::parse($l->DatumEerstVolgendeLevering)->format('d-m-Y') : '—' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection