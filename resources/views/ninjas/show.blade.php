<x-layout>
    <h2 class="text-red-500">{{$ninja->name}}</h2>
    <div class="bg-gray-800 p-4 rounded">
        <p><strong>Skill level: </strong>{{$ninja->skill}}</p>
        <p><strong>About me</strong></p>
        <p>{{$ninja->bio}}</p>
    </div>
    <h2 class="text-red-500">Dojo</h2>
    <div class="bg-gray-900 p-4 rounded">
        <p><strong>Name: </strong>{{$dojo->name}}</p>
        <p><strong>Location: </strong>{{ $dojo->location }}</p>
        <p>{{$dojo->description}}</p>
    </div>

    <form action="{{ route('ninja.destroy', $ninja->id) }}" method="post">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn bg-red-500 text-white rounded cursor-pointer mt-2">
            Delete ninja
        </button>
    </form>
</x-layout>
