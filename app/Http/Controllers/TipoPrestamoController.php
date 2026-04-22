<?php

namespace App\Http\Controllers;

use App\Models\TipoPrestamo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\TipoPrestamoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class TipoPrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $tipoPrestamos = TipoPrestamo::paginate();

        return view('tipo-prestamo.index', compact('tipoPrestamos'))
            ->with('i', ($request->input('page', 1) - 1) * $tipoPrestamos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $tipoPrestamo = new TipoPrestamo();

        return view('tipo-prestamo.create', compact('tipoPrestamo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TipoPrestamoRequest $request): RedirectResponse
    {
        TipoPrestamo::create($request->validated());

        return Redirect::route('tipo-prestamos.index')
            ->with('success', 'TipoPrestamo created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $tipoPrestamo = TipoPrestamo::find($id);

        return view('tipo-prestamo.show', compact('tipoPrestamo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $tipoPrestamo = TipoPrestamo::find($id);

        return view('tipo-prestamo.edit', compact('tipoPrestamo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TipoPrestamoRequest $request, TipoPrestamo $tipoPrestamo): RedirectResponse
    {
        $tipoPrestamo->update($request->validated());

        return Redirect::route('tipo-prestamos.index')
            ->with('success', 'TipoPrestamo updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        TipoPrestamo::find($id)->delete();

        return Redirect::route('tipo-prestamos.index')
            ->with('success', 'TipoPrestamo deleted successfully');
    }
}
