<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $testimonials = Testimonial::all();
    return view('back.temoignages.index', compact('testimonials'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back.temoignages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:testimonials',
        'job' => 'required',
        'description' => 'required|max:100',
        'image' => 'required|image',
    ]);

    $imageName = time().'.'.$request->image->extension();
    $request->image->move(public_path('images'), $imageName);

    Testimonial::create([
        'name' => $request->name,
        'job' => $request->job,
        'description' => $request->description,
        'image' => $imageName,
    ]);

    return redirect()->route('temoignages.index');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimonial $temoignage)
{
    return view('back.temoignages.edit', ['testimonial' => $temoignage]);
}

public function update(Request $request, Testimonial $temoignage)
{
    $request->validate([
        'name' => 'required',
        'job' => 'required',
        'description' => 'required|max:100',
        'image' => 'nullable|image',
    ]);

    $data = $request->only(['name', 'job', 'description']);

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $data['image'] = $imageName;
    }

    $temoignage->update($data);
    return redirect()->route('temoignages.index');
}

public function destroy(Testimonial $temoignage)
{
    $temoignage->delete();
    return redirect()->route('temoignages.index');
}
}
