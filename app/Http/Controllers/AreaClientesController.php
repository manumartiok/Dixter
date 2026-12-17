<?php

namespace App\Http\Controllers;

use App\Models\ProductoCliente;
use Illuminate\Support\Facades\Auth;

/**
 * Área clientes: "Documentación de uso y posventa" (Figma: Zona privada). Muestra todas las líneas
 * de productos activas, en el orden del admin, con su foto, descripción, modelos, videos y descargables.
 */
class AreaClientesController extends Controller
{
    public function productos($productoId = null)
    {
        $cliente = Auth::guard('cliente')->user();

        $productos = ProductoCliente::where('active', true)->orderBy('orden')->orderBy('nombre')->get();

        $producto = $productoId
            ? $productos->firstWhere('id', (int) $productoId)
            : $productos->first();

        // Un producto inexistente o inactivo no se puede ver
        abort_if($productoId && !$producto, 404);

        return view('content.web.area-clientes', compact('cliente', 'productos', 'producto'));
    }
}
