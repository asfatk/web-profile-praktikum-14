@php
use Illuminate\Support\Str;
@endphp

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>Muslimah Youth Community</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet">

<style>

body {
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(to right, #fde2f3, #e5d4ff, #d4e4ff);
}

/* Navbar */
.navbar {
  background: linear-gradient(to right, #f8a5c2, #c084fc, #7dafff);
}

/* Hero */
.hero {
  height: 80vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
  background:
      linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
      url('https://source.unsplash.com/1600x800/?muslimah')
      center/cover;
}

.section-title {
  font-weight: bold;
  margin-bottom: 20px;
}

/* Card */
.card {
  border: none;
  border-radius: 20px;
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Button */
.btn-custom {
  background: linear-gradient(to right, #f8a5c2, #c084fc, #7dafff);
  color: white;
  border: none;
}

/* Footer */
footer {
  background: linear-gradient(to right, #f8a5c2, #c084fc, #7dafff);
  color: white;
  padding: 25px;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">

  <div class="container">

    <a class="navbar-brand fw-bold" href="#">
      MY Community
    </a>

    <button class="navbar-toggler"
            data-bs-toggle="collapse"
            data-bs-target="#menu">

      <span class="navbar-toggler-icon"></span>

    </button>

    <div class="collapse navbar-collapse"
         id="menu">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active"
             href="{{ url('/beranda') }}">
             Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="{{ url('/tentang') }}">
             Tentang
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="#visi">
             Visi Misi
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="#berita">
             Berita
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="{{ url('/event') }}">
             Event
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="{{ url('/galeri') }}">
             Galeri
          </a>
        </li>

      </ul>

    </div>

  </div>

</nav>

<!-- HERO -->
<section class="hero">

  <div>

    <h1>
      Muslimah Youth Community
    </h1>

    <p>
      Inspirasi • Ukhuwah • Kreativitas
    </p>

    <a href="#berita"
       class="btn btn-custom mt-3">

      Lihat Berita

    </a>

  </div>

</section>

<!-- TENTANG -->
<section id="tentang"
         class="container my-5 text-center">

  <h2 class="section-title">
    Tentang Kami
  </h2>

  <p>

    Muslimah Youth Community adalah wadah bagi muslimah muda
    untuk berkembang, berbagi inspirasi, serta memperkuat
    ukhuwah dalam lingkungan yang positif dan penuh semangat.

  </p>

</section>

<!-- VISI MISI -->
<section id="visi"
         class="container my-5">

  <h2 class="section-title text-center">
    Visi & Misi
  </h2>

  <div class="row text-center">

    <div class="col-md-6">

      <div class="card p-4 shadow-sm">

        <h5>
          Visi
        </h5>

        <p>
          Menjadi komunitas muslimah muda yang inspiratif,
          berilmu, dan berakhlak mulia.
        </p>

      </div>

    </div>

    <div class="col-md-6">

      <div class="card p-4 shadow-sm">

        <h5>
          Misi
        </h5>

        <p>
          Mengadakan kajian, kegiatan sosial,
          dan event kreatif untuk pengembangan diri muslimah.
        </p>

      </div>

    </div>

  </div>

</section>

<!-- BERITA -->
<section id="berita"
         class="container my-5">

  <h2 class="section-title text-center">
    Berita Terbaru
  </h2>

  <div class="row">

    @forelse($articles as $article)

    <div class="col-md-4">

      <div class="card shadow-sm mb-4 h-100">

        {{-- GAMBAR --}}
        @if($article->image)

        <img
          src="{{ asset('storage/' . $article->image) }}"
          class="card-img-top"
          style="height:220px; object-fit:cover;"
          alt="Thumbnail"
        >

        @endif

        <div class="card-body d-flex flex-column">

          {{-- JUDUL --}}
          <h5 class="fw-bold">

            {{ $article->title }}

          </h5>

          {{-- KATEGORI --}}
          <span class="badge bg-primary mb-2">

            {{ $article->category->name }}

          </span>

          {{-- ISI SINGKAT --}}
          <p class="text-muted">

            {{ Str::limit($article->content, 100) }}

          </p>

          {{-- TAG --}}
          <div class="mb-3">

            @foreach($article->tags as $tag)

            <span class="badge bg-light text-dark border">

              #{{ $tag->name }}

            </span>

            @endforeach

          </div>

          {{-- BUTTON DETAIL --}}
          <a href="{{ route('articles.show', $article->slug) }}"
             class="btn btn-custom mt-auto">

            Baca Selengkapnya

          </a>

        </div>

      </div>

    </div>

    @empty

    <div class="col-12 text-center">

      <div class="alert alert-secondary">

        Belum ada berita tersedia.

      </div>

    </div>

    @endforelse

  </div>

</section>

<!-- EVENT -->
<section id="event"
         class="container my-5 text-center">

  <h2 class="section-title">
    Upcoming Event
  </h2>

  <p>
    ✨ Workshop Muslimah Kreatif - Mei 2026
  </p>

  <p>
    ✨ Kajian Akbar - Juni 2026
  </p>

</section>

<!-- GALERI -->
<section id="galeri"
         class="container my-5">

  <h2 class="section-title text-center">
    Galeri
  </h2>

  <div class="row">

    <div class="col-md-4">
      <img src="https://source.unsplash.com/400x300/?muslim-women"
           class="img-fluid rounded mb-3">
    </div>

    <div class="col-md-4">
      <img src="https://source.unsplash.com/400x300/?hijab-girl"
           class="img-fluid rounded mb-3">
    </div>

    <div class="col-md-4">
      <img src="https://source.unsplash.com/400x300/?islamic"
           class="img-fluid rounded mb-3">
    </div>

  </div>

</section>

<!-- FOOTER -->
<footer class="text-center">

  <p>
    © 2026 Muslimah Youth Community
  </p>

  <p>
    Instagram | Email | Contact
  </p>

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>