<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use Illuminate\Http\Request;
use App\Http\Requests\CargoRequest;





class CargoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $titulo = $request->query('titulo');
        $descricao = $request->query('descricao');
        $status = $request->query('status');

        $cargos = Cargo::query()
            // Filtra por nome se preenchido
            ->when($titulo, function ($query, $titulo) {
                return $query->where('titulo', 'like', "%$titulo%");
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

        return view('cargo.index', compact('cargos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $modelCargo = new Cargo();

        return view('cargo.create', compact('modelCargo'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(CargoRequest $request)
    {
        $cargoCadastrado = Cargo::create([
            'titulo' => $request['titulo'],
            'descricao' => $request['descricao'],
            'status' => $request['status']
        ]);

        if ($cargoCadastrado) {
            return redirect()
                ->route('cargo.index')
                ->with('success', 'Cargo "' . $request->titulo . '" cadastrado com sucesso!');
        } else {
            return redirect()
                ->route('cargo.create')
                ->with('error', 'Erro ao cadastrar cargo"' . $request->titulo . '"!');
        }
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $modelCargo = Cargo::findOrFail($id);

        return view('cargo.view', compact('modelCargo'));   
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $modelCargo = Cargo::findOrFail($id);

        return view('cargo.update', compact('modelCargo'));
    }


    /**
     * Update the specified resource in storage.
     */
   public function update(CargoRequest $request, string $id)
    {
        $cargo = Cargo::findOrFail($id);

        $cargoAtualizado = $cargo->update([
            'titulo' => $request['titulo'],
            'descricao' => $request['descricao'],
            'status' => $request['status']
        ]);

        if ($cargoAtualizado) {
            return redirect()
                ->route('cargo.index')
                ->with('success', 'Cargo "' . $request->titulo . '" atualizado com sucesso!');
        } else {
            return redirect()
                ->route('cargo.index')
                ->with('error', 'Erro ao atualizar cargo"' . $request->titulo . '"!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cargo $cargo)
    {
        //
    }
}
