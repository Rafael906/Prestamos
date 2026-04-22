<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="id_prestamo" class="form-label">{{ __('Id Prestamo') }}</label>
            <input type="text" name="id_prestamo" class="form-control @error('id_prestamo') is-invalid @enderror" value="{{ old('id_prestamo', $cuota?->id_prestamo) }}" id="id_prestamo" placeholder="Id Prestamo">
            {!! $errors->first('id_prestamo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="numero_cuota" class="form-label">{{ __('Numero Cuota') }}</label>
            <input type="text" name="numero_cuota" class="form-control @error('numero_cuota') is-invalid @enderror" value="{{ old('numero_cuota', $cuota?->numero_cuota) }}" id="numero_cuota" placeholder="Numero Cuota">
            {!! $errors->first('numero_cuota', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha_vencimiento" class="form-label">{{ __('Fecha Vencimiento') }}</label>
            <input type="text" name="fecha_vencimiento" class="form-control @error('fecha_vencimiento') is-invalid @enderror" value="{{ old('fecha_vencimiento', $cuota?->fecha_vencimiento) }}" id="fecha_vencimiento" placeholder="Fecha Vencimiento">
            {!! $errors->first('fecha_vencimiento', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="monto_cuota" class="form-label">{{ __('Monto Cuota') }}</label>
            <input type="text" name="monto_cuota" class="form-control @error('monto_cuota') is-invalid @enderror" value="{{ old('monto_cuota', $cuota?->monto_cuota) }}" id="monto_cuota" placeholder="Monto Cuota">
            {!! $errors->first('monto_cuota', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="estado" class="form-label">{{ __('Estado') }}</label>
            <input type="text" name="estado" class="form-control @error('estado') is-invalid @enderror" value="{{ old('estado', $cuota?->estado) }}" id="estado" placeholder="Estado">
            {!! $errors->first('estado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>