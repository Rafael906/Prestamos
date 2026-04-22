<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="id_prestamo" class="form-label">{{ __('Id Prestamo') }}</label>
            <input type="text" name="id_prestamo" class="form-control @error('id_prestamo') is-invalid @enderror" value="{{ old('id_prestamo', $pago?->id_prestamo) }}" id="id_prestamo" placeholder="Id Prestamo">
            {!! $errors->first('id_prestamo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="monto_pago" class="form-label">{{ __('Monto Pago') }}</label>
            <input type="text" name="monto_pago" class="form-control @error('monto_pago') is-invalid @enderror" value="{{ old('monto_pago', $pago?->monto_pago) }}" id="monto_pago" placeholder="Monto Pago">
            {!! $errors->first('monto_pago', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="metodo_pago" class="form-label">{{ __('Metodo Pago') }}</label>
            <input type="text" name="metodo_pago" class="form-control @error('metodo_pago') is-invalid @enderror" value="{{ old('metodo_pago', $pago?->metodo_pago) }}" id="metodo_pago" placeholder="Metodo Pago">
            {!! $errors->first('metodo_pago', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>