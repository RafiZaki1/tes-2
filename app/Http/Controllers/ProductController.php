<?php

namespace App\Http\Controllers;

use App\Handlers\ProductHandler; 
use App\Http\Requests\ProductRequest; 
use Illuminate\Http\Request;
use App\Repositories\ProductRepository;
use App\Http\Resources\tes;

class ProductController extends Controller
{
    protected $ProductHandler;
    protected $ProductRepository;

    public function __construct(ProductHandler $productHandler, ProductRepository $productRepository)
    {
        $this->ProductHandler = $productHandler;
        $this->ProductRepository = $productRepository;
    }

        public function index()
    {
        $products = $this->ProductHandler->getAllProducts();

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Admin belum mengisi products. Silahkan menunggu beberapa saat lagi',
                'data'    => []
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil',
            'data'    => tes::collection($products)
        ], 200);
    }
    
    public function store(ProductRequest $request)
    {
        $dataBersih = $request->validated();

        $product = $this->ProductHandler->createProduct($dataBersih);

        return response()->json([
            'success' => true,
            'message' => 'Produk baru berhasil ditambahkan',
            'data'    => tes::make($product)
        ], 201);
    }

    public function show($id)
    {
        $product = $this->ProductHandler->getProductById($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil',
            'data'    => tes::make($product)
        ], 200);
    }

    public function update(ProductRequest $request, $id)
    {
        $dataBersih = $request->validated();
        $product = $this->ProductHandler->updateProduct($id, $dataBersih);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data'    => tes::make($product)
        ], 200);
    }

    public function destroy($id)
    {
        $deleted = $this->ProductHandler->deleteProduct($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ], 200);
    }
}