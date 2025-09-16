<h1>Our First Page</h1>

<a href="{{ route('post') }}">Post Page</a>

<br><br>

{{ 5 * 2 }}

<br><br>

{{ "Hello, World" }}
<br><br>
{{ "<h1>Hello, World</h1>" }}
<br><br>
{!! "<h1>Hello, World</h1>" !!}
<br><br>
<!-- {!! "<script>alert('sumit')</script>" !!} -->

{{-- comment --}}

@php
    $user = 'Sythe'; 
    $names = ['a', 'b', 'c'];
@endphp
<br><br>
{{ $user }}
<br><br>

<ul>
    @foreach ($names as $name)
    @if ($loop->first)
        <li style="color: red;">{{ $loop->index }} : {{ $loop->index }} : {{ $name }} : {{ $loop->count }}</li>        
    @elseif($loop->last)
        <li style="color: green;">{{ $loop->index }} : {{ $loop->index }} : {{ $name }} : {{ $loop->count }}</li>        
    @else
        <li>{{ $loop->index }} : {{ $loop->index }} : {{ $name }} : {{ $loop->count }}</li>        
    @endif

    @endforeach
</ul>

<br><br>
@{{ $user }}

<ul>
    @foreach ($names as $name)
    @if ($loop->even)
        <li style="color: red;">{{ $loop->index }} : {{ $loop->index }} : {{ $name }} : {{ $loop->count }}</li>        
    @elseif($loop->odd)
        <li style="color: green;">{{ $loop->index }} : {{ $loop->index }} : {{ $name }} : {{ $loop->count }}</li>        
    @endif

    @endforeach
</ul>

{{-- @include, @section, @extend, @yield --}}
@php
    $fruits=['one'=>'apple','two'=>'mango','three'=>'orange']
@endphp
@include('pages.header', ['name' => 'Sythe','fruits' => $fruits])

<h1>Home Page</h1>

@include('pages.footer')

@includeIf('pages.content')

@includeWhen(false,'pages.data', ['name'=>'sythe'])
@includeUnless(true,'pages.data', ['name'=>'sythe'])
