@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <h2> Mostrar Producto</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>{{ $product->id }}:</strong>
                <strong>{{ $product->name }}</strong>
                <p>{{ $product->description }}</p>
                <p>${{ $product->price }}</p>
                <p>{{ $product->stock }}</p>

            </div>
        </div>
    </div>
    <div class="pull-right mt-3">
        <a class="btn btn-primary" href="{{ route('products.index') }}"> Volver</a>
    </div>
@endsection