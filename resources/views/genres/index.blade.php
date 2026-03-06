@extends('layouts.app')

@section('content')
    <h1 class="mb-8">Welcome to Genres</h1>
    <a href="{{ route('genre.create') }}" class="py-4 px-8 bg-blue-500 text-white">Add genre</a>
    @if (session('berhasil'))
        <script>
            Swal.fire({
            title: "Success!",
            text: "{{ session('berhasil') }}",
            icon: "success"
            });
        </script>

    @endif
    <table class="min-w-full border border-blue-500 rounded-lg overflow-hidden mt-8">
        <thead>
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama genre</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Action</th>
                </tr>
        </thead>
        <tbody class="divide-y divide-gray-500">
             @foreach ($genres as $item)
                <tr class="hover:bg-gray-400">
                   
                    <td class="px-6 py-4 text-sm">{{ $no++ }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->name_genre}}</td>
                    <td class="px-6 py-4 text-sm">
                    <a href="{{ route('genre.edit', $item->id )}}">Edit</a> 
                    <form action="{{route('genre.destroy', $item->id)}}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus genre ini?')"
                         class="px-4 py-2 text-sm text-red-500 cursor-pointer">Delete</button>
                        </button>
                    </form>
                    </td>
    
                </tr>
                 @endforeach
        </tbody>
    </table>
@endsection