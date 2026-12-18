<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);

        return view('back.post.index', compact('posts'));
    }

    public function create()
    {
        return view('back.post.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'image' => 'required|image|mimes:jpeg,png|max:2048',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'author.required' => "L'auteur est obligatoire.",
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 20 caractères.',
            'image.required' => "L'image est obligatoire.",
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => "L'image doit être au format JPEG ou PNG.",
            'image.max' => "La taille de l'image ne doit pas dépasser 2 Mo.",
        ]);

        $validated['image'] = $request->file('image')
            ->store('posts', 'public');

        Post::create($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Article ajouté avec succès.');
    }

    public function show(string $id)
    {
        $post = Post::findOrFail($id);

        return view('back.post.show', compact('post'));
    }

    public function edit(string $id)
    {
        $post = Post::findOrFail($id);

        return view('back.post.edit', compact('post'));
    }

    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'image' => 'nullable|image|mimes:jpeg,png|max:2048',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'author.required' => "L'auteur est obligatoire.",
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 20 caractères.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => "L'image doit être au format JPEG ou PNG.",
            'image.max' => "La taille de l'image ne doit pas dépasser 2 Mo.",
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }

            $validated['image'] = $request->file('image')
                ->store('posts', 'public');
        }

        $post->update($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Article modifié avec succès.');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Article supprimé avec succès.');
    }
}