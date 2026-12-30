<?php

namespace App\Http\Controllers;

use App\Models\DatabaseTemplate;
use App\Models\StudentSandbox;
use App\Models\SandboxBuku;
use App\Models\SandboxPengunjung;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

class StudentDatabaseController extends Controller
{
    // Menyalin data template guru
    private function initializeSandbox(StudentSandbox $sandbox): void
    {
        $databaseTemplate = DatabaseTemplate::with('tables.rows')
            ->firstOrFail();

        DB::transaction(function () use ($sandbox, $databaseTemplate) {

            $bukuTable = $databaseTemplate->tables
                ->firstWhere('table_name', 'buku');

            if ($bukuTable) {
                foreach ($bukuTable->rows as $index => $row) {
                    SandboxBuku::create([
                        ...$row->row_data,
                        'student_sandbox_id' => $sandbox->id,
                        'id_buku' => $index + 1,
                    ]);
                }
            }

            $pengunjungTable = $databaseTemplate->tables
                ->firstWhere('table_name', 'pengunjung');

            if ($pengunjungTable) {
                foreach ($pengunjungTable->rows as $index => $row) {
                    SandboxPengunjung::create([
                        ...$row->row_data,
                        'student_sandbox_id' => $sandbox->id,
                        'id_pengunjung' => $index + 1,
                    ]);
                }
            }

            $sandbox->update([
                'last_reset_at' => now(),
            ]);
        });
    }

    // Menghubungkan sandbox setiap siswa
    private function getStudentSandbox(): StudentSandbox
    {
        $userId = Auth::id();

        $sandbox = StudentSandbox::firstOrCreate(
            [
                'user_id' => $userId,
            ],
            [
                'database_name' => 'sandbox_' . $userId,
            ]
        );

        if ($sandbox->wasRecentlyCreated || $sandbox->last_reset_at === null) {
            $this->initializeSandbox($sandbox);
        }

        return $sandbox;
    }

    // Reset database siswa
    public function reset()
    {
        $sandbox = $this->getStudentSandbox();

        DB::transaction(function () use ($sandbox) {
            $sandbox->buku()->delete();
            $sandbox->pengunjung()->delete();

            $this->initializeSandbox($sandbox);
        });

        return back()->with(
            'success',
            'Database berhasil dikembalikan ke data awal.'
        );
    }

    // Menampilkan halaman SQL Editor (Tabel ikut berubah)
    // public function editor()
    // {
    //     $sandbox = $this->getStudentSandbox();

    //     $buku = $sandbox->buku()
    //         ->orderBy('id_buku')
    //         ->get();

    //     $pengunjung = $sandbox->pengunjung()
    //         ->orderBy('id_pengunjung')
    //         ->get();

    //     return view('siswa-editor', compact(
    //         'sandbox',
    //         'buku',
    //         'pengunjung'
    //     ));
    // }

    // Menampilkan halaman SQL Editor
    public function editor()
    {
        // Mengambil Database Template
        $template = DatabaseTemplate::with('tables.rows')
            ->findOrFail(1);

        // Mengambil tabel buku
        $bukuTable = $template->tables
            ->firstWhere('table_name', 'buku');

        $buku = $bukuTable
            ? $bukuTable->rows->map(function ($row, $index) {
                return (object) [
                    ...$row->row_data,
                    'id_buku' => $index + 1,
                ];
            })
            : collect();

        // Mengambil tabel pengunjung
        $pengunjungTable = $template->tables
            ->firstWhere('table_name', 'pengunjung');

        $pengunjung = $pengunjungTable
            ? $pengunjungTable->rows->map(function ($row, $index) {
                $data = $row->row_data;

                $data['id_pengunjung'] = $index + 1;

                if (!empty($data['tanggal_kunjungan'])) {
                    $data['tanggal_kunjungan'] = \Carbon\Carbon::parse(
                        $data['tanggal_kunjungan']
                    );
                }

                return (object) $data;
            })
            : collect();

        return view('siswa-editor', compact(
            'buku',
            'pengunjung'
        ));
    }

    // Menjalankan query
    public function runQuery(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:1000',
        ], [
            'query.required' => 'Silakan masukkan perintah SQL terlebih dahulu.',
            'query.string' => 'Format query harus berupa teks.',
            'query.max' => 'Query tidak boleh lebih dari 1000 karakter.',
        ]);

        $query = trim($request->input('query'));

        // Mendeteksi lebih dari satu perintah SQL
        $insideString = false;
        $queryLength = strlen($query);

        for ($i = 0; $i < $queryLength; $i++) {
            if ($query[$i] === "'") {
                $insideString = !$insideString;
                continue;
            }

            if (
                $query[$i] === ';' &&
                !$insideString &&
                trim(substr($query, $i + 1)) !== ''
            ) {
                return back()
                    ->withInput()
                    ->with('query_error', 'Hanya satu perintah SQL yang boleh dijalankan dalam satu waktu.');
            }
        }

        // Menolak komentar SQL yang belum didukung
        if (preg_match('/--|\/\*|\*\//', $query)) {
            return back()
                ->withInput()
                ->with('query_error', 'Format query tidak valid. Komentar SQL belum didukung.');
        }

        // Identifikasi jenis perintah SQL
        if (preg_match('/^INSERT\b/i', $query)) {
            return $this->handleInsert($query);
        }

        // Identifikasi jenis perintah SQL UPDATE
        if (preg_match('/^UPDATE\b/i', $query)) {
            return $this->handleUpdate($query);
        }

        // Identifikasi jenis perintah SQL DELETE
        if (preg_match('/^DELETE\b/i', $query)) {
            return $this->handleDelete($query);
        }

        // Identifikasi perintah SQL yang tidak didukung
        if (!preg_match('/^(SELECT|INSERT|UPDATE|DELETE)\b/i', $query)) {
            return back()
                ->withInput()
                ->with('query_error', 'Perintah SQL tidak didukung. Gunakan SELECT, INSERT, UPDATE, atau DELETE.');
        }

        // Pola Regex SELECT
        $pattern = "~\ASELECT\s+(\*|[a-zA-Z_][a-zA-Z0-9_]*(?:\s*,\s*[a-zA-Z_][a-zA-Z0-9_]*)*)\s+FROM\s+([a-zA-Z_][a-zA-Z0-9_]*)(?:\s+WHERE\s+(.+?))?(?:\s+ORDER\s+BY\s+([a-zA-Z_][a-zA-Z0-9_]*)(?:\s+(ASC|DESC))?)?(?:\s+LIMIT\s+([0-9]+))?\s*;\s*\z~i";

        if (!preg_match($pattern, $query, $matches)) {
            return back()
                ->withInput()
                ->with('query_error', 'Format query SELECT belum sesuai.');
        }

        $columnsInput = $matches[1];
        $table = strtolower($matches[2]);

        // Validasi nama tabel
        if (!in_array($table, ['buku', 'pengunjung'], true)) {
            return back()
                ->withInput()
                ->with('query_error', "Tabel '{$table}' tidak tersedia. Gunakan tabel buku atau pengunjung.");
        }

        $allowedColumns = [
            'buku' => [
                'id_buku',
                'judul',
                'penulis',
                'kategori',
                'jumlah',
                'tahun_terbit',
            ],
            'pengunjung' => [
                'id_pengunjung',
                'nama',
                'kelas',
                'keperluan',
                'tanggal_kunjungan',
            ],
        ];

        // Validasi kolom yang ditampilkan
        if ($columnsInput === '*') {
            $columns = $allowedColumns[$table];
        } else {
            $columns = array_map('trim', explode(',', $columnsInput));

            foreach ($columns as $column) {
                if (!in_array($column, $allowedColumns[$table], true)) {
                    return back()
                        ->withInput()
                        ->with('query_error', "Kolom {$column} tidak ditemukan pada tabel {$table}.");
                }
            }

            if (count($columns) !== count(array_unique($columns))) {
                return back()
                    ->withInput()
                    ->with('query_error', 'Kolom yang sama tidak boleh ditulis berulang.');
            }
        }

        $sandbox = $this->getStudentSandbox();

        $dataQuery = $table === 'buku'
            ? $sandbox->buku()
            : $sandbox->pengunjung();

        // Validasi dan terapkan kondisi WHERE
        if (!empty($matches[3])) {
            try {
                $tokens = $this->tokenizeWhereExpression($matches[3]);

                $index = 0;

                $whereExpression = $this->parseOrExpression(
                    $tokens,
                    $index
                );

                // Memastikan semua token sudah berhasil diproses
                if ($index !== count($tokens)) {
                    throw new \InvalidArgumentException(
                        'Format kondisi WHERE belum sesuai.'
                    );
                }

                // Menerapkan kondisi WHERE secara berkelompok
                $dataQuery->where(function ($query) use (
                    $whereExpression,
                    $allowedColumns,
                    $table
                ) {
                    $this->applyWhereExpression(
                        $query,
                        $whereExpression,
                        $allowedColumns[$table]
                    );
                });

            } catch (\InvalidArgumentException $e) {
                return back()
                    ->withInput()
                    ->with('query_error', $e->getMessage());
            }
        }

        // Pengaturan ORDER BY
        if (!empty($matches[4])) {

            $orderColumn = strtolower($matches[4]);
            $direction = strtoupper($matches[5] ?? 'ASC');

            if (!in_array($orderColumn, $allowedColumns[$table], true)) {
                return back()
                    ->withInput()
                    ->with('query_error', "Kolom {$orderColumn} tidak ditemukan pada tabel {$table}.");
            }

        } else {

            $orderColumn = $table === 'buku'
                ? 'id_buku'
                : 'id_pengunjung';

            $direction = 'ASC';
        }

        $dataQuery
            ->select($columns)
            ->orderBy($orderColumn, $direction);

        // Terapkan LIMIT jika digunakan
        if (isset($matches[6]) && $matches[6] !== '') {
            $dataQuery->limit((int) $matches[6]);
        }

        try {
            $data = $dataQuery->get();
            $rows = $data->toArray();

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('query_error', 'Query SELECT gagal dijalankan. Periksa kembali query yang dimasukkan.');
        }

        // Format tanggal setelah dikonversi menjadi array
        if ($table === 'pengunjung' && in_array('tanggal_kunjungan', $columns, true)) {
            foreach ($rows as &$row) {
                if (!empty($row['tanggal_kunjungan'])) {
                    $row['tanggal_kunjungan'] = \Carbon\Carbon::parse(
                        $row['tanggal_kunjungan']
                    )->format('Y-m-d');
                }
            }

            unset($row);
        }

        return back()
            ->withInput()
            ->with('query_result', [
                'columns' => $columns,
                'rows' => $rows,
            ]);
    }

    // Memecah kondisi WHERE menjadi token
    private function tokenizeWhereExpression(string $expression): array
    {
        $pattern = "/\G\s*(>=|<=|!=|=|>|<|\(|\)|'(?:[^']*)'|-?[0-9]+|[a-zA-Z_][a-zA-Z0-9_]*)/";

        $tokens = [];
        $offset = 0;
        $length = strlen($expression);

        while ($offset < $length) {
            if (
                preg_match(
                    $pattern,
                    $expression,
                    $matches,
                    0,
                    $offset
                )
            ) {
                $tokens[] = trim($matches[1] ?? $matches[0]);
                $offset += strlen($matches[0]);
            } else {
                throw new \InvalidArgumentException(
                    'Format kondisi WHERE belum sesuai.'
                );
            }
        }

        return $tokens;
    }

    // Memproses ekspresi OR
    private function parseOrExpression(array $tokens, int &$index): array
    {
        $left = $this->parseAndExpression($tokens, $index);

        while (
            isset($tokens[$index]) &&
            strtoupper($tokens[$index]) === 'OR'
        ) {
            $index++;

            $right = $this->parseAndExpression($tokens, $index);

            $left = [
                'type' => 'or',
                'left' => $left,
                'right' => $right,
            ];
        }

        return $left;
    }

    // Memproses ekspresi AND
    private function parseAndExpression(array $tokens, int &$index): array
    {
        $left = $this->parsePrimaryExpression($tokens, $index);

        while (
            isset($tokens[$index]) &&
            strtoupper($tokens[$index]) === 'AND'
        ) {
            $index++;

            $right = $this->parsePrimaryExpression($tokens, $index);

            $left = [
                'type' => 'and',
                'left' => $left,
                'right' => $right,
            ];
        }

        return $left;
    }

    // Memproses kondisi dan tanda kurung
    private function parsePrimaryExpression(array $tokens, int &$index): array
    {
        if (!isset($tokens[$index])) {
            throw new \InvalidArgumentException(
                'Kondisi WHERE tidak lengkap.'
            );
        }

        // Jika menemukan tanda kurung buka
        if ($tokens[$index] === '(') {
            $index++;

            $expression = $this->parseOrExpression($tokens, $index);

            if (!isset($tokens[$index]) || $tokens[$index] !== ')') {
                throw new \InvalidArgumentException(
                    'Tanda kurung pada kondisi WHERE tidak sesuai.'
                );
            }

            $index++;

            return $expression;
        }

        // Membaca kondisi kolom, operator, dan nilai
        if (!isset($tokens[$index + 2])) {
            throw new \InvalidArgumentException(
                'Kondisi WHERE tidak lengkap.'
            );
        }

        $column = $tokens[$index];
        $operator = $tokens[$index + 1];
        $value = $tokens[$index + 2];

        if (
            !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column) ||
            !in_array($operator, ['=', '!=', '>', '<', '>=', '<='], true)
        ) {
            throw new \InvalidArgumentException(
                'Format kondisi WHERE belum sesuai.'
            );
        }

        if (
            !preg_match("/^'(?:[^']*)'$|^-?[0-9]+$/", $value)
        ) {
            throw new \InvalidArgumentException(
                'Nilai kondisi WHERE tidak valid.'
            );
        }

        $index += 3;

        return [
            'type' => 'condition',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
        ];
    }

    // Memvalidasi dan menerapkan ekspresi WHERE
    private function applyWhereExpression(
        \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\HasMany $query,
        array $expression,
        array $allowedColumns,
        string $boolean = 'and'
    ): void {

        // Jika ekspresi merupakan kondisi sederhana
        if ($expression['type'] === 'condition') {

            $column = strtolower($expression['column']);
            $operator = $expression['operator'];
            $rawValue = $expression['value'];

            if (!in_array($column, $allowedColumns, true)) {
                throw new \InvalidArgumentException(
                    "Kolom {$column} tidak ditemukan."
                );
            }

            $textColumns = [
                'judul',
                'penulis',
                'kategori',
                'nama',
                'kelas',
                'keperluan',
                'tanggal_kunjungan',
            ];

            $numberColumns = [
                'id_buku',
                'id_pengunjung',
                'jumlah',
                'tahun_terbit',
            ];

            $isQuoted = str_starts_with($rawValue, "'");

            if ($column === 'tanggal_kunjungan') {

                if (!$isQuoted) {
                    throw new \InvalidArgumentException(
                        'Nilai tanggal harus menggunakan tanda petik satu.'
                    );
                }

                $value = substr($rawValue, 1, -1);

                $date = \DateTime::createFromFormat('!Y-m-d', $value);

                if (!$date || $date->format('Y-m-d') !== $value) {
                    throw new \InvalidArgumentException(
                        'Format tanggal harus YYYY-MM-DD.'
                    );
                }

            } elseif (in_array($column, $textColumns, true)) {

                if (!$isQuoted) {
                    throw new \InvalidArgumentException(
                        "Nilai untuk kolom {$column} harus menggunakan tanda petik satu."
                    );
                }

                if (!in_array($operator, ['=', '!='], true)) {
                    throw new \InvalidArgumentException(
                        'Operator perbandingan tidak valid untuk nilai teks.'
                    );
                }

                $value = substr($rawValue, 1, -1);

            } elseif (in_array($column, $numberColumns, true)) {

                if ($isQuoted) {
                    throw new \InvalidArgumentException(
                        "Nilai untuk kolom {$column} tidak boleh menggunakan tanda petik satu."
                    );
                }

                $isIdColumn = in_array(
                    $column,
                    ['id_buku', 'id_pengunjung'],
                    true
                );

                $numberPattern = $isIdColumn
                    ? '/^[1-9]\d*$/'
                    : '/^\d+$/';

                if (!preg_match($numberPattern, $rawValue)) {
                    throw new \InvalidArgumentException(
                        "Nilai untuk kolom {$column} harus berupa angka bulat yang valid."
                    );
                }

                $value = (int) $rawValue;
            } else {
                throw new \InvalidArgumentException(
                    "Kolom {$column} tidak diizinkan."
                );
            }

            if ($boolean === 'or') {
                $query->orWhere($column, $operator, $value);
            } else {
                $query->where($column, $operator, $value);
            }

            return;
        }

        // Jika ekspresi menggunakan AND atau OR
        $method = $boolean === 'or' ? 'orWhere' : 'where';

        $query->{$method}(function (EloquentBuilder $nestedQuery) use (
            $expression,
            $allowedColumns
        ) {

            $this->applyWhereExpression(
                $nestedQuery,
                $expression['left'],
                $allowedColumns
            );

            $rightBoolean = $expression['type'] === 'and'
                ? 'and'
                : 'or';

            $this->applyWhereExpression(
                $nestedQuery,
                $expression['right'],
                $allowedColumns,
                $rightBoolean
            );
        });
    }

    // Menangani query INSERT
    private function handleInsert(string $query)
    {
        $pattern = "~\AINSERT\s+INTO\s+(buku|pengunjung)\s*\((.*?)\)\s*VALUES\s*(.+?)\s*;\s*\z~is";

        if (!preg_match($pattern, $query, $matches)) {
            return back()
                ->withInput()
                ->with('query_error', 'Format query INSERT belum sesuai.');
        }

        // Ambil informasi query
        $table = strtolower($matches[1]);
        $columnsInput = $matches[2];
        $valuesInput = $matches[3];

        // Daftar kolom yang diperbolehkan
        $allowedColumns = [
            'buku' => [
                'id_buku',
                'judul',
                'penulis',
                'kategori',
                'jumlah',
                'tahun_terbit',
            ],
            'pengunjung' => [
                'id_pengunjung',
                'nama',
                'kelas',
                'keperluan',
                'tanggal_kunjungan',
            ],
        ];

        // Ambil daftar kolom
        $columns = array_map('trim', explode(',', $columnsInput));

        // Validasi kolom
        foreach ($columns as $column) {
            if (!in_array($column, $allowedColumns[$table], true)) {
                return back()
                    ->withInput()
                    ->with('query_error', "Kolom {$column} tidak ditemukan pada tabel {$table}.");
            }
        }

        // Validasi kolom duplikat
        if (count($columns) !== count(array_unique($columns))) {
            return back()
                ->withInput()
                ->with('query_error', 'Kolom yang sama tidak boleh ditulis berulang.');
        }

        // Validasi kolom wajib
        if (count($columns) !== count($allowedColumns[$table])) {
            return back()
                ->withInput()
                ->with('query_error', 'Semua kolom wajib harus diisi.');
        }

        // Ambil setiap kelompok nilai VALUES
        preg_match_all('/\((.*?)\)/s', $valuesInput, $matches);

        $rowsInput = $matches[1];

        // Pastikan setiap bagian VALUES menggunakan tanda kurung
        if (empty($rowsInput) || preg_replace('/\([^)]*\)|[\s,]/', '', $valuesInput) !== '') {
            return back()
                ->withInput()
                ->with('query_error', 'Format kelompok VALUES belum sesuai.');
        }

        // Ambil nilai dari setiap kelompok
        $allRawValues = [];

        foreach ($rowsInput as $rowInput) {

            preg_match_all("/'[^']*'|[^,]+/", $rowInput, $valueMatches);

            $allRawValues[] = array_map('trim', $valueMatches[0]);
        }

        // Siapkan kumpulan data untuk setiap kelompok VALUES
        $allValues = [];

        foreach ($allRawValues as $rowIndex => $rawValues) {

            // Ambil nilai tanpa tanda petik untuk disimpan
            $values = [];

            foreach ($rawValues as $value) {

                // Hapus tanda petik pada nilai teks
                if (preg_match("/^'(.*)'$/s", $value, $quoted)) {
                    $values[] = $quoted[1];
                } else {
                    $values[] = $value;
                }
            }

            // Validasi jumlah kolom dan nilai
            if (count($columns) !== count($values)) {
                return back()
                    ->withInput()
                    ->with('query_error', 'Jumlah nilai VALUES pada data ke-' . ($rowIndex + 1) . ' harus sama dengan jumlah kolom.');
            }

            $allValues[] = [
                'raw' => $rawValues,
                'values' => $values,
            ];
        }

        // Validasi setiap kelompok VALUES
        foreach ($allValues as $rowIndex => $row) {

            $rawValues = $row['raw'];
            $values = $row['values'];

            // Validasi tipe data setiap kolom
            foreach ($columns as $index => $column) {

                $rawValue = trim($rawValues[$index]);

                // Tentukan apakah nilai menggunakan tanda petik
                $isQuoted = preg_match("/^'.*'$/s", $rawValue);

                $value = trim($values[$index]);

                // Kolom teks wajib menggunakan tanda petik
                if (in_array($column, [
                    'judul',
                    'penulis',
                    'kategori',
                    'nama',
                    'kelas',
                    'keperluan',
                ], true) && !$isQuoted) {
                    return back()
                        ->withInput()
                        ->with('query_error', "Kolom {$column} pada data ke-" . ($rowIndex + 1) . " harus menggunakan tanda petik satu.");
                }

                // Kolom angka dan ID tidak boleh menggunakan tanda petik
                if (in_array($column, [
                    'id_buku',
                    'id_pengunjung',
                    'jumlah',
                    'tahun_terbit',
                ], true) && $isQuoted) {
                    return back()
                        ->withInput()
                        ->with('query_error', "Kolom {$column} pada data ke-" . ($rowIndex + 1) . " tidak boleh menggunakan tanda petik.");
                }

                // Kolom tanggal wajib menggunakan tanda petik
                if ($column === 'tanggal_kunjungan' && !$isQuoted) {
                    return back()
                        ->withInput()
                        ->with('query_error', "Kolom tanggal_kunjungan pada data ke-" . ($rowIndex + 1) . " harus menggunakan tanda petik satu.");
                }

                // Kolom ID harus berupa angka bulat positif
                if (in_array($column, ['id_buku', 'id_pengunjung'], true)) {
                    if (!preg_match('/^[1-9]\d*$/', $value)) {
                        return back()
                            ->withInput()
                            ->with('query_error', "Kolom {$column} pada data ke-" . ($rowIndex + 1) . " harus diisi dengan angka bulat positif.");
                    }
                }

                // Kolom angka pada tabel buku
                if (in_array($column, ['jumlah', 'tahun_terbit'], true)) {

                    if (!preg_match('/^\d+$/', $value)) {
                        return back()
                            ->withInput()
                            ->with('query_error', "Kolom {$column} pada data ke-" . ($rowIndex + 1) . " harus diisi dengan angka bulat.");
                    }
                }

                // Kolom tanggal pada tabel pengunjung
                if ($column === 'tanggal_kunjungan') {

                    $date = \DateTime::createFromFormat('!Y-m-d', $value);

                    if (!$date || $date->format('Y-m-d') !== $value) {
                        return back()
                            ->withInput()
                            ->with('query_error', 'Format tanggal pada data ke-' . ($rowIndex + 1) . ' harus YYYY-MM-DD, contoh: 2026-12-28.');
                    }
                }

                // Validasi nilai tidak boleh kosong
                if ($value === '') {
                    return back()
                        ->withInput()
                        ->with('query_error', "Kolom {$column} pada data ke-" . ($rowIndex + 1) . " tidak boleh kosong.");
                }
            }
        }

        // Siapkan kumpulan data berdasarkan nama kolom
        $allData = [];

        foreach ($allValues as $row) {
            $allData[] = array_combine($columns, $row['values']);
        }

        // Ambil sandbox siswa yang sedang login
        try {

            DB::transaction(function () use ($table, $allData) {

            // Ambil sandbox siswa yang sedang login
            $sandbox = $this->getStudentSandbox();

            // Tentukan kolom ID berdasarkan tabel
            $idColumn = $table === 'buku'
                ? 'id_buku'
                : 'id_pengunjung';

            // Siapkan kumpulan ID untuk validasi
            $ids = [];

            foreach ($allData as $data) {

                $idValue = $data[$idColumn];

                // Periksa ID duplikat dalam query yang sama
                if (in_array($idValue, $ids, true)) {
                    throw new \InvalidArgumentException(
                        "ID {$idValue} ditulis lebih dari satu kali dalam query."
                    );
                }

                $ids[] = $idValue;

                // Periksa ID yang sudah tersimpan di sandbox
                $existingId = $table === 'buku'
                    ? $sandbox->buku()->where($idColumn, $idValue)->exists()
                    : $sandbox->pengunjung()->where($idColumn, $idValue)->exists();

                if ($existingId) {
                    throw new \InvalidArgumentException(
                        "ID {$idValue} sudah ada. Gunakan ID lain."
                    );
                }
            }

            // Simpan seluruh data ke tabel sesuai sandbox siswa
            if ($table === 'buku') {
                $sandbox->buku()->createMany($allData);
            } else {
                $sandbox->pengunjung()->createMany($allData);
            }
        });

            return back()
                ->withInput()
                ->with('query_success', count($allData) . ' data berhasil ditambahkan ke tabel ' . $table . '.');

        } catch (\InvalidArgumentException $e) {

            return back()
                ->withInput()
                ->with('query_error', $e->getMessage());

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('query_error', 'Data gagal ditambahkan. Periksa kembali nilai yang dimasukkan.');
        }
    }

    // Menangani query UPDATE
    private function handleUpdate(string $query)
    {
        // Pola dasar query UPDATE dengan WHERE opsional
        $pattern = "~\AUPDATE\s+(buku|pengunjung)\s+SET\s+(.+?)(?:\s+WHERE\s+(.+?))?\s*;\s*\z~i";

        if (!preg_match($pattern, $query, $matches)) {
            return back()
                ->withInput()
                ->with('query_error', 'Format query UPDATE belum sesuai.');
        }

        // Mengambil informasi query
        $table = strtolower($matches[1]);
        $setInput = trim($matches[2]);

        $whereInput = isset($matches[3]) && $matches[3] !== ''
            ? trim($matches[3])
            : null;

        $hasWhere = $whereInput !== null;

        // Memvalidasi format pasangan kolom dan nilai
        $assignmentPattern = "/\A\s*[a-zA-Z_][a-zA-Z0-9_]*\s*=\s*(?:'[^']*'|-?[0-9]+)(?:\s*,\s*[a-zA-Z_][a-zA-Z0-9_]*\s*=\s*(?:'[^']*'|-?[0-9]+))*\s*\z/";

        if (!preg_match($assignmentPattern, $setInput)) {
            return back()
                ->withInput()
                ->with('query_error', 'Format kolom dan nilai pada SET belum sesuai.');
        }

        // Mengambil setiap pasangan kolom dan nilai
        preg_match_all(
            "/([a-zA-Z_][a-zA-Z0-9_]*)\s*=\s*('(?:[^']*)'|-?[0-9]+)/",
            $setInput,
            $assignmentMatches,
            PREG_SET_ORDER
        );

        $assignments = [];

        foreach ($assignmentMatches as $assignment) {
            $column = strtolower($assignment[1]);
            $rawValue = $assignment[2];

            // Memeriksa kolom duplikat
            if (array_key_exists($column, $assignments)) {
                return back()
                    ->withInput()
                    ->with('query_error', "Kolom {$column} ditulis lebih dari satu kali.");
            }

            $isQuoted = str_starts_with($rawValue, "'");

            $value = $isQuoted
                ? substr($rawValue, 1, -1)
                : $rawValue;

            $assignments[$column] = [
                'value' => $value,
                'quoted' => $isQuoted,
            ];
        }

        // Daftar kolom yang diperbolehkan
        $allowedColumns = [
            'buku' => [
                'id_buku',
                'judul',
                'penulis',
                'kategori',
                'jumlah',
                'tahun_terbit',
            ],
            'pengunjung' => [
                'id_pengunjung',
                'nama',
                'kelas',
                'keperluan',
                'tanggal_kunjungan',
            ],
        ];

        // Daftar kolom berdasarkan tipe data
        $textColumns = [
            'judul',
            'penulis',
            'kategori',
            'nama',
            'kelas',
            'keperluan',
            'tanggal_kunjungan',
        ];

        $numberColumns = [
            'id_buku',
            'id_pengunjung',
            'jumlah',
            'tahun_terbit',
        ];

        // Memvalidasi setiap kolom dan nilai SET
        foreach ($assignments as $column => $assignment) {
            $value = $assignment['value'];
            $isQuoted = $assignment['quoted'];

            // Memeriksa keberadaan kolom
            if (!in_array($column, $allowedColumns[$table], true)) {
                return back()
                    ->withInput()
                    ->with('query_error', "Kolom {$column} tidak ditemukan pada tabel {$table}.");
            }

            // Memeriksa nilai kosong
            if (trim($value) === '') {
                return back()
                    ->withInput()
                    ->with('query_error', "Nilai kolom {$column} tidak boleh kosong.");
            }

            // Kolom teks wajib menggunakan tanda petik
            if (in_array($column, $textColumns, true) && !$isQuoted) {
                return back()
                    ->withInput()
                    ->with('query_error', "Kolom {$column} harus menggunakan tanda petik satu.");
            }

            // Kolom angka tidak boleh menggunakan tanda petik
            if (in_array($column, $numberColumns, true) && $isQuoted) {
                return back()
                    ->withInput()
                    ->with('query_error', "Kolom {$column} tidak boleh menggunakan tanda petik.");
            }

            // Validasi angka berdasarkan jenis kolom
            if (in_array($column, $numberColumns, true)) {
                $isIdColumn = in_array($column, ['id_buku', 'id_pengunjung'], true);

                $numberPattern = $isIdColumn
                    ? '/^[1-9]\d*$/'
                    : '/^\d+$/';

                if (!preg_match($numberPattern, $value)) {
                    return back()
                        ->withInput()
                        ->with(
                            'query_error',
                            $isIdColumn
                                ? "Kolom {$column} harus diisi dengan angka bulat positif."
                                : "Kolom {$column} harus diisi dengan angka bulat nol atau lebih."
                        );
                }
            }

            // Validasi tanggal
            if ($column === 'tanggal_kunjungan') {
                $date = \DateTime::createFromFormat('!Y-m-d', $value);

                if (!$isQuoted || !$date || $date->format('Y-m-d') !== $value) {
                    return back()
                        ->withInput()
                        ->with('query_error', 'Format tanggal harus YYYY-MM-DD dan menggunakan tanda petik tunggal.');
                }
            }
        }

        // Memvalidasi kondisi WHERE jika digunakan
        $whereExpression = null;

        if ($hasWhere) {
            try {
                // Memecah kondisi WHERE menjadi token
                $tokens = $this->tokenizeWhereExpression($whereInput);

                // Memastikan query hanya menggunakan AND atau OR
                $operators = array_filter(
                    $tokens,
                    fn ($token) => in_array(strtoupper($token), ['AND', 'OR'], true)
                );

                $uniqueOperators = array_unique(
                    array_map('strtoupper', $operators)
                );

                if (count($uniqueOperators) > 1) {
                    throw new \InvalidArgumentException(
                        'Kondisi WHERE hanya boleh menggunakan AND atau OR secara terpisah.'
                    );
                }

                // Memproses ekspresi WHERE
                $index = 0;

                $whereExpression = $this->parseOrExpression(
                    $tokens,
                    $index
                );

                // Memastikan seluruh token sudah diproses
                if ($index !== count($tokens)) {
                    throw new \InvalidArgumentException(
                        'Format kondisi WHERE belum sesuai.'
                    );
                }

            } catch (\InvalidArgumentException $e) {
                return back()
                    ->withInput()
                    ->with('query_error', $e->getMessage());
            }
        }

        // Menyiapkan seluruh data yang akan diperbarui
        $updateData = [];

        foreach ($assignments as $column => $assignment) {
            $updateData[$column] = $assignment['value'];
        }

        try {
            $updatedCount = DB::transaction(function () use (
                $table,
                $hasWhere,
                $whereExpression,
                $allowedColumns,
                $updateData
            ) {
                // Mengambil sandbox siswa yang sedang login
                $sandbox = $this->getStudentSandbox();

                // Menentukan tabel sandbox
                $dataQuery = $table === 'buku'
                    ? $sandbox->buku()
                    : $sandbox->pengunjung();

                // Mengambil data yang akan diperbarui
                $matchingQuery = clone $dataQuery;

                if ($hasWhere) {
                    $this->applyWhereExpression(
                        $matchingQuery,
                        $whereExpression,
                        $allowedColumns[$table]
                    );
                }

                $matchingData = $matchingQuery
                    ->lockForUpdate()
                    ->get();

                // Memeriksa apakah data ditemukan
                if ($matchingData->isEmpty()) {
                    throw new \InvalidArgumentException(
                        $hasWhere
                            ? 'Data yang ingin diubah tidak ditemukan.'
                            : 'Tidak ada data yang dapat diperbarui pada tabel ini.'
                    );
                }

                // Memeriksa ID duplikat jika kolom ID diubah
                $idColumn = $table === 'buku'
                    ? 'id_buku'
                    : 'id_pengunjung';

                if (array_key_exists($idColumn, $updateData)) {
                    // Perubahan ID hanya boleh untuk satu data
                    if ($matchingData->count() > 1) {
                        throw new \InvalidArgumentException(
                            'Perubahan ID hanya boleh dilakukan pada satu data.'
                        );
                    }

                    $currentData = $matchingData->first();
                    $newId = $updateData[$idColumn];

                    $existingId = $table === 'buku'
                        ? $sandbox->buku()
                            ->where($idColumn, $newId)
                            ->where('id', '!=', $currentData->id)
                            ->exists()
                        : $sandbox->pengunjung()
                            ->where($idColumn, $newId)
                            ->where('id', '!=', $currentData->id)
                            ->exists();

                    if ($existingId) {
                        throw new \InvalidArgumentException(
                            "ID {$newId} sudah digunakan. Gunakan ID lain."
                        );
                    }
                }

                // Memperbarui data pada sandbox siswa
                $updateQuery = clone $dataQuery;

                if ($hasWhere) {
                    $this->applyWhereExpression(
                        $updateQuery,
                        $whereExpression,
                        $allowedColumns[$table]
                    );
                }

                return $updateQuery->update($updateData);
            });

            $message = $updatedCount > 0
                ? "{$updatedCount} baris berhasil diperbarui."
                : 'Query berhasil dijalankan. Tidak ada perubahan data.';

            return back()
                ->withInput()
                ->with('query_success', $message);

        } catch (\InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('query_error', $e->getMessage());

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('query_error', 'Data gagal diperbarui. Periksa kembali nilai yang dimasukkan.');
        }
    }

    // Menangani query DELETE
    private function handleDelete(string $query)
    {
        $pattern = "~\ADELETE\s+FROM\s+(buku|pengunjung)(?:\s+WHERE\s+(.+?))?\s*;\s*\z~i";

        if (!preg_match($pattern, $query, $matches)) {
            return back()
                ->withInput()
                ->with('query_error', 'Format query DELETE belum sesuai.');
        }

        $table = strtolower($matches[1]);

        $whereCondition = null;

        // Jika menggunakan WHERE
        if (isset($matches[2]) && trim($matches[2]) !== '') {
            try {
                $tokens = $this->tokenizeWhereExpression($matches[2]);

                $index = 0;

                $whereCondition = $this->parseOrExpression(
                    $tokens,
                    $index
                );

                // Memastikan seluruh token sudah diproses
                if ($index !== count($tokens)) {
                    throw new \InvalidArgumentException(
                        'Format kondisi WHERE belum sesuai.'
                    );
                }

            } catch (\InvalidArgumentException $e) {
                return back()
                    ->withInput()
                    ->with('query_error', $e->getMessage());
            }
        }

        try {

            $deleted = DB::transaction(function () use (
                $table,
                $whereCondition
            ) {

                // Mengambil sandbox siswa yang sedang login
                $sandbox = $this->getStudentSandbox();

                // Menentukan tabel sandbox
                $dataQuery = $table === 'buku'
                    ? $sandbox->buku()
                    : $sandbox->pengunjung();

                // Menerapkan kondisi WHERE jika digunakan
                if ($whereCondition !== null) {
                    $allowedColumns = $table === 'buku'
                        ? [
                            'id_buku',
                            'judul',
                            'penulis',
                            'kategori',
                            'jumlah',
                            'tahun_terbit',
                        ]
                        : [
                            'id_pengunjung',
                            'nama',
                            'kelas',
                            'keperluan',
                            'tanggal_kunjungan',
                        ];

                    $this->applyWhereExpression(
                        $dataQuery->getQuery(),
                        $whereCondition,
                        $allowedColumns
                    );
                }

                // Menghapus data
                return $dataQuery->delete();
            });

            if ($deleted === 0) {
                return back()
                    ->withInput()
                    ->with('query_error', 'Tidak ada data yang cocok untuk dihapus.');
            }

            return back()
                ->withInput()
                ->with('query_success', "{$deleted} data berhasil dihapus dari tabel {$table}.");

        } catch (\InvalidArgumentException $e) {

            return back()
                ->withInput()
                ->with('query_error', $e->getMessage());

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('query_error', 'Data gagal dihapus. Periksa kembali query yang dimasukkan.');
        }
    }

}
