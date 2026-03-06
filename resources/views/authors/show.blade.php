@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">

                <!-- Header -->
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h2 class="mb-0">
                        Detail Penulis
                    </h2>
                </div>

                <!-- Body -->
                <div class="card-body">

                    <!-- Nama & Umur -->
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">
                            {{ $penulis->name_author }}
                        </h3>

                        <span class="badge bg-success fs-6">
                            Umur : {{ $penulis->age }} Tahun
                        </span>
                    </div>

                    <hr>

                    <!-- Detail Data -->
                    <div class="mt-4">

                        <div class="mb-3">
                            <h5 class="text-muted">Alamat</h5>
                            <p class="fs-5">
                                {{ $penulis->address }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <h5 class="text-muted">Dibuat Pada</h5>
                            <p class="fs-5">
                                {{ $penulis->created_at->format('d F Y') }}
                            </p>
                        </div>

                    </div>

                    <!-- Button -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('penulis.index') }}" 
                           class="btn btn-secondary px-4">
                            Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection