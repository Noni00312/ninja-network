<x-layout>
    <h1>Current available ninjas</h1>
    <ul>
        @foreach($ninjas as $ninja)
        <li>
            <x-card href="{{ route('ninja.show', $ninja->id) }}" :highlight="$ninja['skill'] > 70">
                <h2>{{$ninja->name}}</h2>
            </x-card>
        </li>
        @endforeach
    </ul>

    {{ $ninjas->links() }}
</x-layout>
