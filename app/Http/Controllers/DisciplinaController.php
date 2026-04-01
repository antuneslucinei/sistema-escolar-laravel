<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use Illuminate\Http\Request;
use App\Http\Requests\DisciplinaRequest;
use App\Models\TipoConteudo;
use Illuminate\Support\Facades\DB; // ✅ ADICIONADO
use App\Models\Conteudo; // ✅ ADICIONADO

class DisciplinaController extends Controller
{
    public function index(Request $request)
    {
        $nome = $request->query('nome');
        $descricao = $request->query('descricao');
        $status = $request->query('status');

        $disciplinas = Disciplina::query()
            ->when($nome, function ($query, $nome) {
                return $query->where('nome', 'like', "%$nome%");
            })
            ->when($descricao, function ($query, $descricao) {
                return $query->where('descricao', 'like', "%$descricao%");
            })
            ->when(strlen($status) > 0, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->paginate(7)
            ->withQueryString();

        return view('disciplina.index', compact('disciplinas'));
    }

    public function create()
    {
        $modelDisciplina = new Disciplina();

        return view('disciplina.create', compact('modelDisciplina'));
    }

    public function store(DisciplinaRequest $request)
    {
        $disciplinaCadastrado = Disciplina::create([
            'nome' => $request['nome'],
            'descricao' => $request['descricao'],
            'status' => $request['status'],
            'observacao' => $request['observacao'],
            'dt_cadastro' => date('Y-m-d')
        ]);

        if ($disciplinaCadastrado) {
            return redirect()
                ->route('disciplina.index')
                ->with('success', 'Disciplina "' . $request->nome . '" cadastrado com sucesso!');
        } else {
            return redirect()
                ->route('disciplina.create')
                ->with('error', 'Erro ao cadastrar disciplina "' . $request->nome . '"!');
        }
    }

    public function show(string $id)
    {
        $modelDisciplina = Disciplina::findOrFail($id);

        return view('disciplina.view', compact('modelDisciplina'));
    }

    public function edit(string $id)
    {
        $modelDisciplina = Disciplina::findOrFail($id);

        return view('disciplina.update', compact('modelDisciplina'));
    }

    public function update(DisciplinaRequest $request, string $id)
    {
        $disciplina = Disciplina::findOrFail($id);

        $disciplinaAtualizado = $disciplina->update([
            'nome' => $request['nome'],
            'descricao' => $request['descricao'],
            'status' => $request['status'],
            'observacao' => $request['observacao']
        ]);

        if ($disciplinaAtualizado) {
            return redirect()
                ->route('disciplina.index')
                ->with('success', 'Disciplina "' . $request->nome . '" atualizado com sucesso!');
        } else {
            return redirect()
                ->route('disciplina.index')
                ->with('error', 'Erro ao atualizar disciplina "' . $request->nome . '"!');
        }
    }

    public function conteudos(Disciplina $request, string $id)
    {
        $modelDisciplina = Disciplina::with('conteudos')->findOrFail($id); // ✅ MELHORIA PERFORMANCE
        $tipoConteudo = TipoConteudo::get();

        return view('disciplina.conteudos', compact('modelDisciplina', 'tipoConteudo'));
    }

    public function addConteudos(Request $request)
    {
        $idDisciplina = $request->id_disciplina;

        DB::beginTransaction();

        try {

            foreach ($request->titulo as $key => $titulo) {

                $id = $request->id[$key] ?? null;
                $foiExcluido = $request->foi_excluido[$key] ?? 0;

                $dados = [
                    'id_tipo' => $request->tipo_conteudo[$key], // ✅ corrigido
                    'titulo' => $titulo,
                    'status' => $request->status[$key],
                    'descricao' => $request->descricao[$key],
                    'observacao' => $request->observacao[$key],
                    'id_disciplina' => $idDisciplina
                ];

                // 🔵 EXISTENTE
                if (!empty($id)) {

                    $modelConteudo = Conteudo::find($id);

                    if ($modelConteudo) {

                        if ($foiExcluido == 1) {
                            $modelConteudo->delete();
                        } else {
                            $modelConteudo->update($dados);
                        }
                    }

                }
                // 🟢 NOVO
                else {

                    if (!empty($titulo)) {

                        $salvou = Conteudo::create($dados);

                        if (!$salvou) {
                            DB::rollBack();
                            return redirect()
                                ->route('disciplina.index')
                                ->with('error', 'Erro ao salvar conteúdo.');
                        }
                    }
                }
            }

            DB::commit();

            $modelDisciplina = Disciplina::find($idDisciplina);

            return redirect()
                ->route('disciplina.index') // ✅ corrigido
                ->with('success', 'Conteúdos da disciplina "' . $modelDisciplina->nome . '" atualizados com sucesso!');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('disciplina.index')
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        //
    }
}