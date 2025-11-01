@php
    $p = $product ?? null;
@endphp

<form method="POST" action="{{ $action }}" style="display:grid;gap:12px;max-width:520px">
    @csrf
    @if(($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <label>
        Naam *
        <input type="text" name="Naam" value="{{ old('Naam', $p->Naam ?? '') }}" required>
        @error('Naam') <small style="color:#b00020">{{ $message }}</small> @enderror
    </label>

    <label>
        Barcode *
        <input type="text" name="Barcode" value="{{ old('Barcode', $p->Barcode ?? '') }}" required>
        @error('Barcode') <small style="color:#b00020">{{ $message }}</small> @enderror
    </label>

    <label style="display:flex;align-items:center;gap:.5rem">
        <input type="checkbox" name="IsActief" value="1" {{ old('IsActief', $p->IsActief ?? 1) ? 'checked' : '' }}>
        Actief
    </label>

    <label>
        Opmerking
        <input type="text" name="Opmerking" value="{{ old('Opmerking', $p->Opmerking ?? '') }}">
        @error('Opmerking') <small style="color:#b00020">{{ $message }}</small> @enderror
    </label>

    <div style="display:flex;gap:8px">
        <button type="submit">Opslaan</button>
        <a href="{{ route('products.index') }}" role="button" class="secondary">Annuleren</a>
    </div>
</form>