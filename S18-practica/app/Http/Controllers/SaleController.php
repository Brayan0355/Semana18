<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            DB::beginTransaction();

            // Usar lockForUpdate para evitar condiciones de carrera (opcional pero recomendado)
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            if ($product->stock < $validated['quantity']) {
                DB::rollBack();
                return response()->json(['message' => 'Stock insuficiente para esta venta.'], 400);
            }

            $total = $product->price * $validated['quantity'];

            // Crear la venta
            $sale = Sale::create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'total' => $total,
            ]);

            // Reducir stock
            $product->stock -= $validated['quantity'];
            $product->save();

            DB::commit();

            return response()->json([
                'message' => 'Venta registrada exitosamente',
                'sale' => $sale
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al registrar la venta', 'error' => $e->getMessage()], 500);
        }
    }
}
