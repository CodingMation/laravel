<h1>Users Page</h1>

{{-- <h3>Hello, {{ $user }}</h3>

{{ !empty($city) ? $city : 'No city' }} --}}
{{-- {!! $city !!} --}}

@foreach ($user as $id => $u)
    <h3>{{$id}} | {{ $u['name'] }} | {{ $u['city'] }} | 
        <a href="{{ route('view.user', $id) }}">View</a>
    </h3>
@endforeach