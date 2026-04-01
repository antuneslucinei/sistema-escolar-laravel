<div class="col-12">

    <div class="row">

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label>Nome</label>
                <input class="form-control @error('nome') is-invalid @enderror" type="text" name="nome"
                    value="{{ old('nome', optional($modelDisciplina)->nome) }}" @disabled(isset($visualizar))>

                @error('nome')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="col-12 col-md-2">
            <div class="form-group">
                <label>Status</label>
                <select class="form-control @error('status') is-invalid @enderror" name="status"
                    @disabled(isset($visualizar))>

                    <option value="">-</option>

                    <option value="1" @selected(old('status', optional($modelDisciplina)->status) == 1)>
                        Ativo
                    </option>

                    <option value="0" @selected(old('status', optional($modelDisciplina)->status) == 0)>
                        Inativo
                    </option>

                </select>

                @error('status')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>
        </div>

        <div class="col-12 col-md-8">
            <div class="form-group">
                <label>Descrição</label>
                <input class="form-control @error('descricao') is-invalid @enderror" type="text" name="descricao"
                    value="{{ old('descricao', optional($modelDisciplina)->descricao) }}" @disabled(isset($visualizar))>

                @error('descricao')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>
        </div>

        <div class="col-12 col-md-8">
            <div class="form-group">
                <label>Observação</label>

                <textarea class="form-control @error('observacao') is-invalid @enderror" name="observacao" rows="5"
                    @disabled(isset($visualizar))>{{ old('observacao', optional($modelDisciplina)->observacao) }}</textarea>

                @error('observacao')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>
        </div>

        <div class="col-12 col-md-8">

            @if (!isset($visualizar))
                <div class="col-auto mt-2">
                    <button type="submit" class="btn btn-primary">
                        {{ $botao }}
                    </button>

                    <a href="{{ route('disciplina.index') }}" class="btn btn-secondary">
                        Voltar
                    </a>
                </div>
            @else
                <div class="col-auto mt-2">
                    <a href="{{ route('disciplina.index') }}" class="btn btn-secondary">
                        Voltar
                    </a>
                </div>
            @endif
        </div>


    </div>

</div>
