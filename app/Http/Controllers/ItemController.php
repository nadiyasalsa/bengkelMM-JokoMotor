<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Rack;
use App\Models\Location;
use App\Models\ItemStock;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    /**
     * MENGAMBIL LOKASI GUDANG DAN BENGKEL
     */
    private function getInventoryLocations()
    {
        $locations = Location::whereIn('code', [
            'GUDANG',
            'BENGKEL'
        ])->get()->keyBy('code');

        if (
            !$locations->has('GUDANG') ||
            !$locations->has('BENGKEL')
        ) {
            throw ValidationException::withMessages([
                'location' => 'Data lokasi Gudang dan Area Bengkel belum lengkap.'
            ]);
        }

        return $locations;
    }


    /**
     * MEMASTIKAN RAK SESUAI DENGAN LOKASI
     */
    private function validateRackLocation($validated, $locations)
    {
        $rackFields = [
            'GUDANG' => 'rack_gudang_id',
            'BENGKEL' => 'rack_bengkel_id'
        ];

        foreach ($rackFields as $locationCode => $field) {

            $rackId = $validated[$field] ?? null;

            if ($rackId !== null) {

                $valid = Rack::where('id', $rackId)
                    ->where(
                        'location_id',
                        $locations[$locationCode]->id
                    )
                    ->exists();

                if (!$valid) {
                    throw ValidationException::withMessages([
                        $field => 'Rak tidak sesuai dengan lokasi penyimpanan.'
                    ]);
                }
            }
        }
    }


    /**
     * DAFTAR MASTER DATA BARANG
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'rack_id' => 'nullable|integer|exists:racks,id',
            'condition' => 'nullable|in:all,habis,lokasi_kosong,minimum,aman',
        ]);

        $query = Item::with([
            'stocks.location',
            'stocks.rack',
            'vehicleTypes'
        ]);

        // PENCARIAN
        if (!empty($filters['search'])) {

            $search = $filters['search'];

            $query->where(function ($q) use ($search) {

                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%");

            });
        }

        // FILTER RAK
        if (!empty($filters['rack_id'])) {

            $query->whereHas('stocks', function ($q) use ($filters) {
                $q->where('rack_id', $filters['rack_id']);
            });
        }

        $allItems = $query->orderBy('name')->get();

        // FILTER KONDISI STOK
        $condition = $filters['condition'] ?? 'all';

        if ($condition !== 'all') {

            $allItems = $allItems->filter(function ($item) use ($condition) {

                $gudang = $item->stocks->first(
                    fn($s) => $s->location?->code === 'GUDANG'
                );

                $bengkel = $item->stocks->first(
                    fn($s) => $s->location?->code === 'BENGKEL'
                );

                $g = (int) ($gudang?->quantity ?? 0);
                $b = (int) ($bengkel?->quantity ?? 0);

                $minimumGudang = (int) ($gudang?->minimum_stock ?? 0);
                $minimumBengkel = (int) ($bengkel?->minimum_stock ?? 0);

                $habis = $g === 0 && $b === 0;

                $lokasiKosong = !$habis && ($g === 0 || $b === 0);

                $stokMinimum =
                    ($minimumGudang > 0 && $g <= $minimumGudang)
                    ||
                    ($minimumBengkel > 0 && $b <= $minimumBengkel);

                return match ($condition) {

                    'habis' => $habis,

                    'lokasi_kosong' => $lokasiKosong,

                    'minimum' => !$habis && !$lokasiKosong && $stokMinimum,

                    'aman' => !$habis && !$lokasiKosong && !$stokMinimum,

                    default => true,
                };
            })->values();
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
                'query' => $request->query()
            ]
        );

        // RINGKASAN
        $totalItems = Item::count();

        $lowStockItems = ItemStock::where('minimum_stock', '>', 0)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->distinct()
            ->count('item_id');

        // DATA FILTER DAN MODAL
        $racks = Rack::with('location')
            ->whereHas('location', function ($q) {
                $q->whereIn('code', ['GUDANG', 'BENGKEL']);
            })
            ->orderBy('code')
            ->get();

        $vehicleTypes = VehicleType::orderBy('name')->get();

        $gudangLocation = Location::where('code', 'GUDANG')->first();

        $bengkelLocation = Location::where('code', 'BENGKEL')->first();

        return view('barang.index', compact(
            'items',
            'totalItems',
            'lowStockItems',
            'racks',
            'vehicleTypes',
            'gudangLocation',
            'bengkelLocation'
        ));
    }


    /**
     * FORM TAMBAH BARANG
     */
    public function create()
    {
        $locations = $this->getInventoryLocations();

        $vehicleTypes = VehicleType::orderBy('name')->get();

        $racks = Rack::with('location')
            ->whereIn('location_id', $locations->pluck('id'))
            ->orderBy('code')
            ->get();

        return view('barang.create', compact(
            'locations',
            'vehicleTypes',
            'racks'
        ));
    }


    /**
     * SIMPAN BARANG BARU
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'code' => 'required|string|max:50|unique:items,code',

            'part_number' => 'required|string|max:100|unique:items,part_number',

            'name' => 'required|string|max:150',

            'unit' => 'required|string|max:30',

            'minimum_stock_gudang' => 'required|integer|min:0',

            'minimum_stock_bengkel' => 'required|integer|min:0',

            'rack_gudang_id' => 'required|integer|exists:racks,id',

            'vehicle_types' => 'nullable|string|max:500',

        ]);

        // AMBIL DATA LOKASI
        $locations = Location::whereIn('code', [
            'GUDANG',
            'BENGKEL'
        ])->get()->keyBy('code');

        if ($locations->count() !== 2) {

            throw ValidationException::withMessages([
                'location' => 'Data lokasi Gudang dan Bengkel belum lengkap.'
            ]);

        }

        // VALIDASI RAK HARUS BERASAL DARI GUDANG
        $rackGudang = Rack::find($validated['rack_gudang_id']);

        if (
            !$rackGudang ||
            (int) $rackGudang->location_id !==
            (int) $locations['GUDANG']->id
        ) {

            throw ValidationException::withMessages([
                'rack_gudang_id' => 'Pilih rak yang berada di Gudang.'
            ]);

        }

        // PISAHKAN TIPE KENDARAAN BERDASARKAN KOMA
        $vehicleNames = collect(
            explode(',', $validated['vehicle_types'] ?? '')
        )
            ->map(fn($name) => trim($name))
            ->filter()
            ->unique(fn($name) => mb_strtolower($name))
            ->values();

        DB::transaction(function () use (
            $validated,
            $locations,
            $rackGudang,
            $vehicleNames
        ) {

            // SIMPAN MASTER BARANG
            $item = Item::create([

                'code' => $validated['code'],

                'part_number' => $validated['part_number'],

                'name' => $validated['name'],

                'unit' => $validated['unit'],

                'description' => null,

            ]);


            // SIMPAN TIPE KENDARAAN
            $vehicleIds = $vehicleNames->map(function ($name) {

                // Cek apakah tipe kendaraan sudah tersedia
                $vehicle = VehicleType::whereRaw(
                    'LOWER(name) = ?',
                    [mb_strtolower($name)]
                )->first();

                if (!$vehicle) {

                    // Buat kode otomatis dari nama kendaraan
                    $baseCode = Str::upper(
                        Str::slug($name, '-')
                    );

                    if ($baseCode === '') {
                        $baseCode = 'VEHICLE';
                    }

                    $code = $baseCode;
                    $counter = 2;

                    // Pastikan kode tidak duplikat
                    while (VehicleType::where('code', $code)->exists()) {

                        $code = $baseCode . '-' . $counter;

                        $counter++;

                    }

                    // Simpan tipe kendaraan beserta kodenya
                    $vehicle = VehicleType::create([
                        'code' => $code,
                        'name' => $name,
                    ]);
                }

                return $vehicle->id;

            })->all();


            // STOK GUDANG
            $item->stocks()->create([

                'location_id' => $locations['GUDANG']->id,

                'rack_id' => $rackGudang->id,

                'quantity' => 0,

                'minimum_stock' =>
                    $validated['minimum_stock_gudang'],

            ]);


            // STOK AREA BENGKEL
            $item->stocks()->create([

                'location_id' => $locations['BENGKEL']->id,

                'rack_id' => null,

                'quantity' => 0,

                'minimum_stock' => 0,

            ]);

        });

        return redirect()
            ->route('gudang.barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');

    }


    /**
     * HAPUS BARANG SECARA AMAN
     */
    public function destroy(Item $item)
    {
        // Barang tidak boleh dihapus jika masih ada stok
        $hasStock = $item->stocks()
            ->where('quantity', '>', 0)
            ->exists();

        if ($hasStock) {

            return redirect()
                ->route('gudang.barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena masih memiliki stok di Gudang atau Area Bengkel.');

        }

        // Soft delete: data dan catatan stok tetap tersimpan
        $item->delete();

        return redirect()
            ->route('gudang.barang.index')
            ->with('success', 'Barang berhasil dihapus dari daftar aktif.');
    }
}
