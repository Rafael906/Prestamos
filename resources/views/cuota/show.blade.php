@extends('layouts.app')

@section('template_title')
    {{ $cuota->name ?? __('Show') . " " . __('Cuota') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Cuota</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('cuotas.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Prestamo:</strong>
                                    {{ $cuota->id_prestamo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Numero Cuota:</strong>
                                    {{ $cuota->numero_cuota }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha Vencimiento:</strong>
                                    {{ $cuota->fecha_vencimiento }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Monto Cuota:</strong>
                                    {{ $cuota->monto_cuota }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado:</strong>
                                    {{ $cuota->estado }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
