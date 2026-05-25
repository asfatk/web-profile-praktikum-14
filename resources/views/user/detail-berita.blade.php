<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>{{ $article->title }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    {{-- CARD DETAIL --}}
    <div class="card shadow border-0">

        <div class="card-body p-4">

            {{-- JUDUL --}}
            <h1 class="font-weight-bold text-dark mb-3">

                {{ $article->title }}

            </h1>

            {{-- INFO --}}
            <div class="mb-4 text-muted">

                <span class="mr-3">

                    <i class="fas fa-user"></i>

                    {{ $article->user->name }}

                </span>

                <span class="mr-3">

                    <i class="fas fa-folder"></i>

                    {{ $article->category->name }}

                </span>

                <span>

                    <i class="far fa-calendar-alt"></i>

                    {{ $article->created_at->format('d M Y') }}

                </span>

            </div>

            {{-- GAMBAR --}}
            @if($article->image)

            <img
                src="{{ asset('storage/' . $article->image) }}"
                class="img-fluid rounded shadow-sm mb-4"
                alt="Thumbnail"
            >

            @endif

            {{-- TAG --}}
            <div class="mb-4">

                @forelse($article->tags as $tag)

                <span class="badge badge-primary px-3 py-2 mr-2">

                    #{{ $tag->name }}

                </span>

                @empty

                <span class="text-muted">

                    Tidak ada tag

                </span>

                @endforelse

            </div>

            {{-- ISI --}}
            <div class="text-dark"
                 style="line-height: 1.9; font-size: 17px;">

                {!! nl2br(e($article->content)) !!}

            </div>

            <hr class="my-5">

            {{-- PROFIL PENULIS --}}
            <div class="card bg-light border-0 shadow-sm">

                <div class="card-body">

                    <h4 class="font-weight-bold mb-3">

                        <i class="fas fa-user-circle mr-2"></i>

                        Profil Penulis

                    </h4>

                    <p class="mb-2">

                        <strong>Nama:</strong>

                        {{ $article->user->name }}

                    </p>

                    <p class="mb-2">

                        <strong>Nomor Telepon:</strong>

                        {{ $article->user->profile->phone ?? '-' }}

                    </p>

                    <p class="mb-0">

                        <strong>Biografi:</strong><br>

                        {{ $article->user->profile->bio ?? 'Belum ada biografi.' }}

                    </p>

                </div>

            </div>

            {{-- BUTTON --}}
            <div class="mt-4">

                <a href="/beranda"
                   class="btn btn-secondary">

                    <i class="fas fa-arrow-left mr-1"></i>

                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

</body>

</html>