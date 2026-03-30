@extends('layouts.app')

@section('content')
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active hero-slide-1 text-white text-center" style="height: 500px;">
                <div class="d-flex flex-column align-items-center justify-content-center h-100">
                    <span class="badge bg-light text-primary mb-3 px-3 py-2 rounded-pill shadow-sm">Platform #1 Produktivitas</span>
                    <h1 class="display-3 fw-bold mb-3">{{ $appName }}</h1>
                    <p class="lead fw-light w-50">{{ $tagline }}</p>
                    <a href="#fitur" class="btn btn-custom shadow mt-4">Jelajahi Fitur</a>
                </div>
            </div>
            <div class="carousel-item hero-slide-2 text-white text-center" style="height: 500px;">
                <div class="d-flex flex-column align-items-center justify-content-center h-100">
                    <h1 class="display-3 fw-bold mb-3">Wujudkan Mimpimu</h1>
                    <p class="lead fw-light w-50">Lacak setiap progres kecil hari ini untuk pencapaian besarmu di masa depan.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <section class="container mt-5 pt-4 text-center">
        <h2 class="fw-bold mb-3">Tentang <span class="text-gradient">{{ $appName }}</span></h2>
        <p class="text-secondary w-75 mx-auto fs-5 fw-light" style="line-height: 1.8;">
            {{ $description }}
        </p>
    </section>

    <section id="fitur" class="container mt-5 pt-4 pb-5">
        <h2 class="text-center fw-bold mb-5">Kenapa Memilih Kami?</h2>
        <div class="row g-4 justify-content-center">
            @foreach($features as $fitur)
                <div class="col-md-3">
                    <div class="card h-100 feature-card text-center p-4">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center">
                            <i class="bi bi-check-circle-fill text-gradient fs-1 mb-3"></i>
                            <h5 class="card-title fw-bold text-dark m-0">{{ $fitur }}</h5>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
