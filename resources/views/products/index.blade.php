@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Products</h3>

        <a class="btn btn-primary my-3" href="{{ route('products.create') }}">
            <span class="fas fa-plus"></span>
            Add New
        </a>
    </div>
@endsection
