<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(10);

        return view('back.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        return view('back.testimonial.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:testimonials,name|max:255',
            'job' => 'required|string|max:255',
            'description' => 'required|string|max:100',
            'image' => 'required|file|mimes:jpeg,png,svg|max:1024',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique' => 'Ce nom existe déjà.',
            'job.required' => 'La profession est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'description.max' => 'La description ne doit pas dépasser 100 caractères.',
            'image.required' => "L'image est obligatoire.",
            'image.mimes' => "L'image doit être au format JPEG, PNG ou SVG.",
            'image.max' => "La taille de l'image ne doit pas dépasser 1 Mo.",
        ]);

        $validated['image'] = $request->file('image')
            ->store('testimonials', 'public');

        Testimonial::create($validated);

        return redirect()->route('testimonials.index')
            ->with('success', 'Témoignage ajouté avec succès.');
    }

    public function show(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('back.testimonial.show', compact('testimonial'));
    }

    public function edit(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('back.testimonial.edit', compact('testimonial'));
    }

    public function update(Request $request, string $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('testimonials', 'name')->ignore($testimonial->id),
            ],
            'job' => 'required|string|max:255',
            'description' => 'required|string|max:100',
            'image' => 'nullable|file|mimes:jpeg,png,svg|max:1024',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.unique' => 'Ce nom existe déjà.',
            'job.required' => 'La profession est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'description.max' => 'La description ne doit pas dépasser 100 caractères.',
            'image.mimes' => "L'image doit être au format JPEG, PNG ou SVG.",
            'image.max' => "La taille de l'image ne doit pas dépasser 1 Mo.",
        ]);

        if ($request->hasFile('image')) {
            if ($testimonial->image) {
                Storage::disk('public')->delete($testimonial->image);
            }

            $validated['image'] = $request->file('image')
                ->store('testimonials', 'public');
        }

        $testimonial->update($validated);

        return redirect()->route('testimonials.index')
            ->with('success', 'Témoignage modifié avec succès.');
    }

    public function destroy(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        if ($testimonial->image) {
            Storage::disk('public')->delete($testimonial->image);
        }

        $testimonial->delete();

        return redirect()->route('testimonials.index')
            ->with('success', 'Témoignage supprimé avec succès.');
    }
}