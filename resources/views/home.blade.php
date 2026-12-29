@extends('master')

@section('title')
Home Page
@endsection

@section('body')
    <section class="py-5 bg-dark-subtle">
        <div class="container">
            <div class="row">
                @foreach($products as $product)
                <div class="col-md-4 col-sm-6">
                    <div class="card">
                        <img src="{{ asset($product['image']) }}" height="300" alt=""/>
                        <div class="card-body">
                            <h3>{{ $product['name'] }}</h3>
                            <p>Tk. {{ $product['price'] }} </p>
                            <a href="" class="btn btn-success">Read More</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection