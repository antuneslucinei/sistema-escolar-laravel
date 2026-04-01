<div class="col-12">

    <div class="row">

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label>Título</label>
                <input class="form-control @error('titulo') is-invalid @enderror"
                    type="text"
                    name="titulo"
                    value="{{ old('titulo', optional($modelCargo)->titulo) }}"
                    @disabled(isset($visualizar))>

                @error('titulo')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="col-12 col-md-2">
            <div class="form-group">
                <label>Status</label>
                <select class="form-control @error('status') is-invalid @enderror"
                    name="status"
                    @disabled(isset($visualizar))>

                    <option value="">-</option>

                    <option value="1"
                        @selected(old('status', optional($modelCargo)->status) == 1)>
                        Ativo
                    </option>

                    <option value="0"
                        @selected(old('status', optional($modelCargo)->status) == 0)>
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
                <input class="form-control @error('descricao') is-invalid @enderror"
                    type="text"
                    name="descricao"
                    value="{{ old('descricao', optional($modelCargo)->descricao) }}"
                    @disabled(isset($visualizar))>

                @error('descricao')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>
        </div>

        @if(!isset($visualizar))
        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">
                {{ $botao }}
            </button>

            <a href="{{ route('cargo.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </div>
        @else
        <div class="col-12 mt-3">
            <a href="{{ route('cargo.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </div>
        @endif

    </div>

</div>