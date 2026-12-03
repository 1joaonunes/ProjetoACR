<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Página principal com destaques aleatórios e pesquisa/ordenação.
     */
    public function index(Request $request): View
    {
        // Destaques aleatórios: 3 produtos escolhidos aleatoriamente
        $totalProdutos = Product::count();
        $numDestaques = min(3, $totalProdutos);
        $destaques = $numDestaques > 0
            ? Product::with('category')->inRandomOrder()->limit($numDestaques)->get()
            : collect();

        // Query base para listagem
        $query = Product::with('category');

        // Filtro por categoria
        $idCategoriaAtiva = 0;
        if ($request->filled('cat')) {
            $idCategoriaAtiva = (int) $request->input('cat');
            $query->where('category_id', $idCategoriaAtiva);
        }

        // Pesquisa por nome
        if ($request->filled('q')) {
            $query->where('Name', 'like', '%' . $request->input('q') . '%');
        }

        // Ordenação
        switch ($request->input('sort')) {
            case 'name_asc':
                $query->orderBy('Name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('Name', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('Cost', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('Cost', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $produtos = $query->paginate(12);
        $categorias = Category::all();

        return view('home', [
            'destaques'         => $destaques,
            'produtos'          => $produtos,
            'categorias'        => $categorias,
            'idCategoriaAtiva'  => $idCategoriaAtiva,
        ]);
    }

    /**
     * Página de contacto.
     */
    public function contact(): View
    {
        return view('contact');
    }

    /**
     * Enviar mensagem de contacto.
     */
    public function sendContact(Request $request)
    {
        $request->validate([
            'nome'     => 'required|min:2|max:100',
            'email'    => 'required|email|max:255',
            'assunto'  => 'required|min:3|max:150',
            'mensagem' => 'required|min:10|max:2000',
        ], [
            'nome.required'     => 'O nome é obrigatório.',
            'nome.min'          => 'O nome deve ter pelo menos 2 caracteres.',
            'email.required'    => 'O email é obrigatório.',
            'email.email'       => 'Introduza um email válido.',
            'assunto.required'  => 'O assunto é obrigatório.',
            'assunto.min'       => 'O assunto deve ter pelo menos 3 caracteres.',
            'mensagem.required' => 'A mensagem é obrigatória.',
            'mensagem.min'      => 'A mensagem deve ter pelo menos 10 caracteres.',
        ]);

        // Aqui poderia enviar email com Mail::send(...)
        // Por agora, apenas redireciona com mensagem de sucesso
        return redirect()->route('contact')->with('success', 'Mensagem enviada com sucesso! Entraremos em contacto brevemente.');
    }
}
