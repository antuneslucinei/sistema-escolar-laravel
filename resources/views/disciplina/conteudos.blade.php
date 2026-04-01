{{-- <x-layout>
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="row">

            <div class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h2><b>Cadastrar</b> - Conteúdos da Disciplina</h2>

                <a class="btn btn-primary" href="{{ route('disciplina.index') }}">
                    Listar Disciplinas
                </a>
            </div>

            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
            </div>

            <div class="col-12">
                @if ($errors->any())
                    <div class="alert alert-warning">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

        </div>
        <!-- HEADER TERMINA AQUI -->

        <!-- FORM COMEÇA AQUI -->
        <form class="row" action="{{ route('disciplina.addconteudos') }}" method="POST">
            @csrf

            <input type="hidden" name="id_disciplina" value="{{ $modelDisciplina->id}}">

            <!-- CONTEÚDOS EXISTENTES -->
            <div class="row conteudos-novos mt-4 p-3 rounded">

                <div class="col-12 conteudos-adicionados">
                    <h4>Conteúdos Adicionados</h4>
                </div>

                @foreach ($modelDisciplina->conteudos as $conteudo)
                    <div class="col-12 border-bottom pb-4 mb-4 conteudo-item">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-end mt-3">
                                <button class='btn btn-danger btn-desfazer-remocao d-none'>Desfazer Remoção</button>
                                <button class='btn btn-danger btn-remove-conteudo'>Remover</button>
                            </div>

                            <div class="col-md-8 form-group">
                                <label for=''>Título<span class="text-danger">*</span></label>
                                <input id='titulo' class="form-control" name="titulo[]"
                                    type='text'value="{{ $conteudo->titulo }}" required>
                            </div>

                            <div class="col-md-4 form-group">
                                <label for=''>Tipo de Conteúdo<span class="text-danger">*</span></label>
                                <select id='tipo_conteudo' class="form-control" name="tipo_conteudo[]" required>
                                    @foreach ($tipoConteudo as $tipo)
                                        <option value="{{ $tipo->id }}"
                                            {{ $tipo->id == $conteudo->id_tipo ? 'selected' : '' }}>
                                            {{ $tipo->tipo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 form-group">
                                <label for=''>Status<span class="text-danger">*</span></label>
                                <select id='status' class="form-control" name="status[]">
                                    <option value="1" {{ $conteudo->status == 1 ? 'selected' : '' }}>Ativo
                                    </option>
                                    <option value="0" {{ $conteudo->status == 0 ? 'selected' : '' }}>Inativo
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-10 form-group">
                                <label for=''>Descrição<span class="text-danger">*</span></label>
                                <input id='descricao' class="form-control" name="descricao[]" type="text"
                                    value="{{ $conteudo->descricao }}" required>
                            </div>

                            <div class="col-12 form-group">
                                <label for=''>Observação</label>
                                <textarea id='observacao' class="form-control" name="observacao[]">{{ $conteudo->observacao }}</textarea>
                            </div>
                            <div class="campo-id">
                                <input type="hidden" name="id[]" value="{{ $conteudo->id }}">
                                <input type="hidden" name="foi_excluido[]" value="0">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- NOVOS CONTEÚDOS -->
            <div class="col-12 mt-4 p-3 rounded" style="background-color: #d8e4f0;">

                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">

                    <h4 class="mb-0">
                        Conteúdos Novos
                    </h4>

                    <button class="btn btn-primary" id="btn-add-conteudo" type="button">
                        Adicionar Novo Conteúdo
                    </button>
                </div>

                <div class="row campos-novos"></div>

                <div class="col-12 border-bottom pb-3 mb-3 d-none conteudo-modelo conteudo-item">
                    <div class="card-body row">
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button class='btn btn-danger btn-desfazer-remocao d-none'>Desfazer Remoção</button>
                            <button class='btn btn-danger btn-remove-conteudo'>Remover</button>
                        </div>
                        <div class="col-md-8 form-group">
                            <label>Título<span class="text-danger">*</span></label>
                            <input class="form-control" name="titulo[]" type="text">
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Tipo de Conteúdo<span class="text-danger">*</span></label>
                            <select class="form-control" name="tipo_conteudo[]">
                                @foreach ($tipoConteudo as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->tipo }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 form-group">
                            <label>Status<span class="text-danger">*</span></label>
                            <select class="form-control" name="status[]">
                                <option value="1">Ativo</option>
                                <option value="0">Inativo</option>
                            </select>
                        </div>

                        <div class="col-md-10 form-group">
                            <label>Descrição<span class="text-danger">*</span></label>
                            <input class="form-control" name="descricao[]" type="text">
                        </div>

                        <div class="col-12 form-group">
                            <label>Observação</label>
                            <textarea class="form-control" name="observacao[]"></textarea>
                        </div>
                    </div>
                    <!-- IMPORTANTE -->
                    <div class="campo-id">
                        <input type="hidden" name="id[]" value="">
                        <input type="hidden" name="foi_excluido[]" value="0">
                    </div>
                </div>

            </div>
            <div class="col-12 d-flex justify-content-center my-3">
                <button class="btn btn-primary">Atualizar Conteúdo</button>
            </div>
        </form>
        <!-- FORM TERMINA AQUI -->

    </div>
</x-layout> --}}

<x-layout>
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="row">

            <div class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h2><b>Cadastrar</b> - Conteúdos da Disciplina</h2>

                <a class="btn btn-primary" href="{{ route('disciplina.index') }}">
                    Listar Disciplinas
                </a>
            </div>

            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
            </div>

            <div class="col-12">
                @if ($errors->any())
                    <div class="alert alert-warning">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

        </div>
        <!-- HEADER TERMINA AQUI -->

        <!-- FORM COMEÇA AQUI -->
        <form class="row" action="{{ route('disciplina.addconteudos') }}" method="POST">
            @csrf

            <input type="hidden" name="id_disciplina" value="{{ $modelDisciplina->id }}">

            <!-- CONTEÚDOS EXISTENTES -->
            <div class="row conteudos-novos mt-4 p-3 rounded">

                <div class="col-12 conteudos-adicionados">
                    <h4>Conteúdos Adicionados</h4>
                </div>

                @foreach ($modelDisciplina->conteudos as $conteudo)
                    <div class="col-12 border-bottom pb-4 mb-4 conteudo-item">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-end mt-3">
                                <button type="button" class='btn btn-secondary btn-desfazer-remocao d-none me-2'>
                                    Desfazer Remoção
                                </button>
                                <button type="button" class='btn btn-danger btn-remove-conteudo'>
                                    Remover
                                </button>
                            </div>

                            <div class="col-md-8 form-group">
                                <label>Título<span class="text-danger">*</span></label>
                                <input class="form-control" name="titulo[]" type='text'
                                    value="{{ $conteudo->titulo }}" required>
                            </div>

                            <div class="col-md-4 form-group">
                                <label>Tipo de Conteúdo<span class="text-danger">*</span></label>
                                <select class="form-control" name="tipo_conteudo[]" required>
                                    @foreach ($tipoConteudo as $tipo)
                                        <option value="{{ $tipo->id }}"
                                            {{ $tipo->id == $conteudo->id_tipo ? 'selected' : '' }}>
                                            {{ $tipo->tipo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 form-group">
                                <label>Status<span class="text-danger">*</span></label>
                                <select class="form-control" name="status[]">
                                    <option value="1" {{ $conteudo->status == 1 ? 'selected' : '' }}>Ativo</option>
                                    <option value="0" {{ $conteudo->status == 0 ? 'selected' : '' }}>Inativo</option>
                                </select>
                            </div>

                            <div class="col-md-10 form-group">
                                <label>Descrição<span class="text-danger">*</span></label>
                                <input class="form-control" name="descricao[]" type="text"
                                    value="{{ $conteudo->descricao }}" required>
                            </div>

                            <div class="col-12 form-group">
                                <label>Observação</label>
                                <textarea class="form-control" name="observacao[]">{{ $conteudo->observacao }}</textarea>
                            </div>

                            <div class="campo-id">
                                <input type="hidden" name="id[]" value="{{ $conteudo->id }}">
                                <input type="hidden" name="foi_excluido[]" value="0">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- NOVOS CONTEÚDOS -->
            <div class="col-12 mt-4 p-3 rounded" style="background-color: #d8e4f0;">

                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">

                    <h4 class="mb-0">Conteúdos Novos</h4>

                    <button type="button" class="btn btn-primary" id="btn-add-conteudo">
                        Adicionar Novo Conteúdo
                    </button>
                </div>

                <div class="row campos-novos"></div>

                <div class="col-12 border-bottom pb-3 mb-3 d-none conteudo-modelo conteudo-item">
                    <div class="card-body row">
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="button" class='btn btn-secondary btn-desfazer-remocao d-none me-2'>
                                Desfazer Remoção
                            </button>
                            <button type="button" class='btn btn-danger btn-remove-conteudo'>
                                Remover
                            </button>
                        </div>

                        <div class="col-md-8 form-group">
                            <label>Título<span class="text-danger">*</span></label>
                            <input class="form-control" name="titulo[]" type="text">
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Tipo de Conteúdo<span class="text-danger">*</span></label>
                            <select class="form-control" name="tipo_conteudo[]">
                                @foreach ($tipoConteudo as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->tipo }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 form-group">
                            <label>Status<span class="text-danger">*</span></label>
                            <select class="form-control" name="status[]">
                                <option value="1">Ativo</option>
                                <option value="0">Inativo</option>
                            </select>
                        </div>

                        <div class="col-md-10 form-group">
                            <label>Descrição<span class="text-danger">*</span></label>
                            <input class="form-control" name="descricao[]" type="text">
                        </div>

                        <div class="col-12 form-group">
                            <label>Observação</label>
                            <textarea class="form-control" name="observacao[]"></textarea>
                        </div>
                    </div>

                    <div class="campo-id">
                        <input type="hidden" name="id[]" value="">
                        <input type="hidden" name="foi_excluido[]" value="0">
                    </div>
                </div>

            </div>

            <div class="col-12 d-flex justify-content-center my-3">
                <button class="btn btn-primary">Atualizar Conteúdo</button>
            </div>

        </form>
        <!-- FORM TERMINA AQUI -->

    </div>
</x-layout>