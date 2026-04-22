@extends('layouts.app')

@section('template_title')
    {{ $prestamo->name ?? __('Show') . " " . __('Prestamo') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Prestamo</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('prestamos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Cliente:</strong>
                                    {{ $prestamo->id_cliente }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Tipo Prestamo:</strong>
                                    {{ $prestamo->id_tipo_prestamo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Monto:</strong>
                                    {{ $prestamo->monto }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha Prestamo:</strong>
                                    {{ $prestamo->fecha_prestamo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado:</strong>
                                    {{ $prestamo->estado }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
