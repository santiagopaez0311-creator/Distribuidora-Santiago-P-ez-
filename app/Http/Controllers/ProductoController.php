<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        return ProductoResource::collection(Producto::paginate(10));
    }

    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());

        return (new ProductoResource($producto))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Producto $producto)
    {
        return new ProductoResource($producto);
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:120',
            'sku' => 'sometimes|required|string|max:60|unique:productos,sku,' . $producto->id,
            'precio_cop' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'activo' => 'sometimes|boolean',
        ]);

        $producto->update($datos);

        return new ProductoResource($producto);
    }

    public function destroy(Producto $producto)
{
    $producto->delete();

    return response('', 204)->header('Content-Type', 'application/json');
}
}