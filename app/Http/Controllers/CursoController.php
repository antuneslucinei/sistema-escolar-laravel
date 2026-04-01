<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;
use App\Http\Requests\CursoRequest;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $nome = $request->query('nome');
        $descricao = $request->query('descricao');
        $status = $request->query('status');

        $cursos = Curso::query()
            // Filtra por nome se preenchido
            ->when($nome, function ($query, $nome) {
                return $query->where('nome', 'like', "%$nome%");
            })
            // Filtra por descrição se preenchida
            ->when($descricao, function ($query, $descricao) {
                return $query->where('descricao', 'like', "%$descricao%");
            })
            // Filtra por status se não for vazio
            ->when(strlen($status) > 0, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->paginate(7)
            ->withQueryString(); // Importante: mantém os filtros ao trocar de página

        return view('curso.index', compact('cursos'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $modelCurso = new Curso();

        return view('curso.create', compact('modelCurso'));
        }
        
    /**
     * Store a newly created resource in storage.
     */
    public function store(CursoRequest $request)
    {
        $cursoCadastrado = Curso::create([
            'nome' => $request['nome'],
            'descricao' => $request['descricao'],
            'status' => $request['status'],
            'preco' => $request['preco'],
            'observacao' => $request['observacao'],
            'dt_cadastro' => date('Y-m-d')
        ]);

        if ($cursoCadastrado) {
            return redirect()
                ->route('curso.index')
                ->with('success', 'Curso "' . $request->nome . '" cadastrado com sucesso!');
        } else {
            return redirect()
                ->route('curso.create')
                ->with('error', 'Erro ao cadastrar curso"' . $request->nome . '"!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $modelCurso = Curso::findOrFail($id);

        return view('curso.view', compact('modelCurso'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $modelCurso = Curso::findOrFail($id);

        return view('curso.update', compact('modelCurso'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(CursoRequest $request, Curso $curso)
    public function update(CursoRequest $request, string $id)
    {
        $curso = Curso::findOrFail($id);

        $cursoAtualizado = $curso->update([
            'nome' => $request['nome'],
            'descricao' => $request['descricao'],
            'status' => $request['status'],
            'preco' => $request['preco'],
            'observacao' => $request['observacao']
        ]);

        if ($cursoAtualizado) {
            return redirect()
                ->route('curso.index')
                ->with('success', 'Curso "' . $request->nome . '" atualizado com sucesso!');
        } else {
            return redirect()
                ->route('curso.index')
                ->with('error', 'Erro ao atualizar curso"' . $request->nome . '"!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
