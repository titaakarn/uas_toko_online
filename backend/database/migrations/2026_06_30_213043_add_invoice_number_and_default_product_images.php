<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->unique()->after('id');
        });

        DB::table('orders')
            ->orderBy('id')
            ->get(['id', 'created_at'])
            ->each(function ($order) {
                $date = $order->created_at
                    ? date('Ymd', strtotime($order->created_at))
                    : date('Ymd');

                DB::table('orders')
                    ->where('id', $order->id)
                    ->update(['invoice_number' => sprintf('INV-%s-%05d', $date, $order->id)]);
            });

        $images = [
            'smartphone-pro-x' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=900&q=80',
            'wireless-headphone-premium' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80',
            'kaos-oversized-katun' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80',
            'jaket-hoodie-fleece' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=900&q=80',
            'kopi-susu-gula-aren-1l' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80',
            'keripik-singkong-pedas' => 'https://images.unsplash.com/photo-1566478989037-eec170784d0b?auto=format&fit=crop&w=900&q=80',
        ];

        foreach ($images as $slug => $imageUrl) {
            DB::table('products')
                ->where('slug', $slug)
                ->whereNull('image_path')
                ->update(['image_path' => $imageUrl]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);
            $table->dropColumn('invoice_number');
        });
    }
};
