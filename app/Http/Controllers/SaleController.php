<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * Display a listing of user purchases.
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::user()->isAdmin) {
            return back();
        }

        $user = Auth::user();
        $compras = $user->sales()->with('product')->orderBy('date', 'desc')->get();

        return view('sales.index', [
            'compras' => $compras,
        ]);
    }

    /**
     * Store a new sale.
     */
    public function store(int $p_id): RedirectResponse
    {
        if (Auth::user()->isAdmin) {
            return back();
        }

        $cliente = Auth::user();

        $venda = new Sale;
        $venda->client_id = $cliente->id;
        $venda->product_id = $p_id;
        $venda->date = now();
        $venda->save();

        return redirect(route('sales.index'));
    }
}
