@extends('layouts.app')

@section('content')
<h1 class="mb-5">Welcome to the Create Author Page</h1>
<div class="container mx-auto">

   <form action="{{ route('penulis.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label for="">Author Name</label>
        <input type="text" name="name_author" class="border w-full p-2 rounded" id="">
    </div>
    <div>
        <label for="">Umur</label>
        <input type="number" name="age" class="border w-full p-2 rounded" id="">
    </div>
    <div>
        <label for="">Alamat</label>
    <input type="text" name="alamat" class="border w-full p-2 rounded" id="">
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
        simpan
    </button>
    </form>
@endsection