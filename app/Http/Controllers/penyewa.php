<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helpers\SortHelper;

class penyewa extends Controller
{
    public function penyewa(Request $request)
    {
        // AMBIL DATA SEBAGAI OBJECT
        $items = Item::select('id', 'name', 'description', 'price_per_day', 'image_url')->get();

        $sort = $request->query('sort');

        // -----------------------------
        // 1️⃣ FILTER HARGA (QuickSort)
        // -----------------------------
        if ($sort === 'asc' || $sort === 'desc') {

            $prices = $items->pluck('price_per_day')->toArray();

            if ($sort === 'asc') {
                $sortedKeys = SortHelper::quickSort($prices); // Harga murah -> mahal
            } else {
                $sortedKeys = SortHelper::quickSortDesc($prices); // Harga mahal -> murah
            }

            // Susun ulang OBJECT item berdasar harga
            $items = collect($sortedKeys)->map(function($price) use ($items) {
                return $items->firstWhere('price_per_day', $price);
            });
        }

        // -----------------------------
        // 2️⃣ FILTER NAMA (A-Z / Z-A)
        // -----------------------------
        if ($sort === 'az') {
            $items = $items->sortBy('name')->values();
        }

        if ($sort === 'za') {
            $items = $items->sortByDesc('name')->values();
        }

        return view('penyewa.layout', ['lihat' => $items]);
    }

    public function rental(Request $request)
    {
        DB::beginTransaction();

        try {
            $rental = new Rental();
            $rental->user_id = Auth::user()->id;
            $rental->save();

            $item_ids = $request->item_id ?? [];
            $rental->items()->attach($item_ids);

            DB::commit();
            return redirect()->route('penyewa')->with('success', 'Pemesanan berhasil! Silakan lakukan pembayaran.');
        } catch (\Exception $e) {

            DB::rollBack();
            return redirect()->route('penyewa')->with('error', 'Pemesanan gagal! Silakan coba lagi. Error: ' . $e->getMessage());
        }
    }
}
