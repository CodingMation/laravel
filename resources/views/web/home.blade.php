@extends('web.layout.layout')

@section('title')
    Home
@endsection

@section('content')
    <h1>Home Page</h1>
    <p>
        <strong>Messsage: </strong>
        @verbatim
        {{ message }}
        @endverbatim
    </p>
    <p>
        Lorem ipsum dolor sit amet consectetur, adipisicing elit.
        saepe optio est dolore nobis blanditiis ratione magnam eligendi!
        Odit repellat nesciunt magnam enim ducimus aspernatur quidem asperiores assumenda.
        Voluptatum omnis tenetur odio repellat porro.
        Lorem ipsum dolor sit amet consectetur, adipisicing elit.
        Voluptatum quibusdam rem distinctio dicta vitae dolores,
        saepe optio est dolore nobis blanditiis ratione magnam eligendi!
        Odit repellat nesciunt magnam enim ducimus aspernatur quidem asperiores assumenda.
        Voluptatum omnis tenetur odio repellat porro.
        Lorem ipsum dolor sit amet consectetur, adipisicing elit.
        Voluptatum quibusdam rem distinctio dicta vitae dolores,
        saepe optio est dolore nobis blanditiis ratione magnam eligendi!
        Odit repellat nesciunt magnam enim ducimus aspernatur quidem asperiores assumenda.
        Voluptatum omnis tenetur odio repellat porro.
    </p>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('/css/bootstrap.css') }}">
    
@endpush

@prepend('style')
    <style>
        main article{
            background-color: rgb(151, 59, 59);
        }
    </style>
@endprepend

@push('scripts')
    <script>
        var message = 'Hello world'
    </script>
@endpush