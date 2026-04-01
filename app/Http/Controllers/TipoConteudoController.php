<?php

namespace App\Http\Controllers;

use App\Models\TipoConteudo;
use Illuminate\Http\Request;
use App\Http\Requests\TipoConteudoRequest;


class TipoConteudoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tipo = $request->query('tipo');
        $status = strlen($request->query('status')) > 0 ? [$request->query('status')] : [0, 1];

        $tipos = TipoConteudo::where('tipo', 'like', "%$tipo%")
                            ->whereIn('status', $status)
                            ->paginate(7);

        return view('tipo_conteudo.index', compact('tipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $modelTipoConteudo = new TipoConteudo();
        
        return view('tipo_conteudo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TipoConteudoRequest $request)
    {
        $tipo_Conteudo = TipoConteudo::create([
            'tipo' => $request['tipo'],
            'status' => $request['status']
        ]);
    
        if($tipo_Conteudo){
            return redirect()
                ->route('tipo_conteudo.index')
                ->with('success', 'Tipo de Conteúdo "' . $request->tipo . '" cadastrado com sucesso!');
        }else{
            return redirect()
                ->route('tipo_conteudo.create')
                ->with('error', 'Erro ao cadastrar tipo de conteúdo "' . $request->tipo . '"!');
        }   
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $modelTipoConteudo = TipoConteudo::findOrFail($id);

        return view('tipo_conteudo.view', compact('modelTipoConteudo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $modelTipoConteudo = TipoConteudo::findOrFail($id);

        return view('tipo_conteudo.update', compact('modelTipoConteudo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TipoConteudoRequest $request, string $id)
    {
        $tipo_Conteudo = TipoConteudo::findOrFail($id);

        $tipoConteudoAtualizado = $tipo_Conteudo->update([
            'tipo' => $request['tipo'],
            'status' => $request['status']
        ]);

        if ($tipoConteudoAtualizado) {
            return redirect()
                ->route('tipo_conteudo.index')
                ->with('success', 'Tipo de Conteúdo "' . $request->tipo . '" atualizado com sucesso!');
        } else {
            return redirect()
                ->route('tipo_conteudo.index')
                ->with('error', 'Erro ao atualizar tipo de conteúdo "' . $request->tipo . '"!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TipoConteudo $tipoConteudo)
    {
        //
    }
}
