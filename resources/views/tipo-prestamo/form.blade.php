<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="nombre" class="form-label">{{ __('Nombre') }}</label>
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $tipoPrestamo?->nombre) }}" id="nombre" placeholder="Nombre">
            {!! $errors->first('nombre', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="interes" class="form-label">{{ __('Interes') }}</label>
            <input type="text" name="interes" class="form-control @error('interes') is-invalid @enderror" value="{{ old('interes', $tipoPrestamo?->interes) }}" id="interes" placeholder="Interes">
            {!! $errors->first('interes', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="plazo_meses" class="form-label">{{ __('Plazo Meses') }}</label>
            <input type="text" name="plazo_meses" class="form-control @error('plazo_meses') is-invalid @enderror" value="{{ old('plazo_meses', $tipoPrestamo?->plazo_meses) }}" id="plazo_meses" placeholder="Plazo Meses">
            {!! $errors->first('plazo_meses', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="descripcion" class="form-label">{{ __('Descripcion') }}</label>
            <input type="text" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion', $tipoPrestamo?->descripcion) }}" id="descripcion" placeholder="Descripcion">
            {!! $errors->first('descripcion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>