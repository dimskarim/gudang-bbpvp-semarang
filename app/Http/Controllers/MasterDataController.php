<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Employee;
use App\Models\Item;
use App\Models\Location;
use App\Models\Receipt;
use App\Models\Supplier;
use App\Models\Unit;
use App\Services\WarehouseService;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function __construct(private WarehouseService $warehouse)
    {
    }

    // --- Barang ---
    public function items()
    {
        $items = Item::with(['category', 'unit', 'location'])->orderBy('kode')->get();
        $categories = Category::where('status', 'aktif')->orderBy('nama')->get();
        $units = Unit::where('status', 'aktif')->orderBy('nama')->get();
        $locations = Location::where('status', 'aktif')->orderBy('nama')->get();

        return view('admin-gudang.master.barang.daftar', compact('items', 'categories', 'units', 'locations'));
    }

    public function storeItem(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:items,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'spek' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'lokasi_nama' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        if (empty($data['location_id']) && !empty($data['lokasi_nama'])) {
            $data['location_id'] = $this->warehouse->resolveLocation(null, $data['lokasi_nama'])->id;
        }
        unset($data['lokasi_nama']);

        $item = Item::create($data);
        $this->warehouse->log('Data Master', 'Tambah Barang', 'Menambahkan barang ' . $item->kode . ' (' . $item->nama . ')', null, $item->toArray());

        return back()->with('success', 'Barang ' . $item->nama . ' berhasil ditambahkan.');
    }

    public function updateItem(Request $request, Item $item)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:items,kode,' . $item->id],
            'nama' => ['required', 'string', 'max:255'],
            'spek' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'lokasi_nama' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        if (!empty($data['lokasi_nama'])) {
            $data['location_id'] = $this->warehouse->resolveLocation(null, $data['lokasi_nama'])->id;
        }
        unset($data['lokasi_nama']);

        $before = $item->toArray();
        $item->update($data);
        $this->warehouse->log('Data Master', 'Ubah Barang', 'Memperbarui barang ' . $item->kode . ' (' . $item->nama . ')', $before, $item->fresh()->toArray());

        return back()->with('success', 'Data barang ' . $item->nama . ' berhasil diperbarui.');
    }

    public function toggleItem(Item $item)
    {
        $before = ['status' => $item->status];
        $newStatus = $item->status === 'aktif' ? 'nonaktif' : 'aktif';
        $item->update(['status' => $newStatus]);
        $this->warehouse->log('Data Master', 'Perubahan Status', 'Mengubah status ' . $item->nama . ' menjadi ' . $newStatus, $before, ['status' => $newStatus]);

        return back()->with('success', 'Status barang ' . $item->nama . ' diubah menjadi ' . $newStatus . '.');
    }

    // --- Kategori & Satuan ---
    public function categoriesUnits(Request $request)
    {
        $tab = $request->query('tab', 'kategori');
        $categories = Category::orderBy('kode')->get();
        $units = Unit::orderBy('kode')->get();

        return view('admin-gudang.master.kategori-satuan.daftar', compact('tab', 'categories', 'units'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:categories,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);
        $cat = Category::create($data);
        $this->warehouse->log('Data Master', 'Tambah Kategori', 'Menambahkan kategori ' . $cat->nama);

        return redirect()->route('master.categories-units', ['tab' => 'kategori'])->with('success', 'Kategori berhasil disimpan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:categories,kode,' . $category->id],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);
        $category->update($data);
        $this->warehouse->log('Data Master', 'Ubah Kategori', 'Memperbarui kategori ' . $category->nama);

        return redirect()->route('master.categories-units', ['tab' => 'kategori'])->with('success', 'Kategori berhasil diperbarui.');
    }

    public function storeUnit(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:units,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'simbol' => ['required', 'string', 'max:30'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);
        $unit = Unit::create($data);
        $this->warehouse->log('Data Master', 'Tambah Satuan', 'Menambahkan satuan ' . $unit->nama);

        return redirect()->route('master.categories-units', ['tab' => 'satuan'])->with('success', 'Satuan berhasil disimpan.');
    }

    public function updateUnit(Request $request, Unit $unit)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:units,kode,' . $unit->id],
            'nama' => ['required', 'string', 'max:255'],
            'simbol' => ['required', 'string', 'max:30'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);
        $unit->update($data);
        $this->warehouse->log('Data Master', 'Ubah Satuan', 'Memperbarui satuan ' . $unit->nama);

        return redirect()->route('master.categories-units', ['tab' => 'satuan'])->with('success', 'Satuan berhasil diperbarui.');
    }

    // --- Penyedia ---
    public function suppliers()
    {
        $suppliers = Supplier::orderBy('kode')->get();

        return view('admin-gudang.master.penyedia.daftar', compact('suppliers'));
    }

    public function storeSupplier(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:suppliers,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'telp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'ket' => ['nullable', 'string', 'max:255'],
        ]);
        $sup = Supplier::create(array_merge($data, ['status' => 'aktif']));
        $this->warehouse->log('Data Master', 'Tambah Penyedia', 'Menambahkan penyedia ' . $sup->nama);

        return back()->with('success', 'Data penyedia ' . $sup->nama . ' berhasil disimpan.');
    }

    public function updateSupplier(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:suppliers,kode,' . $supplier->id],
            'nama' => ['required', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'telp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'ket' => ['nullable', 'string', 'max:255'],
        ]);
        $supplier->update($data);
        $this->warehouse->log('Data Master', 'Ubah Penyedia', 'Memperbarui penyedia ' . $supplier->nama);

        return back()->with('success', 'Data penyedia ' . $supplier->nama . ' berhasil diperbarui.');
    }

    // --- Pegawai ---
    public function employees()
    {
        $employees = Employee::orderBy('id')->get();

        return view('admin-gudang.master.pegawai.daftar', compact('employees'));
    }

    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'nip' => ['nullable', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'golongan' => ['nullable', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:255'],
            'peran' => ['nullable', 'string', 'max:100'],
            'telp' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);
        $data['bidang'] = $data['unit'] ?? '-';
        $data['golongan'] = $data['golongan'] ?: '-';
        $data['peran'] = ($data['peran'] && $data['peran'] !== 'Tidak Ditentukan') ? $data['peran'] : '-';
        $emp = Employee::create($data);
        $this->warehouse->log('Data Master', 'Tambah Pegawai', 'Menambahkan pegawai ' . $emp->nama);

        return back()->with('success', 'Data pegawai ' . $emp->nama . ' berhasil disimpan.');
    }

    public function updateEmployee(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'nip' => ['nullable', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'golongan' => ['nullable', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:255'],
            'peran' => ['nullable', 'string', 'max:100'],
            'telp' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);
        $data['bidang'] = $data['unit'] ?? $employee->bidang;
        $data['golongan'] = $data['golongan'] ?: '-';
        $data['peran'] = ($data['peran'] && $data['peran'] !== 'Tidak Ditentukan') ? $data['peran'] : '-';
        $employee->update($data);
        $this->warehouse->log('Data Master', 'Ubah Pegawai', 'Memperbarui pegawai ' . $employee->nama);

        return back()->with('success', 'Data pegawai ' . $employee->nama . ' berhasil diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        if (Item::where('category_id', $category->id)->exists()) {
            return back()->withErrors(['category' => 'Kategori ' . $category->nama . ' masih digunakan oleh data barang.']);
        }
        $nama = $category->nama;
        $category->delete();
        $this->warehouse->log('Data Master', 'Hapus Kategori', 'Menghapus kategori ' . $nama);

        return back()->with('success', 'Kategori ' . $nama . ' berhasil dihapus.');
    }

    public function destroyUnit(Unit $unit)
    {
        if (Item::where('unit_id', $unit->id)->exists()) {
            return back()->withErrors(['unit' => 'Satuan ' . $unit->nama . ' masih digunakan oleh data barang.']);
        }
        $nama = $unit->nama;
        $unit->delete();
        $this->warehouse->log('Data Master', 'Hapus Satuan', 'Menghapus satuan ' . $nama);

        return back()->with('success', 'Satuan ' . $nama . ' berhasil dihapus.');
    }

    public function destroySupplier(Supplier $supplier)
    {
        if (Receipt::where('supplier_id', $supplier->id)->exists()) {
            return back()->withErrors(['supplier' => 'Penyedia ' . $supplier->nama . ' sudah memiliki riwayat penerimaan barang.']);
        }
        $nama = $supplier->nama;
        $supplier->delete();
        $this->warehouse->log('Data Master', 'Hapus Penyedia', 'Menghapus penyedia ' . $nama);

        return back()->with('success', 'Penyedia ' . $nama . ' berhasil dihapus.');
    }

    public function destroyEmployee(Employee $employee)
    {
        $nama = $employee->nama;
        $employee->delete();
        $this->warehouse->log('Data Master', 'Hapus Pegawai', 'Menghapus pegawai ' . $nama);

        return back()->with('success', 'Data pegawai ' . $nama . ' berhasil dihapus.');
    }
}
