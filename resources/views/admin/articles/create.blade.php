@extends('admin.layouts.app')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800 fw-bold">
        Tulis Berita
    </h1>

    <a href="{{ route('articles.index') }}"
       class="btn btn-secondary btn-sm shadow-sm rounded-pill">

        <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i>

        Kembali

    </a>

</div>

<div class="card shadow-lg border-0 rounded-4 mb-4">

    <div class="card-header py-3 bg-primary text-white rounded-top">

        <h6 class="m-0 font-weight-bold">

            <i class="fas fa-pencil-alt mr-2"></i>

            Form Pembuatan Berita Baru

        </h6>

    </div>

    <div class="card-body p-4">

        {{-- ALERT ERROR VALIDASI --}}
        @if ($errors->any())

        <div class="alert alert-danger shadow-sm">

            <strong>
                Upss! Ada data yang belum benar 😭
            </strong>

            <ul class="mb-0 mt-2">

                @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif

        {{-- PENTING: enctype wajib untuk upload gambar --}}
        <form action="{{ route('articles.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                {{-- INPUT JUDUL --}}
                <div class="col-md-8">

                    <div class="form-group">

                        <label for="title"
                               class="font-weight-bold text-dark">

                            Judul Berita

                        </label>

                        <input
                            type="text"
                            class="form-control form-control-lg @error('title') is-invalid @enderror"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Masukkan judul berita utama"
                            required
                            autofocus
                        >

                        <small class="text-muted">
                            Minimal 10 karakter 😎
                        </small>

                        @error('title')

                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>

                </div>

                {{-- SELECT KATEGORI --}}
                <div class="col-md-4">

                    <div class="form-group">

                        <label for="category_id"
                               class="font-weight-bold text-dark">

                            Kategori Berita

                        </label>

                        <select
                            class="form-control form-control-lg @error('category_id') is-invalid @enderror"
                            id="category_id"
                            name="category_id"
                            required
                        >

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                            >

                                {{ $category->name }}

                            </option>

                            @endforeach

                        </select>

                        @error('category_id')

                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>

                </div>

            </div>

            {{-- UPLOAD GAMBAR --}}
            <div class="form-group">

                <label for="image"
                       class="font-weight-bold text-dark">

                    Gambar Sampul Berita

                </label>

                <input
                    type="file"
                    class="form-control-file @error('image') is-invalid @enderror"
                    id="image"
                    name="image"
                    required
                >

                <small class="text-muted">
                    Format: JPG, PNG, JPEG, WEBP. Maksimal 2MB.
                </small>

                @error('image')

                <div class="text-danger mt-2">
                    {{ $message }}
                </div>

                @enderror

            </div>

            {{-- CHECKBOX TAG --}}
            <div class="form-group">

                <label class="font-weight-bold text-dark d-block">

                    Pilih Tag / Label Berita

                </label>

                <div class="row px-3">

                    @forelse($tags as $tag)

                    <div class="custom-control custom-checkbox mr-4 mb-2">

                        <input
                            type="checkbox"
                            class="custom-control-input"
                            id="tag-{{ $tag->id }}"
                            name="tags[]"
                            value="{{ $tag->id }}"
                            {{ is_array(old('tags')) && in_array($tag->id, old('tags')) ? 'checked' : '' }}
                        >

                        <label class="custom-control-label text-dark"
                               for="tag-{{ $tag->id }}">

                            {{ $tag->name }}

                        </label>

                    </div>

                    @empty

                    <span class="text-muted small">

                        Belum ada tag tersedia.
                        Silakan
                        <a href="{{ route('tags.create') }}">
                            buat tag baru
                        </a>

                    </span>

                    @endforelse

                </div>

            </div>

            {{-- CONTENT --}}
            <div class="form-group">

                <label for="content"
                       class="font-weight-bold text-dark">

                    Isi Berita Lengkap

                </label>

                <textarea
                    class="form-control @error('content') is-invalid @enderror"
                    id="content"
                    name="content"
                    rows="10"
                    placeholder="Tuliskan berita secara mendalam..."
                    required
                >{{ old('content') }}</textarea>

                @error('content')

                <div class="text-danger mt-2">
                    {{ $message }}
                </div>

                @enderror

            </div>

            <hr>

            {{-- BUTTON --}}
            <div class="form-group mb-0">

                <button
                    type="submit"
                    class="btn btn-primary shadow-sm rounded-pill px-4"
                >

                    <i class="fas fa-save mr-1"></i>

                    Simpan dan Publikasikan

                </button>

                <a href="{{ route('articles.index') }}"
                   class="btn btn-secondary shadow-sm rounded-pill px-4">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection