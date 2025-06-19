<?php

namespace App\Http\Controllers\Admin;
use App\Models\Animal;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\AnimalStoreRequest;
use App\Http\Requests\Admin\AnimalUpdateRequest;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Animal::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('species', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $animals = $query->latest()->paginate(10)->withQueryString();
        return view('panels.admin.animals.index', compact('animals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AnimalStoreRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('animals', 'public');

            Animal::create([
                'name' => $validated['name'],
                'species' => $validated['species'],
                'description' => $validated['description'],
                'image_path' => $imagePath,
            ]);

            return redirect()->route('admin.animals.index')->with('success', 'Zwierzę zostało dodane pomyślnie.');
        }

        return redirect()->back()->with('error', 'Nie udało się dodać zwierzęcia.');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AnimalUpdateRequest $request, Animal $animal)
    {
        $validated = $request->validated();

        $data = [
        'name' => $validated['edit_name'],
        'species' => $validated['edit_species'],
        'description' => $validated['edit_description'],
        ];

        if ($request->hasFile('edit_image')) {

            if ($animal->image_path) {
                Storage::disk('public')->delete($animal->image_path);
            }

            $data['image_path'] = $request->file('edit_image')->store('animals', 'public');
        }

        $animal->update($data);

        $request->session()->forget('_old_input');

        return redirect()->route('admin.animals.index')->with('success', 'Zwierzę zostało zaktualizowane pomyślnie.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $animal = Animal::findOrFail($id);

        if ($animal->image_path) {
            Storage::disk('public')->delete($animal->image_path);
        }

        $animal->delete();

        return redirect()->route('admin.animals.index')->with('success', 'Zwierzę zostało usunięte pomyślnie.');
    }
}
