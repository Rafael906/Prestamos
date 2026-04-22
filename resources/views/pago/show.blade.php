@extends('layouts.app')

@section('template_title')
    {{ $pago->name ?? __('Show') . " " . __('Pago') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Pago</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('pagos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Prestamo:</strong>
                                    {{ $pago->id_prestamo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Monto Pago:</strong>
                                    {{ $pago->monto_pago }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Metodo Pago:</strong>
                                    {{ $pago->metodo_pago }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
