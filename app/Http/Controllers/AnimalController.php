<?php

namespace App\Http\Controllers;
use App\Models\Animal;

class AnimalController extends Controller
{
    public function index()
    {
        $animals = Animal::paginate(6);
        return view('animals/animals', compact('animals'));
    }

    public function show(Animal $animal)
    {
        return view('animals.animal', compact('animal'));
    }
}
