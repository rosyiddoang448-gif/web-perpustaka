@extends('layouts.app')

    @section('content')

    <div class="space-y-8">

        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-blue-500">Books Management</h1>
                <p class="text-gray-500 text-sm mt-1">Manage and organize your book collection</p>
            </div>

            <a href="{{route('books.create')}}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300">
                + Add Book
            </a>

             @if(session('success'))
      <script>
        Swal.fire({
  title: "success",
  text: "{{ session('success') }}",
  icon: "success"
});
      </script>
        
    @endif
        </div>

        <!-- Table Card -->
        <div class="bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-gray-300">

                    <!-- Table Head -->
                    <thead class="bg-gray-700 text-gray-200 uppercase text-sm tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Cover</th>
                            <th class="px-6 py-4">Title</th>
                            <th class="px-6 py-4">Sinopsis</th>
                            <th class="px-6 py-4">Year</th>
                            <th class="px-10 py-2">Genre</th>
                            <th class="px-10 py-4">Author</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="divide-y divide-gray-700">
                        @foreach ($books as $book)
                        <tr class="hover:bg-gray-700 transition duration-200">

                            <td class="px-6 py-4">
                                {{ $no++ }}
                            </td>

                            <!-- Image -->
                            <td class="px-6 py-4">
                                <img src="{{ asset('storage/' . $book->image) }}"
                                    alt="{{ $book->title }}"
                                    class="w-16 h-20 object-cover rounded-lg shadow-md">
                            </td>

                            <td class="px-6 py-4 font-medium text-white">
                                {{ $book->title }}
                            </td>

                            <td class="px-6 py-4 text-gray-400 max-w-xs truncate">
                                {{ $book->sinopsis }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $book->tahun_terbit }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="bg-purple-600 text-white text-xs px-3 py-1 rounded-full">
                                    {{ $book->genre->name_genre }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                {{ $book->author->name_author }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-3">

                                    <a href="{{ route('books.detail', $book->id) }}"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                        Detail
                                    </a>

                                    <a href="{{route('books.edit', $book->id)}}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm transition">
                                        Edit
                                    </a>

                                    <form action="{{route('books.delete', $book->id)}}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this book?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <!-- Empty State -->
            @if($books->isEmpty())
            <div class="p-6 text-center text-gray-400">
                No books available.
            </div>
            @endif

        </div>

    </div>

    @endsection