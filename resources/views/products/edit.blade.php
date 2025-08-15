@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Products</h3>

        <div class="row">
            <div class="col-md-6">
                <div class="card card-body">
                    <form action="{{ route('products.update', $product->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" value="{{ $product->name }}" class="form-control">

                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="images">Images</label>
                            <input type="file" id="images" name="images" class="form-control mb-1">

                            <img src="{{ asset('storage/images/' . $product->images) }}"
                                alt="" width="100">

                            @error('images')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="stock">Stock</label>
                            <input type="number" name="stock" value="{{ $product->stock }}" class="form-control">

                            @error('stock')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="unit">Unit</label>
                            <input type="text" name="unit" class="form-control" value="{{ $product->unit }}" placeholder="ex: pcs, kg, ons">

                            @error('unit')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="price">Price</label>
                            <input type="number" name="price" value="{{ $product->price }}" class="form-control currency">

                            @error('price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="discount">Discount</label>
                            <input type="number" name="discount" value="{{ $product->discount }}" class="form-control currency">

                            @error('discount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="description">Description</label>
                            <textarea name="description" class="form-control">{{ $product->description }}</textarea>

                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
