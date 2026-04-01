<x-layout>
    <div class="container-fluid">
        <div class='row'>
            <!-- Page Heading -->
            <div
                class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">
                <h2 class="my-0">
                    <span class="font-weight-bold">Curso </span> - Listar Cursos
                </h2>
                <a class="btn btn-primary" href="{{ route('curso.create') }}">
                    Cadastrar Curso
                </a>
            </div>

            <div class="col-12 my-1">

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            </div>

            <div class="col-12 my-1">
            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            </div>

            <div class="col-12">
                <form action="{{ route('curso.index') }}" method="get">
                    <div class="col-12">

                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                <div class="form-group">
                                    <label for="">Nome</label>
                                    <input class="form-control" type="text" name="nome"
                                        value="{{ request()->query('nome') }}">
                                </div>
                            </div>

                            {{-- <div class="col-12 col-md-6 col-lg-2 col-xl-5 col-xxl-5"> --}}
                            <div class="col-auto">
                                <div class="form-group">
                                    <label for="">Descrição</label>
                                    <input class="form-control" type="text" name="descricao"
                                        value="{{ request()->query('descricao') }}">
                                </div>
                            </div>

                            {{-- <div class="col-12 col-md-6 col-lg-2 col-xl-3 col-xxl-3"> --}}
                            <div class="col-auto">
                                <div class="form-group">
                                    <label for="">Status</label>
                                    <select class="form-control" name="status">
                                        <option value="">-</option>
                                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Ativo
                                        </option>
                                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inativo
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- <div class="col-12 col-md-6 col-lg-2 col-xl-2 col-xxl-2"> --}}
                            <div class="col-auto">
                                <div class="form-group">
                                    <label class="invisible">Ação</label>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary mr-2">Pesquisar</button>
                                        <a href="{{ route('curso.index') }}" class="btn btn-danger">Limpar</a>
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
                                <th>Preço</th>
                                <th>Data de Cadastro</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($cursos as $curso)
                                <tr>
                                    <td>{{ $curso->nome }}</td>
                                    <td>{{ $curso->descricao }}</td>
                                    <td>R$ {{ $curso->preco }}</td>
                                    <td>{{ date('d/m/Y', strtotime($curso->dt_cadastro)) }}</td>
                                    <td>{{ $curso->status == 1 ? 'Ativo' : 'Inativo' }}</td>
                                    <td>
                                        <a href="{{ route('curso.show', $curso->id) }}"><x-css-search-loading
                                                width="30" /></a>
                                        <a href="{{ route('curso.edit', $curso->id) }}"><x-feathericon-edit
                                                width="20" /></a>
                                        <a href=""><x-gmdi-delete width="25" /></a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="pagination-sm">
                    {{ $cursos->links() }}
                </div>

            </div>



        </div>
</x-layout>
