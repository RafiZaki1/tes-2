<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Repositories\ProductRepository;

class CheckStock extends Command
{
   
    protected $signature = 'products:check-stock';
    protected $description = 'Product habis terjual';

    protected $productRepo;

    public function __construct(ProductRepository $productRepo)
    {
        parent::__construct();
        $this->productRepo = $productRepo;
    }

    public function handle()
    {
        $emptyProducts = \App\Models\Product::where('stock', 0)->where('status: aktif');

        foreach($emptyProducts as $product) {
            $product->status = 'tidak aktif';
            $product->save();
            
             $this->info("Produk '" . $product->name . "' sudah habis terjual dan statusnya diubah menjadi 'tidak aktif'.");
        }
    }
}
