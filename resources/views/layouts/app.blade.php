<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $appName ?? 'OptimaSelf' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* Gaya Estetik Khusus */
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; color: #334155; }
        .bg-gradient-primary { background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%); }
        .text-gradient { background: linear-gradient(135deg, #4F46E5, #7C3AED); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        /* Gambar Background Carousel dari Unsplash */
        .hero-slide-1 { background: linear-gradient(rgba(30, 27, 75, 0.8), rgba(30, 27, 75, 0.7)), url('https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=1920&auto=format&fit=crop') center/cover; }
        .hero-slide-2 { background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1920&auto=format&fit=crop') center/cover; }

        /* Efek Kartu Fitur */
        .feature-card { border: none; border-radius: 20px; background: #ffffff; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }

        /* Tombol Modern */
        .btn-custom { border-radius: 50px; padding: 12px 35px; font-weight: 600; letter-spacing: 0.5px; transition: all 0.3s ease; border: none; background: #ffffff; color: #4F46E5; }
        .btn-custom:hover { transform: scale(1.05); background: #f8fafc; color: #7C3AED; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    @include('partials.navbar')

    <main style="min-height: 80vh;">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
