<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TicketTypeStoreRequest;
use App\Http\Requests\Admin\TicketTypeUpdateRequest;
use Illuminate\Http\Request;
use App\Models\TicketType;

class TicketTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TicketType::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%")
                ->orWhere('price', 'LIKE', "%{$search}%");
            });
        }


        $ticketTypes = $query->latest()->paginate(10)->withQueryString();

        $ticketTypeCounts = ['total' => TicketType::count()];

        return view('panels.admin.ticket-types.index', compact('ticketTypes', 'ticketTypeCounts'));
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
    public function store(TicketTypeStoreRequest $request)
    {
        $validated = $request->validated();

        TicketType::create($validated);

        return redirect()->route('admin.ticket-types.index')->with('success', 'Rodzaj biletu został dodany pomyślnie.');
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
    public function update(TicketTypeUpdateRequest $request, TicketType $ticketType)
    {
        $validated = $request->validated();

        if ($validated->fails()) {
        return redirect()
            ->back()
            ->withErrors($validated)
            ->withInput()
            ->with('modal_id', 'editTicketTypeModal' . $ticketType->id);
        }

        $data = [
            'name' => $validated['edit_name'],
            'price' => $validated['edit_price'],
            'description' => $validated['edit_description']
        ];

        $ticketType->update($data);

        return redirect()->route('admin.ticket-types.index')->with('success', 'Rodzaj biletu został zaktualizowany pomyślnie.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ticketType = TicketType::findOrFail($id);

        if ($ticketType->tickets()->exists()) {
            return redirect()->back()->with('error', 'Nie można usunąć tego rodzaju biletu, ponieważ są do niego przypisane bilety.');
        }

        $ticketType->delete();

        return redirect()->route('admin.ticket-types.index')->with('success', 'Rodzaj biletu został usunięty pomyślnie.');
    }
}
