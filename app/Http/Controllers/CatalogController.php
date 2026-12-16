<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\Packaging;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function storeChannel(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:channels,name',
        ]);

        Channel::create([
            'name' => $request->name,
        ]);

        return redirect()->route('dashboard')->with([
            'success' => '¡Nuevo Canal/Ruta agregado exitosamente!',
            'tab'     => 'catalogo',
        ]);
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'size'         => 'required|string|max:255',
            'packaging_id' => 'required|exists:packagings,id',
        ]);

        Product::create([
            'name'         => $request->name,
            'size'         => $request->size,
            'packaging_id' => $request->packaging_id,
        ]);

        return redirect()->route('dashboard')->with([
            'success' => '¡Nueva bebida agregada!',
            'tab'     => 'precios',
        ]);
    }

    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'size'         => 'required|string|max:255',
            'packaging_id' => 'required|exists:packagings,id',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'name'         => $request->name,
            'size'         => $request->size,
            'packaging_id' => $request->packaging_id,
        ]);

        return redirect()->route('dashboard')->with([
            'success' => '¡Bebida actualizada correctamente!',
            'tab'     => 'precios',
        ]);
    }

    public function destroyProduct($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('dashboard')->with([
            'success' => '¡Producto eliminado del sistema!',
            'tab'     => 'precios',
        ]);
    }

    public function storePackaging(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Packaging::create([
            'name' => $request->name,
        ]);

        return redirect()->route('dashboard')->with([
            'success' => '¡Nuevo tipo de envase agregado!',
            'tab'     => 'catalogo',
        ]);
    }

    public function destroyPackaging($id)
    {
        Packaging::findOrFail($id)->delete();

        return redirect()->route('dashboard')->with([
            'success' => '¡Envase eliminado!',
            'tab'     => 'catalogo',
        ]);
    }
}