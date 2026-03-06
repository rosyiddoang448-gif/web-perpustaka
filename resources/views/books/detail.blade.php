@extends('layouts.app')

    @section('content')
    <div class="min-h-screen bg-gray-900 text-gray-200 py-10">
        <div class="max-w-4xl mx-auto px-6">

            <!-- Card Container -->
            <div class="bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

                <!-- Image Section -->
                <div class="w-full h-96 bg-gray-700 flex items-center justify-center">
                    <img src="{{ asset('storage/' . $detail->image) }}"
                        alt="{{ $detail->title }}"
                        class="h-full object-cover">
                </div>

                <!-- Content Section -->
                <div class="p-8 space-y-6">

                    <!-- Title -->
                    <h1 class="text-3xl font-bold text-white border-b border-gray-700 pb-4">
                        {{ $detail->title }}
                    </h1>

                    <!-- Sinopsis -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-300 mb-2">Sinopsis</h2>
                        <p class="text-gray-400 leading-relaxed">
                            {{ $detail->sinopsis }}
                        </p>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid md:grid-cols-2 gap-6 pt-4 border-t border-gray-700">

                        <div>
                            <h3 class="text-gray-400 text-sm">Tahun Terbit</h3>
                            <p class="text-lg font-medium text-white">
                                {{ $detail->tahun_terbit }}
                            </p>
                        </div>

                        <div>
                            <h3 class="text-gray-400 text-sm">Genre</h3>
                            <p class="text-lg font-medium text-white">
                                {{ $detail->genre->name_genre }}
                            </p>
                        </div>

                    </div>

                    <!-- Author Section -->
                    <div class="pt-6 border-t border-gray-700">
                        <h2 class="text-xl font-semibold text-gray-300 mb-4">Author Information</h2>

                        <div class="space-y-2">
                            <p><span class="text-gray-400">Name:</span> <span class="text-white font-medium">{{ $detail->author->name_author }}</span></p>
                            <p><span class="text-gray-400">Age:</span> <span class="text-white font-medium">{{ $detail->author->age }}</span></p>
                            <p><span class="text-gray-400">Alamat:</span> <span class="text-white font-medium">{{ $detail->author->alamat }}</span></p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
    @endsection