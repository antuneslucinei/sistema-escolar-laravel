<x-layout>
    <div class="container-fluid">

        <div class="row">

            <!-- Page Heading -->
            <div
                class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">

                <h2 class="my-0">
                    <span class="font-weight-bold">Cargo </span> - Listar Cargo
                </h2>

                <a class="btn btn-primary" href="{{ route('cargo.create') }}">
                    Cadastrar Cargo
                </a>

            </div>

            <div class="col-12 my-1">
                <x-curso.alert />
            </div>

            <div class="col-12">

                <form action="{{ route('cargo.index') }}" method="get">

                    <div class="col-12">

                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group">
                                    <label>Título</label>
                                    <input class="form-control" type="text" name="titulo"
                                        value="{{ request()->query('titulo') }}">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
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

                                        <a href="{{ route('cargo.index') }}" class="btn btn-danger">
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
                                <th>Título</th>
                                <th>Descrição</th>
                                <th>Status</th>
                                <th>Ações</th>

                        </thead>

                        <tbody>

                            @foreach ($cargos as $cargo)
                                <tr>
                                    <td>{{ $cargo->titulo }}</td>
                                    <td>{{ $cargo->descricao }}</td>
                                    <td>{{ $cargo->status == 1 ? 'Ativo' : 'Inativo' }}</td>
                                    <td>
                                        <a href="{{ route('cargo.show', $cargo->id) }}">
                                            <x-css-search-loading width="30" />
                                        </a>

                                        <a href="{{ route('cargo.edit', $cargo->id) }}">
                                            <x-feathericon-edit width="20" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="pagination-sm">
                    {{ $cargos->links() }}
                </div>

            </div>

        </div>

    </div>
</x-layout>
