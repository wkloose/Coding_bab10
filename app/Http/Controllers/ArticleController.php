<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Menampilkan daftar semua artikel.
     * Operasi Read: Dapat dilakukan siapa saja[cite: 58].
     */
    public function index()
    {
        // Mengambil semua data dari Model [cite: 38]
        $articles = Article::latest()->get();
        
        // Mengirim data ke View untuk di-generate menjadi HTML [cite: 38]
        return view('articles.index', compact('articles'));
    }

    /**
     * Menampilkan form untuk membuat artikel baru.
     * Hanya untuk pengguna yang sudah login[cite: 59].
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Menyimpan artikel baru ke database.
     * Berisi control logic untuk validasi dan pemanggilan model[cite: 35, 38].
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        // Meminta Model untuk melakukan operasi "add user/data" [cite: 35]
        Article::create($request->all());

        return redirect()->route('articles.index')
                         ->with('success', 'Artikel berhasil dibuat.');
    }

    /**
     * Menampilkan detail satu artikel.
     * Operasi Read: Dapat dilakukan siapa saja[cite: 58].
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    /**
     * Menampilkan form untuk mengedit artikel.
     * Hanya untuk pengguna yang sudah login[cite: 59].
     */
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    /**
     * Memperbarui artikel di database.
     */
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $article->update($request->all());

        return redirect()->route('articles.index')
                         ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Menghapus artikel dari database.
     * Meminta Model untuk melakukan operasi "delete"[cite: 35].
     */
    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('articles.index')
                         ->with('success', 'Artikel berhasil dihapus.');
    }
}