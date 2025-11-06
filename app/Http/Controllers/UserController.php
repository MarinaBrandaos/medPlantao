<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\CreateUserValidate;
use App\Enums\UserType;
use Ramsey\Uuid\Uuid;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.home');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateUserValidate $request)
    {
        $request->validated();

        $user = new User();

        $user->id = Uuid::uuid4()->toString();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $user->user_type = UserType::from($request->user_type);

        $user->save();

        // return match($user->user_type){
        //     UserType::Medicos => redirect()->route('medico.dashboard'),
        //     UserType::Contratantes => redirect()->route('contratante.dashboard'),
        // };

        return redirect()->route('home');
    }

    public function loginForm()
    {
        return view('pages.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Erro',
            ]);
        }
        $request->session()->regenerate();

            $user = Auth::user();  

            return match($user->user_type){
                UserType::Medicos => redirect()->route('medico.dashboard'),
                UserType::Contratantes => redirect()->route('contratante.dashboard'),
            };
        
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function checkEmail(Request $request)
    {
        $email = $request->query('email');

        if (!$email) {
            return response()->json(['exists' => false]);
        }

        $exists = User::where('email', $email)->exists();

        return response()->json(['exists' => $exists]);
    }


}
