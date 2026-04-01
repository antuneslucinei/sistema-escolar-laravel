<x-layout>
    <div class="container-fluid">
        <div class='row'>
            <!-- Page Heading -->
            <div
                class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">
                <h2 class="my-0">
                    <span class="font-weight-bold">Curso </span> - Cadastrar Cursos
                </h2>
                <a class="btn btn-primary" href="{{ route('curso.index') }}">
                    Listar Curso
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

                @if ($errors->any())

                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Atenção!</strong>
                        <br>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                @endif
            </div>


        </div>

        <div class="col-7">

            <form action="{{ route('curso.store') }}" method="POST">

                @csrf


                <div class="col-12">

                    <div class="row">

                        <div class="col-12 col-md-8 col-lg-8 col-xl-8 col-xxl-8">
                            <div class="form-group">
                                <label for="">Nome</label>
                                <input id='nome' class="form-control" type="text" name="nome"
                                    value="{{ old('nome') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4">

                            <div class="form-group">
                                <label for="">Status</label>
                                <select id="status" class="form-control" name="status">
                                    <option value="">-</option>
                                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Ativo</option>
                                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inativo</option>
                                </select>
                            </div>
                        </div>

                        {{-- <div class="col-12 col-md-6 col-lg-2 col-xl-5 col-xxl-5"> --}}
                        <div class="col-12 col-md-8 col-lg-8 col-xl-8 col-xxl-8">
                            <div class="form-group">
                                <label for="">Descrição</label>
                                <input id='descricao' class="form-control" type="text" name="descricao"
                                    value="{{ old('descricao') }}">
                            </div>
                        </div>

                        {{-- <div class="col-12 col-md-6 col-lg-2 col-xl-5 col-xxl-5"> --}}
                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4">
                            <div class="form-group">
                                <label for="">Valor</label>
                                <input id='preco' class="form-control" type="text" name="preco"
                                    value="{{ old('preco') }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="">Observação</label>
                                <textarea class="form-control" id="observacao" name="observacao" rows="5">{{ old('observacao') }}</textarea>
                            </div>
                        </div>

                        {{-- <div class="col-12 col-md-6 col-lg-2 col-xl-2 col-xxl-2"> --}}
                        <div class="col-auto">
                            <div class="form-group">
                                <label class="invisible">Ação</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary mr-2">Salvar</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>

        </div>

    </div>
</x-layout>
