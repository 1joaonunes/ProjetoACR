<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View|RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $categorias = Category::all();

        return view('categories.index', [
            'categorias' => $categorias,
        ]);
    }

    /**
     * Display the specified category with its products (public).
     */
    public function show(int $id): View
    {
        $categoria = Category::with('products')->findOrFail($id);
        $todasCategorias = Category::all();

        return view('categories.show', [
            'categoria'       => $categoria,
            'todasCategorias' => $todasCategorias,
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

        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        Category::create([
            'Name' => $request->input('name'),
        ]);

        return redirect(route('categories.index'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View|RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $categoria = Category::findOrFail($id);

        return view('categories.create', [
            'categoria' => $categoria,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, int $id): RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $categoria = Category::findOrFail($id);
        $categoria->Name = $request->input('name');
        $categoria->save();

        return redirect(route('categories.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        if (! Auth::check() || ! Auth::user()->isAdmin) {
            return back();
        }

        $category = Category::findOrFail($id);
        $category->delete();

        return redirect(route('categories.index'));
    }
}
