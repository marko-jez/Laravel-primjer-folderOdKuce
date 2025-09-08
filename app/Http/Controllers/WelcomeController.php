<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class WelcomeController extends Controller {
    public function index() {
        $korisnickoIme = "pero";
        $lokacija = "Zagreb";

        if(View::exists('welcome.index')) {
         return view('welcome.index', [
            'username' => $korisnickoIme,
            'city' => $lokacija
        ]);   
        } else {
            return "Welcome";
        }
        
    }

    public function show () {
        $mojHobi = "Igranje video igara";
        $najdrazeVoce = "Banana";
        $prijatelji = ['Ante', 'Josip', 'Ilija', 'Marko', 'Matej'];

        return view('welcome.show', [
            'hobi' => $mojHobi,
            'voce' => $najdrazeVoce,
            'niz' => $prijatelji
        ]);
    }

    public function create() {
        return view('welcome.create');
    }

    public function store(Request $request) {
        $validatedData = $request->validate(
        [
          "adresa" => "required|string|min:4",
          "naslov" => "required|string|min:7"
        ],
        [
          "adresa.required" => "Adresa je obavezna.",
          "adresa.min" => "Adresa mora imati minimalno 4 znaka.",
          "naslov.required" => "Naslov mora biti unesen.",
          "naslov.min" => "Naslov mora imati barem 7 znakova.",
        ]
      ); 

      return view('welcome.create', $validatedData);
    }

    public function pocetna() {
        $posts = Post::all();

        return view('welcome.pocetna', compact('posts'));
    }

    public function onama() {
        return view('welcome.onama');
    }

    public function kontakt() {
        return view('welcome.kontakt');
    }

    public function vjezba1() {
        $ime = 'Marko';
        $broj = 5;
        $filmovi = ['Matrix', 'Titanic', 'Spiderman'];
        return view('welcome.vjezba1', [
            'ime' => $ime,
            'broj' => $broj,
            'poruka' => null,
            'filmovi' => $filmovi,
            'komentari' => []

        ]);
    }

    public function vjezba2() {
        return view('welcome.vjezba2');
    }

     public function vjezba3() {
        return view('welcome.vjezba3');
    }

    public function login() {
        return view('welcome.login');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function process(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return view('welcome.login');
        }
        return back()->withErrors(['email' => 'Neuspješna prijava. Neispravni login podaci'])->onlyInput('email');

    }

    public function prijava () {
        $posts = [];
        $products = [];
        $cars = [];
        if (Auth::check()) {
            // $posts = Post::where('user_id', Auth::user()->id)->get();
            $posts = Post::with('user')->get();
            $products = Auth::user()->products;
            $cars = Auth::user()->cars;

        
        }
        return view('welcome.prijava', compact('posts', 'products', 'cars'));
    }

    public function obrada (Request $request) {
    $validatedData = $request->validate(
      [
        "email" => ['required', 'email'],
        "password" => ['required', 'string']
      ]
    );

    // $credentials = [
    //   'email' => $validatedData['email'],
    //   'password' => $validatedData['password'],
    // ];


    // pokušaj prijave
    if (Auth::attempt($validatedData)) {
        // regeneracija sesije (sigurnosna mjera)
        $request->session()->regenerate();
        
        return redirect('/prijava');
    }

    // ako prijava nije uspjela
    return back()->withErrors([
        'email' => 'Podaci za prijavu nisu ispravni.',
    ])->onlyInput('email');
  }

  public function odjava (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/prijava');
  }


}

