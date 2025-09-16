<h1>Header</h1>
<p>{{ $name }}</p>
{{-- @foreach ($fruits as $key => $value)
    <h2>{{$key}} : {{ $value }}</h2>
@endforeach --}}

@forelse ($fruits as $key => $value)
    <h2>{{$key}} : {{ $value }}</h2>
@empty
    <p>No Data Found</p>
@endforelse