<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::query()->with('creator:id,name,last_name')->latest()->paginate(5);

        return view(
            'admin.suppliers',
            compact('suppliers')
        );
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
       $data = $this->validateSupplier($request, 'supplier');

       $supplier = new Supplier();
       $supplier->fill($data);
       $supplier->created_by = $request->user()->id;
       $supplier->save();

       return to_route('admin.proveedores.index')->with('success', 'Proveedor añadido correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        //
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $data = $this->validateSupplier(
            $request,
            'supplier-edit-'.$supplier->getKey()
        );

        $supplier->update($data);

        return to_route('admin.proveedores.index')->with('success', 'Proveedor actualizado correctamente');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return to_route('admin.proveedores.index')->with('success', 'Proveedor eliminado correctamente');
    }

    private function validateSupplier(Request $request, string $bag): array
    {
        return $request->validateWithBag($bag, [
            'name' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'url:http,https', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Escribe el nombre del proveedor.',
            'string' => 'El campo :attribute debe ser texto.',
            'max.string' => 'El campo :attribute no debe superar los :max caracteres.',
            'website.url' => 'Escribe una URL válida que comience con http:// o https://.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'is_active.required' => 'Selecciona el estado del proveedor.',
            'is_active.boolean' => 'Selecciona un estado válido.',
        ], [
            'name' => 'nombre',
            'website' => 'página web',
            'phone' => 'teléfono',
            'email' => 'correo electrónico',
            'is_active' => 'estado',
        ]);
    }
}
