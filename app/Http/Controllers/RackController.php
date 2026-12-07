<?php

namespace App\Http\Controllers;

use App\Models\Rack;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RackController extends Controller
{
    /**
     * DAFTAR MASTER RAK
     */
    public function index(Request $request)
    {
        $query = Rack::with('location')
            ->withCount('itemStocks');

        // PENCARIAN
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // FILTER AREA
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        // FILTER STATUS RAK
        if ($request->status === 'terpakai') {
            $query->whereHas('itemStocks');
        } elseif ($request->status === 'belum_terpakai') {
            $query->whereDoesntHave('itemStocks');
        }

        // DATA TABEL
        $racks = $query
            ->orderBy('location_id')
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        // DATA LOKASI
        $locations = Location::whereIn('code', [
            'GUDANG',
            'BENGKEL'
        ])->orderBy('name')->get();

        // RINGKASAN
        $totalRacks = Rack::count();

        $usedRacks = Rack::whereHas('itemStocks')->count();

        $unusedRacks = Rack::whereDoesntHave('itemStocks')->count();

        // DATA RAK YANG AKAN DIEDIT
        $editingRack = null;

        if ($request->filled('edit')) {
            $editingRack = Rack::with('location')
                ->findOrFail($request->edit);
        }

        // STATUS MODAL
        $showModal = $request->query('modal') === 'create'
            || $editingRack !== null;

        return view('rak.index', compact(
            'racks',
            'locations',
            'totalRacks',
            'usedRacks',
            'unusedRacks',
            'editingRack',
            'showModal'
        ));
    }


    /**
     * MEMBUKA MODAL TAMBAH RAK
     */
    public function create()
    {
        return redirect()->route('gudang.rak.index', [
            'modal' => 'create'
        ]);
    }


    /**
     * MENYIMPAN RAK BARU
     */
    public function store(Request $request)
    {
        // NORMALISASI INPUT
        $request->merge([
            'code' => Str::upper(trim((string) $request->code)),
            'name' => trim((string) $request->name),
        ]);

        $validated = $request->validate([

            'location_id' => [
                'required',
                'integer',
                Rule::exists('locations', 'id')->where(
                    fn ($q) => $q->whereIn('code', [
                        'GUDANG',
                        'BENGKEL'
                    ])
                ),
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('racks', 'code')
                    ->where(fn ($q) => $q->where(
                        'location_id',
                        $request->location_id
                    )),
            ],

            'name' => [
                'required',
                'string',
                'max:100'
            ],

            'description' => [
                'nullable',
                'string'
            ],

        ], [
            'location_id.required' => 'Area penyimpanan wajib dipilih.',
            'location_id.exists' => 'Area penyimpanan tidak valid.',
            'code.required' => 'Kode rak wajib diisi.',
            'code.unique' => 'Kode rak sudah digunakan pada lokasi tersebut.',
            'name.required' => 'Nama rak wajib diisi.',
        ]);

        Rack::create($validated);

        return redirect()
            ->route('gudang.rak.index')
            ->with('success', 'Rak berhasil ditambahkan.');
    }


    /**
     * MEMBUKA MODAL UBAH RAK
     */
    public function edit(Rack $rack)
    {
        return redirect()->route('gudang.rak.index', [
            'edit' => $rack->id
        ]);
    }


    /**
     * MEMPERBARUI DATA RAK
     */
    public function update(Request $request, Rack $rack)
    {
        $request->merge([
            'code' => Str::upper(trim((string) $request->code)),
            'name' => trim((string) $request->name),
        ]);

        $validated = $request->validate([

            'location_id' => [
                'required',
                'integer',
                Rule::exists('locations', 'id')->where(
                    fn ($q) => $q->whereIn('code', [
                        'GUDANG',
                        'BENGKEL'
                    ])
                ),
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('racks', 'code')
                    ->where(fn ($q) => $q->where(
                        'location_id',
                        $request->location_id
                    ))
                    ->ignore($rack->id),
            ],

            'name' => [
                'required',
                'string',
                'max:100'
            ],

            'description' => [
                'nullable',
                'string'
            ],

        ], [
            'location_id.required' => 'Area penyimpanan wajib dipilih.',
            'location_id.exists' => 'Area penyimpanan tidak valid.',
            'code.unique' => 'Kode rak sudah digunakan pada lokasi tersebut.',
            'name.required' => 'Nama rak wajib diisi.',
        ]);

        // LOKASI TIDAK BOLEH DIUBAH JIKA RAK SUDAH TERHUBUNG
        if (
            (int) $validated['location_id'] !== (int) $rack->location_id
            && $rack->itemStocks()->exists()
        ) {
            throw ValidationException::withMessages([
                'location_id' => 'Lokasi rak tidak dapat diubah karena sudah terhubung dengan data stok barang.'
            ]);
        }

        $rack->update($validated);

        return redirect()
            ->route('gudang.rak.index')
            ->with('success', 'Data rak berhasil diperbarui.');
    }


    /**
     * MENGHAPUS RAK
     */
    public function destroy(Rack $rack)
    {
        // CEK APAKAH RAK MASIH DIGUNAKAN
        if ($rack->itemStocks()->exists()) {
            return redirect()
                ->route('gudang.rak.index')
                ->with(
                    'error',
                    'Rak tidak dapat dihapus karena masih terhubung dengan data stok barang.'
                );
        }

        try {
            $rack->delete();

            return redirect()
                ->route('gudang.rak.index')
                ->with('success', 'Rak berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {

            return redirect()
                ->route('gudang.rak.index')
                ->with(
                    'error',
                    'Rak tidak dapat dihapus karena masih digunakan oleh data lain.'
                );
        }
    }
}
