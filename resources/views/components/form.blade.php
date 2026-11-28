@props(['route', 'method' => 'POST'])

@php($httpMethod = strtoupper($method))

<form action="{{ $route }}" method="{{ $httpMethod === 'GET' ? 'GET' : 'POST' }}" {{ $attributes }} class="space-y-4">
    @unless ($httpMethod === 'GET')
        @csrf
    @endunless

    @if (! in_array($httpMethod, ['GET', 'POST'], true))
        @method($httpMethod)
    @endif

    {{ $slot }}
</form>
