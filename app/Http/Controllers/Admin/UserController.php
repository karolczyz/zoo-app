<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UserStoreRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                  ->orWhere('lastname', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $userCounts = ['total' => User::count()];

        return view('panels.admin.users.index', compact('users', 'userCounts'));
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
    public function store(UserStoreRequest $request)
    {
        $data = $request->validated();

        $data['password'] = bcrypt($request->input('password'));

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Użytkownik został dodany pomyślnie.');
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
    public function update(UserUpdateRequest $request, User $user)
    {
        $data = $request->validated();

        $userData = [
            'firstname' => $data['edit_firstname'],
            'lastname' => $data['edit_lastname'],
            'email' => $data['edit_email'],
            'role' => $data['edit_role']
        ];

        if (isset($data['edit_phone'])) {
            $userData['phone'] = $data['edit_phone'];
        }

        if (isset($data['edit_password']) && !empty($data['edit_password'])) {
            $userData['password'] = bcrypt($data['edit_password']);
        }

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $userData['avatar'] = $path;
        }

        if ($request->has('remove_avatar') && $request->remove_avatar == '1') {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $userData['avatar'] = null;
        }

        $user->update($userData);

        $user->tickets()->update([
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'email' => $user->email
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Użytkownik został zaktualizowany pomyślnie.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->is(Auth::user())) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Nie możesz usunąć własnego konta.');
        }

        if ($user->reservations()->exists()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Nie można usunąć użytkownika, który posiada rezerwacje.');
        }

        if ($user->tickets()->exists()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Nie można usunąć użytkownika, który posiada bilety.');
        }

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Użytkownik został pomyślnie usunięty.');
    }
}
