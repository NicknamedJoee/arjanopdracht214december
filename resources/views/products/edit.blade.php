@extends('layout')
@section('title','Product bewerken')
@section('content')
<h1>Product bewerken</h1>

@include('products.partials._form', [
    'action' => route('products.update',$product->Id),
    'method' => 'PUT',
    'product' => $product
])

<p><a href="{{ route('products.index') }}">← Terug</a></p>
@endsection