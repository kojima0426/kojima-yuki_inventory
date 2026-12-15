<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $stockMovements = StockMovement::with(['item', 'user'])->latest('created_at')->take(5)->get();
        return view('home', ['stockMovements' => $stockMovements]);
    }
}
