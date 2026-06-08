<?php

namespace App\Http\Controllers;

use App\Handlers\ProductHandler;
use App\Http\Requests\OrderRequest;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $productHandler;

    public function __construct(ProductHandler $productHandler)
    {
        $this->productHandler = $productHandler;
    }

   public function store(OrderRequest $request)
    {
        $data = $request->validated();
        $userId = $request->user()->id; 

        try {
            $receipt = $this->productHandler->buyProduct($data['product_id'], $data['quantity'], $userId);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil! Stok produk otomatis diperbarui.',
                'data'    => [
                    'nama_produk'      => $receipt['product_name'] ?? null,
                    'sisa_stok'        => $receipt['remaining_stock'] ?? null,
                    'jumlah_pembelian' => $receipt['purchased_quantity'] ?? null,
                    'id_pembeli'       => $receipt['buyer_id'] ?? null,
                    'status'           => $receipt['remaining_stock'] <= 0 ? 'stok tidak tersedia' : 'stok tersedia'
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}