<x-layout>
    <div class="container-fluid">

        <div class="row">

            <!-- Page Heading -->
            <div
                class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">

                <h2 class="my-0">
                    <span class="font-weight-bold">Listar </span> - Disciplinas
                </h2>

                <a class="btn btn-primary" href="{{ route('disciplina.create') }}">
                    Cadastrar Disciplina
                </a>

            </div>

            <div class="col-12 my-1">
                <x-curso.alert />
            </div>

            <div class="col-12">

                <form action="{{ route('disciplina.index') }}" method="get">

                    <div class="col-12">

                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group">
                                    <label>Nome</label>
                                    <input class="form-control" type="text" name="nome"
                                        value="{{ request()->query('nome') }}">
                                </div>
                            </div>

                            <div class="col-auto">
                                <div class="form-group">
                                    <label>Descrição</label>
                                    <input class="form-control" type="text" name="descricao"
                                        value="{{ request()->query('descricao') }}">
                                </div>
                            </div>

                            <div class="col-auto">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status">
                                        <option value="">-</option>
                                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Ativo
                                        </option>
                                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inativo
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-auto">
                                <div class="form-group">
                                    <label class="invisible">Ação</label>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary mr-2">
                                            Pesquisar
                                        </button>

                                        <a href="{{ route('disciplina.index') }}" class="btn btn-danger">
                                            Limpar
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                </form>

            </div>

            <div class="col-12">

                <div class="table-responsive">

                    <table class="table table-striped table-hover">

                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Data de Cadastro</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($disciplinas as $disciplina)
                                <tr>
                                    <td>{{ $disciplina->nome }}</td>
                                    <td>{{ $disciplina->descricao }}</td>
                                    <td>{{ date('d/m/Y', strtotime($disciplina->dt_cadastro)) }}</td>
                                    <td>{{ $disciplina->status == 1 ? 'Ativo' : 'Inativo' }}</td>
                                    <td>
                                        <a href="{{ route('disciplina.show', $disciplina->id) }}"><x-css-search-loading width="30" /></a>
                                        <a href="{{ route('disciplina.edit', $disciplina->id) }}"><x-feathericon-edit width="20" /></a>
                                        <a href="{{ route('disciplina.conteudos', ['id' => $disciplina->id]) }}"><x-tabler-copy with="20" /></a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="pagination-sm">
                    {{ $disciplinas->links() }}
                </div>

            </div>

        </div>

    </div>
</x-layout>
