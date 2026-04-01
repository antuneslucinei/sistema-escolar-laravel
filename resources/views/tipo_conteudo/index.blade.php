<x-layout>
    <div class="container-fluid">

        <div class="row">

            <!-- Page Heading -->
            <div
                class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">

                <h2 class="my-0">
                    <span class="font-weight-bold">Listar </span> - Tipo de Conteúdo
                </h2>

                <a class="btn btn-primary" href="{{ route('tipo_conteudo.create') }}">
                    Cadastrar Tipo de Conteúdo
                </a>

            </div>

            <div class="col-12 my-1">
                <x-curso.alert />
            </div>

            <div class="col-12">

                <form action="{{ route('tipo_conteudo.index') }}" method="get">

                    <div class="col-12">

                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="form-group">
                                    <label>Tipo</label>
                                    <input class="form-control" type="text" name="tipo"
                                        value="{{ request()->query('tipo') }}">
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

                                        <a href="{{ route('tipo_conteudo.index') }}" class="btn btn-danger">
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
                                <th>Tipo</th>
                                <th>Status</th>
                                <th>Ações</th>

                        </thead>

                        <tbody>

                            @foreach ($tipos as $tipo)
                                <tr>
                                    <td>{{ $tipo->tipo }}</td>
                                    <td>{{ $tipo->status == 1 ? 'Ativo' : 'Inativo' }}</td>
                                    <td>
                                        <a href="{{ route('tipo_conteudo.show', $tipo->id) }}">
                                            <x-css-search-loading width="30" />
                                        </a>

                                        <a href="{{ route('tipo_conteudo.edit', $tipo->id) }}">
                                            <x-feathericon-edit width="20" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="pagination-sm">
                    {{ $tipos->links() }}
                </div>

            </div>

        </div>

    </div>
</x-layout>
