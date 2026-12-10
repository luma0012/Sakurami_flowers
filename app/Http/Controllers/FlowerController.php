<?php

namespace App\Http\Controllers;

use App\Models\Flower;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FlowerController extends Controller
{
    /**
     * Display the home page with all registered flowers.
     */
    public function home()
    {
        $flowers = Flower::with('user')
            ->latest()
            ->get();

        return view('pages.home', compact('flowers'));
    }

    /**
     * Display the community flowers.
     */
    public function index()
    {
        $flowers = Flower::with('user')
            ->latest()
            ->get();

        return view('pages.garden', compact('flowers'));
    }

    /**
     * Display the authenticated user's flowers.
     */
    public function myGarden()
    {
        $flowers = Auth::user()
            ->flowers()
            ->latest()
            ->get();

        return view('pages.my-garden', compact('flowers'));
    }

    /**
     * Show the form for creating a flower.
     */
    public function create()
    {
        return view('flowers.create');
    }

    /**
     * Store a newly created flower.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'scientific_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'origin' => ['nullable', 'string', 'max:255'],
            'meaning' => ['nullable', 'string'],
            'care' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')
                ->store('flowers', 'public');
        }

        unset($validated['photo']);

        Auth::user()->flowers()->create($validated);

        return redirect()
            ->route('flowers.my-garden')
            ->with('success', 'Flor cadastrada com sucesso!');
    }

    /**
     * Display a specific flower.
     */
    public function show(Flower $flower)
    {
        return view('flowers.show', compact('flower'));
    }

    /**
     * Remove a flower.
     */
    public function destroy(Flower $flower)
    {
        if ($flower->user_id !== Auth::id()) {
            abort(403);
        }

        if ($flower->photo_path) {
            Storage::disk('public')->delete($flower->photo_path);
        }

        $flower->delete();

        return redirect()
            ->route('flowers.my-garden')
            ->with('success', 'Flor removida com sucesso!');
    }
}
