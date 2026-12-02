<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.artikel.index', compact('articles'));
    }
    public function create()
    {
        return view('admin.artikel.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'published_at' => 'nullable|date'
        ]);
        $validated['slug'] = Str::slug($request->title);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('web/assets/img/articles'), $imageName);
            $validated['image'] = $imageName;
        }
        if ($request->is_active && !$request->published_at) {
            $validated['published_at'] = now();
        }

        Article::create($validated);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan!');
    }
    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('admin.artikel.edit', compact('article'));
    }
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'published_at' => 'nullable|date'
        ]);
        $validated['slug'] = Str::slug($request->title);
        if ($request->hasFile('image')) {
            if ($article->image) {
                $oldImagePath = public_path('web/assets/img/articles/' . $article->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('web/assets/img/articles'), $imageName);
            $validated['image'] = $imageName;
        }
        if ($request->is_active && !$article->published_at) {
            $validated['published_at'] = now();
        }

        $article->update($validated);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diupdate!');
    }
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        if ($article->image) {
            $imagePath = public_path('web/assets/img/articles/' . $article->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $article->delete();

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }
    public function toggleStatus($id)
    {
        $article = Article::findOrFail($id);
        $article->is_active = !$article->is_active;
        if ($article->is_active && !$article->published_at) {
            $article->published_at = now();
        }
        
        $article->save();

        return redirect()->back()
            ->with('success', 'Status artikel berhasil diubah!');
    }
}