<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    // MENAMPILKAN SEMUA BERITA
    public function index()
    {
        $articles = Article::with(['category', 'user'])
                    ->latest()
                    ->get();

        return view('admin.articles.index', compact('articles'));
    }

    // FORM TAMBAH BERITA
    public function create()
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {

            return redirect()
                    ->route('categories.create')
                    ->with(
                        'info',
                        'Silakan buat kategori terlebih dahulu sebelum menulis berita.'
                    );
        }

        return view('admin.articles.create', compact('categories'));
    }

    // SIMPAN BERITA
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:10|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
        ]);

        Article::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'content' => $request->content,
        ]);

        return redirect()
                ->route('articles.index')
                ->with('success', 'Berita berhasil ditambahkan!');
    }

    // FORM EDIT BERITA
    public function edit(Article $article)
    {
        $categories = Category::all();

        return view(
            'admin.articles.edit',
            compact('article', 'categories')
        );
    }

    // UPDATE BERITA
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|min:10|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
        ]);

        $article->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . $article->id,
            'content' => $request->content,
        ]);

        return redirect()
                ->route('articles.index')
                ->with('success', 'Berita berhasil diperbarui!');
    }

    // HAPUS BERITA
    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()
                ->route('articles.index')
                ->with('success', 'Berita berhasil dihapus!');
    }
}

