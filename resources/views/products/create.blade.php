@extends('layout')
@section('title','Product toevoegen')
@section('content')
<h1>Product toevoegen</h1>

@include('products.partials._form', ['action' => route('products.store'), 'method' => 'POST'])

<p><a href="{{ route('products.index') }}">← Terug</a></p>
@endsection