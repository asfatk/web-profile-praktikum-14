<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    // ======================================================
    // HALAMAN LIST BERITA ADMIN
    // ======================================================

    public function index()
    {
        // Eager loading relasi category, user.profile, dan tags
        $articles = Article::with([
            'category',
            'user.profile',
            'tags'
        ])->latest()->get();

        return view('admin.articles.index', compact('articles'));
    }

    // ======================================================
    // HALAMAN FORM TAMBAH BERITA
    // ======================================================

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view(
            'admin.articles.create',
            compact('categories', 'tags')
        );
    }

    // ======================================================
    // SIMPAN BERITA
    // ======================================================

    public function store(Request $request)
    {
        $request->validate([

            'title'       => 'required|string|max:255',

            'category_id' => 'required|exists:categories,id',

            'content'     => 'required|string',

            'image'       => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',

            'tags'        => 'nullable|array',

            'tags.*'      => 'exists:tags,id',

        ], [

            'image.required' => 'Gambar sampul berita wajib diunggah.',

            'image.image'    => 'Berkas harus berupa gambar.',

            'image.mimes'    => 'Format gambar harus jpeg, png, jpg, gif, atau webp.',

            'image.max'      => 'Ukuran gambar maksimal 2MB.',

        ]);

        // ==================================================
        // UPLOAD GAMBAR
        // ==================================================

        $imagePath = null;

        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')
                                 ->store('articles', 'public');

        }

        // ==================================================
        // SIMPAN ARTIKEL
        // ==================================================

        $article = Article::create([

            'user_id'     => Auth::id(),

            'category_id' => $request->category_id,

            'title'       => $request->title,

            'slug'        => Str::slug($request->title) . '-' . time(),

            'content'     => $request->content,

            'image'       => $imagePath,

        ]);

        // ==================================================
        // SIMPAN TAG
        // ==================================================

        if ($request->has('tags')) {

            $article->tags()->attach($request->tags);

        }

        return redirect()
            ->route('articles.index')
            ->with(
                'success',
                'Berita dengan gambar sampul berhasil dipublikasikan!'
            );
    }

    // ======================================================
    // DETAIL BERITA FRONTEND
    // ======================================================

    public function show($slug)
    {
        $article = Article::with([
            'category',
            'tags',
            'user.profile'
        ])->where('slug', $slug)->firstOrFail();

        return view('user.detail-berita', compact('article'));
    }

    // ======================================================
    // HALAMAN EDIT BERITA
    // ======================================================

    public function edit(Article $article)
    {
        $categories = Category::all();

        $tags = Tag::all();

        return view(
            'admin.articles.edit',
            compact('article', 'categories', 'tags')
        );
    }

    // ======================================================
    // UPDATE BERITA
    // ======================================================

    public function update(Request $request, Article $article)
    {
        $request->validate([

            'title'       => 'required|string|max:255',

            'category_id' => 'required|exists:categories,id',

            'content'     => 'required|string',

            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',

            'tags'        => 'nullable|array',

            'tags.*'      => 'exists:tags,id',

        ]);

        $imagePath = $article->image;

        // ==================================================
        // JIKA ADA GAMBAR BARU
        // ==================================================

        if ($request->hasFile('image')) {

            // Hapus gambar lama
            if ($article->image) {

                Storage::disk('public')->delete($article->image);

            }

            // Upload gambar baru
            $imagePath = $request->file('image')
                                 ->store('articles', 'public');

        }

        // ==================================================
        // UPDATE DATA ARTIKEL
        // ==================================================

        $article->update([

            'category_id' => $request->category_id,

            'title'       => $request->title,

            'slug'        => Str::slug($request->title) . '-' . $article->id,

            'content'     => $request->content,

            'image'       => $imagePath,

        ]);

        // ==================================================
        // UPDATE RELASI TAG
        // ==================================================

        $article->tags()->sync($request->tags ?? []);

        return redirect()
            ->route('articles.index')
            ->with(
                'success',
                'Berita berhasil diperbarui!'
            );
    }

    // ======================================================
    // HAPUS BERITA
    // ======================================================

    public function destroy(Article $article)
    {
        // ==================================================
        // HAPUS FILE GAMBAR
        // ==================================================

        if ($article->image) {

            Storage::disk('public')->delete($article->image);

        }

        // ==================================================
        // HAPUS RELASI TAG
        // ==================================================

        $article->tags()->detach();

        // ==================================================
        // HAPUS ARTIKEL
        // ==================================================

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with(
                'success',
                'Berita berhasil dihapus beserta file gambarnya!'
            );
    }
}