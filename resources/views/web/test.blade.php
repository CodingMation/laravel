@php
    $name = 'Sythe';
    $fruits = ['Apple', 'Mongo', 'Orange']    
@endphp

<script>
    var user = {{ Js::from($name) }}
    console.log('Hello,', user);
    
    var data = @json($fruits);
    data.forEach(e => {
        console.log(e);
    });
</script>