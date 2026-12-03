<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $produtos = Product::with('category')->orderBy('Name')->paginate(12);
        $categorias = Category::all();

        return view('products.index', [
            'produtos'         => $produtos,
            'categorias'       => $categorias,
            'idCategoriaAtiva' => 0,
        ]);
    }

    /**
     * Display products filtered by category.
     */
    public function indexByCategory(int $id): View
    {
        if ($id == 0) {
            $produtos = Product::with('category')->orderBy('Name')->paginate(12);
        } else {
            $categoria = Category::findOrFail($id);
            $produtos = $categoria->products()->with('category')->orderBy('Name')->paginate(12);
        }

        $categorias = Category::all();

        return view('products.index', [
            'produtos'         => $produtos,
            'categorias'       => $categorias,
            'idCategoriaAtiva' => $id,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View|RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $categorias = Category::all();

        return view('products.create', [
            'categorias' => $categorias,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $produto = new Product;
        $produto->Name = $request->input('name');
        $produto->Description = $request->input('desc');
        $produto->img = $request->input('img');
        $produto->Cost = (float) $request->input('cost');
        $produto->category_id = (int) $request->input('cat');
        $produto->owner_id = Auth::id();
        $produto->save();

        return redirect(route('products.show', $produto->id));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): View
    {
        $produto = Product::findOrFail($id);
        $categoria = $produto->category ?? Category::find($produto->category_id);

        return view('products.show', [
            'produto' => $produto,
            'categoria' => $categoria,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View|RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $produto = Product::findOrFail($id);
        $categorias = Category::all();

        return view('products.create', [
            'categorias' => $categorias,
            'produto' => $produto,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $produto = Product::findOrFail($id);

        $produto->Name = $request->input('name');
        $produto->Description = $request->input('desc');
        $produto->img = $request->input('img');
        $produto->Cost = (float) $request->input('cost');
        $produto->category_id = (int) $request->input('cat');
        $produto->owner_id = Auth::id();
        $produto->save();

        return redirect(route('products.show', $produto->id));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $produto = Product::findOrFail($id);
        $produto->delete();

        return redirect(route('products.index'));
    }
}
