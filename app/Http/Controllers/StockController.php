<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemStock;
use App\Models\Location;
use App\Models\Rack;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class StockController extends Controller
{
    /**
     * HALAMAN STOK PER LOKASI
     */
    public function index(Request $request)
    {
        // AMBIL LOKASI
        $locations = Location::whereIn('code', [
            'GUDANG',
            'BENGKEL',
        ])->get()->keyBy('code');

        $gudang = $locations->get('GUDANG');
        $bengkel = $locations->get('BENGKEL');

        if (! $gudang || ! $bengkel) {
            return redirect()
                ->route('gudang.dashboard')
                ->with('error', 'Data lokasi Gudang dan Area Bengkel belum lengkap.');
        }

        // QUERY BARANG
        $query = Item::with([
            'stocks.location',
            'stocks.rack',
        ]);

        // PENCARIAN
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%");
            });
        }

        // FILTER LOKASI
        if ($request->filled('location_id')) {
            $query->whereHas('stocks', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        // FILTER RAK
        if ($request->filled('rack_id')) {
            $query->whereHas('stocks', function ($q) use ($request) {
                $q->where('rack_id', $request->rack_id);
            });
        }

        // AMBIL DATA BARANG
        $allItems = $query->orderBy('name')->get();

        // HITUNG STOK MASING-MASING LOKASI
        $allItems = $allItems->map(function ($item) use ($gudang, $bengkel) {

            $gudangStock = $item->stocks->firstWhere(
                'location_id',
                $gudang->id
            );

            $bengkelStock = $item->stocks->firstWhere(
                'location_id',
                $bengkel->id
            );

            $g = (int) ($gudangStock?->quantity ?? 0);
            $b = (int) ($bengkelStock?->quantity ?? 0);

            $minimumGudang = (int) ($gudangStock?->minimum_stock ?? 0);
            $minimumBengkel = (int) ($bengkelStock?->minimum_stock ?? 0);

            $minimum = $minimumGudang + $minimumBengkel;

            // KONDISI STOK
            if ($g === 0 && $b === 0) {
                $condition = 'habis';
                $conditionLabel = 'Stok habis';
            } elseif (
                ($g === 0 && $b > 0) ||
                ($b === 0 && $g > 0)
            ) {
                $condition = 'lokasi_kosong';
                $conditionLabel = 'Salah satu lokasi kosong';
            } elseif (($g + $b) <= $minimum) {
                $condition = 'minimum';
                $conditionLabel = 'Stok total di bawah minimum';
            } else {
                $condition = 'aman';
                $conditionLabel = 'Stok aman';
            }

            // DATA TAMBAHAN UNTUK TABEL
            $item->setAttribute('gudang_quantity', $g);
            $item->setAttribute('bengkel_quantity', $b);

            $item->setAttribute('minimum_gudang', $minimumGudang);
            $item->setAttribute('minimum_bengkel', $minimumBengkel);
            $item->setAttribute('total_minimum', $minimum);

            $item->setAttribute(
                'gudang_rack_code',
                $gudangStock?->rack?->code
            );

            $item->setAttribute(
                'bengkel_rack_code',
                $bengkelStock?->rack?->code
            );

            $item->setAttribute('condition_key', $condition);
            $item->setAttribute('condition_label', $conditionLabel);

            return $item;
        });

        // RINGKASAN
        $totalItems = Item::count();

        $totalGudang = ItemStock::where(
            'location_id',
            $gudang->id
        )->sum('quantity');

        $totalBengkel = ItemStock::where(
            'location_id',
            $bengkel->id
        )->sum('quantity');

        // Barang yang memiliki minimal satu lokasi dengan stok nol
        $zeroStockItems = Item::whereHas('stocks', function ($q) use ($gudang) {
            $q->where('location_id', $gudang->id)
                ->where('quantity', 0);
        })
            ->orWhereHas('stocks', function ($q) use ($bengkel) {
                $q->where('location_id', $bengkel->id)
                    ->where('quantity', 0);
            })
            ->count();

        // FILTER KONDISI
        $condition = $request->input('condition');

        if ($condition && $condition !== 'all') {
            $allItems = $allItems
                ->filter(function ($item) use ($condition) {
                    return $item->condition_key === $condition;
                })
                ->values();
        }

        // PAGINATION
        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $items = new LengthAwarePaginator(
            $allItems->forPage($page, $perPage)->values(),
            $allItems->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // DATA FILTER
        $racks = Rack::with('location')
            ->whereIn('location_id', [
                $gudang->id,
                $bengkel->id,
            ])
            ->orderBy('code')
            ->get();

        return view('stok-lokasi.index', compact(
            'items',
            'totalItems',
            'totalGudang',
            'totalBengkel',
            'zeroStockItems',
            'locations',
            'racks',
            'gudang',
            'bengkel'
        ));
    }

    /**
     * DETAIL STOK BARANG
     */
    public function show(Item $item)
    {
        $item->load([
            'stocks.location',
            'stocks.rack',
            'vehicleTypes',
        ]);

        $totalStock = $item->stocks->sum('quantity');

        $totalMinimum = $item->stocks->sum('minimum_stock');

        return view('stok-lokasi.show', compact(
            'item',
            'totalStock',
            'totalMinimum'
        ));
    }
}
