<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactoRequest;
use App\Models\Contacto;

class ContactoController extends Controller
{
    public function index()
    {
        $contactos = Contacto::orderBy('nombre')->get();

        return response()->json($contactos);
    }

    public function store(ContactoRequest $request)
    {
        $contacto = Contacto::create($request->validated());

        return response()->json($contacto, 201);
    }

    public function show(Contacto $contacto)
    {
        return response()->json($contacto);
    }

    public function update(ContactoRequest $request, Contacto $contacto)
    {
        $contacto->update($request->validated());

        return response()->json($contacto);
    }

    public function destroy(Contacto $contacto)
    {
        $contacto->delete();

        return response()->json(null, 204);
    }
}