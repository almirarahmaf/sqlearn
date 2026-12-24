<?php

namespace App\Http\Controllers;

use App\Models\DatabaseTemplate;
use App\Models\TemplateTable;
use App\Models\TemplateRow;

use Illuminate\Http\Request;

class DatabaseTemplateController extends Controller
{
    // Menampilkan halaman manajemen database
    public function index()
    {
        $databaseTemplate = DatabaseTemplate::with('tables.rows')->first();

        // Mengambil data tabel Buku
        $bukuTable = $databaseTemplate?->tables
            ->firstWhere('table_name', 'buku');

        $bukuRows = $bukuTable?->rows ?? collect();

        // Mengambil data tabel Pengunjung
        $pengunjungTable = $databaseTemplate?->tables
            ->firstWhere('table_name', 'pengunjung');

        $pengunjungRows = $pengunjungTable?->rows ?? collect();

        return view('guru-database', compact(
            'databaseTemplate',
            'bukuRows',
            'pengunjungRows'
        ));
    }

    // Menampilkan halaman tambah data buku
    public function createBuku()
    {
        return view('guru-database-buku-tambah');
    }

    // Menyimpan data buku
    public function storeBuku(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'tahun_terbit' => 'required|integer|between:1901,2155',
        ]);

        // Mengambil tabel Buku
        $bukuTable = DatabaseTemplate::first()
            ->tables()
            ->where('table_name', 'buku')
            ->firstOrFail();

        // Menentukan urutan data berikutnya
        $order = ($bukuTable->rows()->max('order') ?? 0) + 1;

        // Menyimpan data buku
        TemplateRow::create([
            'template_table_id' => $bukuTable->id,
            'row_data' => $validated,
            'order' => $order,
        ]);

        return redirect()
            ->route('database')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    // Menampilkan halaman edit buku
    public function editBuku(int $id)
    {
        $bukuTable = DatabaseTemplate::first()
            ->tables()
            ->where('table_name', 'buku')
            ->firstOrFail();

        $buku = $bukuTable->rows()->findOrFail($id);

        return view('guru-database-buku-edit', compact('buku'));
    }

    // Memperbarui data buku
    public function updateBuku(Request $request, int $id)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'tahun_terbit' => 'required|integer|between:1901,2155',
        ]);

        // Mengambil tabel Buku
        $bukuTable = DatabaseTemplate::first()
            ->tables()
            ->where('table_name', 'buku')
            ->firstOrFail();

        // Mengambil data buku yang akan diperbarui
        $buku = $bukuTable->rows()->findOrFail($id);

        // Memperbarui data buku
        $buku->update([
            'row_data' => $validated,
        ]);

        return redirect()
            ->route('database')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus data buku
    public function destroyBuku(int $id)
    {
        // Mengambil tabel Buku
        $bukuTable = DatabaseTemplate::first()
            ->tables()
            ->where('table_name', 'buku')
            ->firstOrFail();

        // Mengambil data buku yang akan dihapus
        $buku = $bukuTable->rows()->findOrFail($id);

        // Menghapus data buku
        $buku->delete();

        return redirect()
            ->route('database')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    // Menampilkan halaman tambah pengunjung
    public function createPengunjung()
    {
        return view('guru-database-pengunjung-tambah');
    }

    // Menyimpan data pengunjung
    public function storePengunjung(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'keperluan' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
        ]);

        // Mengambil tabel Pengunjung
        $pengunjungTable = DatabaseTemplate::first()
            ->tables()
            ->where('table_name', 'pengunjung')
            ->firstOrFail();

        // Menentukan urutan data berikutnya
        $order = ($pengunjungTable->rows()->max('order') ?? 0) + 1;

        // Menyimpan data pengunjung
        TemplateRow::create([
            'template_table_id' => $pengunjungTable->id,
            'row_data' => $validated,
            'order' => $order,
        ]);

        return redirect()
            ->route('database')
            ->with('success', 'Data pengunjung berhasil ditambahkan.');
    }

    // Menampilkan halaman edit pengunjung
    public function editPengunjung(int $id)
    {
        $pengunjungTable = DatabaseTemplate::first()
            ->tables()
            ->where('table_name', 'pengunjung')
            ->firstOrFail();

        $pengunjung = $pengunjungTable->rows()->findOrFail($id);

        return view('guru-database-pengunjung-edit', compact('pengunjung'));
    }

    // Memperbarui data pengunjung
    public function updatePengunjung(Request $request, int $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'keperluan' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
        ]);

        // Mengambil tabel Pengunjung
        $pengunjungTable = DatabaseTemplate::first()
            ->tables()
            ->where('table_name', 'pengunjung')
            ->firstOrFail();

        // Mengambil data pengunjung yang akan diperbarui
        $pengunjung = $pengunjungTable->rows()->findOrFail($id);

        // Memperbarui data pengunjung
        $pengunjung->update([
            'row_data' => $validated,
        ]);

        return redirect()
            ->route('database')
            ->with('success', 'Data pengunjung berhasil diperbarui.');
    }

    // Menghapus data pengunjung
    public function destroyPengunjung(int $id)
    {
        // Mengambil tabel Pengunjung
        $pengunjungTable = DatabaseTemplate::first()
            ->tables()
            ->where('table_name', 'pengunjung')
            ->firstOrFail();

        // Mengambil data pengunjung yang akan dihapus
        $pengunjung = $pengunjungTable->rows()->findOrFail($id);

        // Menghapus data pengunjung
        $pengunjung->delete();

        return redirect()
            ->route('database')
            ->with('success', 'Data pengunjung berhasil dihapus.');
    }
}
