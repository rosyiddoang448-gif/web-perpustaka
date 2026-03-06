@extends('layouts.app')

    @section('content')

    <div class="flex justify-center items-center min-h-[90vh]">

        <div class="w-full max-w-3xl bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

            <!-- Header -->
            <div class="bg-gray-700 px-8 py-6 border-b border-gray-600">
                <h2 class="text-2xl font-bold text-white text-center">
                    Create New Book
                </h2>
                <p class="text-gray-400 text-center text-sm mt-1">
                    Add a new book to your collection
                </p>
            </div>

            <div class="p-8">

                <!-- Error Message -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-600/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{route('books.store')}}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Title -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Book Title</label>
                        <input type="text" name="title"
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>

                    <!-- Synopsis -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Synopsis</label>
                        <textarea name="sinopsis" rows="3"
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                    </div>

                    <!-- Year -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Year Published</label>
                        <input type="number" name="tahun_terbit"
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>

                    <!-- Genre -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Genre</label>
                        <select name="genre_id"
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                            <option value="">-- Select Genre --</option>
                            @foreach ($genres as $item)
                                <option value="{{$item->id}}">{{$item->name_genre}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Author -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Author</label>
                        <select name="author_id"
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            <option value="">-- Select Author --</option>
                            @foreach ($authors as $key)
                                <option value="{{$key->id}}">{{$key->name_author}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Book Cover</label>
                        <input type="file" name="image" id="imageInput"
                            class="w-full bg-gray-900 border border-gray-700 text-gray-300 px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-blue-500 transition">

                        <img src=""
                            class="mt-4 w-40 rounded-lg shadow-lg hidden border border-gray-700"
                            id="previewImage">
                    </div>

                    <!-- Buttons -->
                    <div class="pt-6 border-t border-gray-700 flex justify-between">

                        <a href="{{route('books.index')}}"
                        class="bg-gray-600 hover:bg-gray-500 text-white px-6 py-3 rounded-xl transition">
                            Cancel
                        </a>

                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition">
                            Save Book
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- Image Preview Script -->
    <script>
        const imageInput = document.getElementById('imageInput');
        const previewImage = document.getElementById('previewImage');

        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewImage.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                previewImage.src = '';
                previewImage.classList.add('hidden');
            }
        });
    </script>

    @endsection