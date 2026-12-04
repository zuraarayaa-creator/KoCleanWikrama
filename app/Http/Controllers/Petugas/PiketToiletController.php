<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PiketToiletController extends Controller
{
    private function resolvePiketTable(): ?string
    {
        return collect(['piket_toilet', 'jadwal_piket_toilet', 'piket'])
            ->first(fn ($t) => Schema::hasTable($t));
    }

    private function resolveInventarisTable(): ?string
    {
        return collect(['inventaris_toilet', 'inventaris'])
            ->first(fn ($t) => Schema::hasTable($t));
    }

    private function resolvePk(string $table, array $candidates = []): ?string
    {
        $all = array_merge($candidates, ['id_piket', 'id_inventaris', 'id_lokasi', 'id_barang', 'id_rombel', 'id']);
        foreach ($all as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }

        return Schema::getColumnListing($table)[0] ?? null;
    }

    private function resolveActorId(): int
    {
        if (auth()->check()) {
            $user = auth()->user();
            $uid = $user->id_user ?? $user->id ?? auth()->id();
            if (!empty($uid)) {
                return (int) $uid;
            }
        }

        if (Schema::hasTable('users')) {
            $pk = collect(['id_user', 'id'])->first(fn ($c) => Schema::hasColumn('users', $c));
            if ($pk) {
                $firstUid = DB::table('users')->orderBy($pk, 'asc')->value($pk);
                if (!empty($firstUid)) {
                    return (int) $firstUid;
                }
            }
        }

        return 1;
    }

    private function resolveDefaultLokasiId(): ?int
    {
        if (Schema::hasTable('lokasi_toilet')) {
            $pk = $this->resolvePk('lokasi_toilet', ['id_lokasi', 'id']);
            if ($pk) {
                $val = DB::table('lokasi_toilet')->orderBy($pk, 'asc')->value($pk);
                if (!empty($val)) {
                    return (int) $val;
                }
            }
        }

        return null;
    }

    private function resolveDefaultRombelId(): ?int
    {
        if (Schema::hasTable('rombel')) {
            $pk = $this->resolvePk('rombel', ['id_rombel', 'id']);
            if ($pk) {
                $val = DB::table('rombel')->orderBy($pk, 'asc')->value($pk);
                if (!empty($val)) {
                    return (int) $val;
                }
            }
        }

        return null;
    }

    private function getPplgKelas10Rombels()
    {
        $targets = ['PPLG X-1', 'PPLG X-2', 'PPLG X-3', 'PPLG X-4', 'PPLG X-5'];

        $dbRombels = collect();
        if (Schema::hasTable('rombel')) {
            $pk = $this->resolvePk('rombel', ['id_rombel', 'id']);
            $nameCol = collect(['nama_rombel', 'nama', 'rombel'])->first(fn ($c) => Schema::hasColumn('rombel', $c));
            if ($pk && $nameCol) {
                $dbRombels = DB::table('rombel')->get()->filter(function ($item) use ($nameCol) {
                    $name = strtoupper(trim((string) ($item->{$nameCol} ?? '')));
                    $compact = preg_replace('/[\s_-]+/', '-', $name);

                    if (!str_contains($compact, 'PPLG')) {
                        return false;
                    }
                    if (preg_match('/\b(XI|XII|11|12)\b/', $compact)) {
                        return false;
                    }

                    return (bool) preg_match('/PPLG-?(?:X-?)?[1-5](?!\d)/', $compact);
                })->map(function ($item) use ($pk, $nameCol) {
                    $idVal = $item->{$pk};
                    $rawName = strtoupper(trim((string) ($item->{$nameCol} ?? '')));
                    $slot = preg_match('/([1-5])(?!\d)/', $rawName, $m) ? (int) $m[1] : 0;
                    $formatted = $slot >= 1 && $slot <= 5 ? ('PPLG X-' . $slot) : $rawName;

                    return (object) [
                        'id' => $idVal,
                        'id_rombel' => $idVal,
                        'nama_rombel' => $formatted,
                        '_slot' => $slot,
                    ];
                })->whereBetween('_slot', [1, 5])->sortBy('_slot')->values();
            }
        }

        $result = collect();
        foreach ($targets as $idx => $label) {
            $slotNum = $idx + 1;
            $matched = $dbRombels->firstWhere('_slot', $slotNum);
            if ($matched) {
                $result->push((object) [
                    'id' => $matched->id,
                    'id_rombel' => $matched->id_rombel,
                    'nama_rombel' => $label,
                ]);
            } else {
                $result->push((object) [
                    'id' => 'pplg-x-' . $slotNum,
                    'id_rombel' => 'pplg-x-' . $slotNum,
                    'nama_rombel' => $label,
                ]);
            }
        }

        return $result->take(5)->values();
    }

    private function normalizeStatus(?string $status): string
    {
        $clean = strtolower(trim((string) $status));
        return match ($clean) {
            'baik', 'selesai', 'sudah', 'bersih' => 'Baik',
            'cukup' => 'Cukup',
            'kurang' => 'Kurang',
            default => 'Baik',
        };
    }

    private function resolveOrCreateLokasiId(string $namaLokasi): ?int
    {
        if (!Schema::hasTable('lokasi_toilet')) {
            return null;
        }

        $pk = $this->resolvePk('lokasi_toilet', ['id_lokasi', 'id']);
        $nameCol = collect(['nama_lokasi', 'nama', 'lokasi'])->first(fn ($c) => Schema::hasColumn('lokasi_toilet', $c));
        $clean = trim($namaLokasi);

        if ($pk && $nameCol && $clean !== '') {
            $existing = DB::table('lokasi_toilet')
                ->whereRaw('LOWER(' . $nameCol . ') = ?', [mb_strtolower($clean)])
                ->value($pk);

            if (!empty($existing)) {
                return (int) $existing;
            }

            $data = [$nameCol => $clean];
            $actorId = $this->resolveActorId();
            if (Schema::hasColumn('lokasi_toilet', 'created_by')) {
                $data['created_by'] = $actorId;
            }
            if (Schema::hasColumn('lokasi_toilet', 'updated_by')) {
                $data['updated_by'] = $actorId;
            }
            if (Schema::hasColumn('lokasi_toilet', 'created_at')) {
                $data['created_at'] = now();
            }
            if (Schema::hasColumn('lokasi_toilet', 'updated_at')) {
                $data['updated_at'] = now();
            }

            try {
                $newId = DB::table('lokasi_toilet')->insertGetId($data);
                if (!empty($newId)) {
                    return (int) $newId;
                }
            } catch (\Throwable $e) {
                // Fallback ke lokasi pertama
            }
        }

        return $this->resolveDefaultLokasiId();
    }

    private function resolveOrCreateBarangId(string $namaBarang): ?int
    {
        if (!Schema::hasTable('barang')) {
            return null;
        }

        $pk = $this->resolvePk('barang', ['id_barang', 'id']);
        $nameCol = collect(['nama_barang', 'nama', 'barang'])->first(fn ($c) => Schema::hasColumn('barang', $c));
        $clean = trim($namaBarang);

        if ($pk && $nameCol && $clean !== '') {
            $existing = DB::table('barang')
                ->whereRaw('LOWER(' . $nameCol . ') = ?', [mb_strtolower($clean)])
                ->value($pk);

            if (!empty($existing)) {
                return (int) $existing;
            }

            $data = [$nameCol => $clean];
            $actorId = $this->resolveActorId();
            if (Schema::hasColumn('barang', 'created_by')) {
                $data['created_by'] = $actorId;
            }
            if (Schema::hasColumn('barang', 'updated_by')) {
                $data['updated_by'] = $actorId;
            }
            if (Schema::hasColumn('barang', 'created_at')) {
                $data['created_at'] = now();
            }
            if (Schema::hasColumn('barang', 'updated_at')) {
                $data['updated_at'] = now();
            }

            try {
                $newId = DB::table('barang')->insertGetId($data);
                if (!empty($newId)) {
                    return (int) $newId;
                }
            } catch (\Throwable $e) {
                // Fallback ke barang pertama
            }
        }

        if ($pk) {
            $firstId = DB::table('barang')->orderBy($pk, 'asc')->value($pk);
            if (!empty($firstId)) {
                return (int) $firstId;
            }
        }

        return null;
    }

    private function normalizeLines(string $text): string
    {
        $lines = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text)),
            fn ($line) => $line !== ''
        ));

        return implode("\n", $lines);
    }

    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal') ?: now()->toDateString();
        $tanggalFilter = $request->filled('tanggal') ? trim((string) $request->input('tanggal')) : null;
        $search = trim((string) $request->input('search', ''));

        $lokasis = Schema::hasTable('lokasi_toilet')
            ? DB::table('lokasi_toilet')->orderBy('nama_lokasi', 'asc')->get()
            : collect();

        $rombels = $this->getPplgKelas10Rombels();

        $barangs = Schema::hasTable('barang')
            ? DB::table('barang')->orderBy('nama_barang', 'asc')->get()
            : collect();

        $lokasiMap = collect();
        if (Schema::hasTable('lokasi_toilet')) {
            $lokPk = $this->resolvePk('lokasi_toilet', ['id_lokasi', 'id']);
            $lokName = collect(['nama_lokasi', 'nama', 'lokasi'])->first(fn ($c) => Schema::hasColumn('lokasi_toilet', $c));
            if ($lokPk && $lokName) {
                $lokasiMap = DB::table('lokasi_toilet')->pluck($lokName, $lokPk);
            }
        }

        $rombelMap = $rombels->pluck('nama_rombel', 'id_rombel');
        if (Schema::hasTable('rombel')) {
            $rmbPk = $this->resolvePk('rombel', ['id_rombel', 'id']);
            $rmbName = collect(['nama_rombel', 'nama', 'rombel'])->first(fn ($c) => Schema::hasColumn('rombel', $c));
            if ($rmbPk && $rmbName) {
                $dbMap = DB::table('rombel')->pluck($rmbName, $rmbPk);
                foreach ($dbMap as $k => $v) {
                    if (!$rombelMap->has((string) $k)) {
                        $rombelMap->put((string) $k, $v);
                    }
                }
            }
        }

        $barangMap = collect();
        if (Schema::hasTable('barang')) {
            $brgPk = $this->resolvePk('barang', ['id_barang', 'id']);
            $brgName = collect(['nama_barang', 'nama', 'barang'])->first(fn ($c) => Schema::hasColumn('barang', $c));
            if ($brgPk && $brgName) {
                $barangMap = DB::table('barang')->pluck($brgName, $brgPk);
            }
        }

        $piketTable = $this->resolvePiketTable();
        $piketPk = $piketTable ? $this->resolvePk($piketTable, ['id_piket', 'id_piket_toilet', 'id']) : null;

        $pikets = collect();
        if ($piketTable) {
            $q = DB::table($piketTable);
            if ($piketPk) {
                $q->orderBy($piketPk, 'desc');
            }

            $pikets = $q->get()->map(function ($row) use ($piketPk, $lokasiMap, $rombelMap) {
                $idVal = $piketPk ? ($row->{$piketPk} ?? null) : null;
                $ketRaw = $row->keterangan ?? $row->catatan ?? '';
                $namaPetugas = $row->nama_petugas ?? '';
                $namaMurid = $row->nama_murid ?? $row->nama_siswa ?? '';
                $rombelId = $row->id_rombel ?? null;
                $rombelLabel = $row->nama_rombel ?? null;

                $decoded = json_decode((string) $ketRaw, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $namaPetugas = $decoded['nama_petugas'] ?? $namaPetugas;
                    $namaMurid = $decoded['nama_murid'] ?? $namaMurid;
                    $rombelId = $decoded['id_rombel'] ?? $rombelId;
                    $rombelLabel = $decoded['nama_rombel'] ?? $rombelLabel;
                    $ketDisplay = $namaMurid !== '' ? $namaMurid : ($decoded['catatan'] ?? '-');
                } else {
                    $ketDisplay = $namaMurid !== '' ? $namaMurid : ($ketRaw !== '' ? $ketRaw : '-');
                }

                $lokasiId = $row->id_lokasi ?? null;
                $resolvedRombelName = $rombelLabel;
                if (!$resolvedRombelName && $rombelId !== null && $rombelId !== '') {
                    $resolvedRombelName = $rombelMap->get((string) $rombelId);
                }

                $statusClean = $this->normalizeStatus($row->status ?? 'Baik');

                return (object) [
                    'id' => $idVal,
                    'id_piket' => $idVal,
                    'tanggal' => $row->tanggal ?? $row->tgl ?? now()->toDateString(),
                    'id_lokasi' => $lokasiId,
                    'id_rombel' => $rombelId,
                    'status' => $statusClean,
                    'keterangan' => $ketDisplay,
                    'nama_murid' => $namaMurid !== '' ? $namaMurid : ($ketDisplay !== '-' ? $ketDisplay : ''),
                    'petugas' => (object) [
                        'nama_petugas' => $namaPetugas !== '' ? $namaPetugas : 'Isi',
                        'id_rombel' => $rombelId,
                        'rombel' => (object) [
                            'nama_rombel' => !empty($resolvedRombelName) ? $resolvedRombelName : '-',
                        ],
                    ],
                    'lokasi' => (object) [
                        'nama_lokasi' => ($lokasiId && $lokasiMap->has($lokasiId)) ? $lokasiMap->get($lokasiId) : '-',
                    ],
                ];
            });
        }

        $invTable = $this->resolveInventarisTable();
        $invPk = $invTable ? $this->resolvePk($invTable, ['id_inventaris', 'id']) : null;

        $inventaris = collect();
        if ($invTable) {
            $iq = DB::table($invTable);
            if (Schema::hasColumn($invTable, 'tanggal_cek')) {
                $iq->orderBy('tanggal_cek', 'desc');
            } elseif ($invPk) {
                $iq->orderBy($invPk, 'desc');
            }

            $inventaris = $iq->get()->map(function ($row) use ($invPk, $lokasiMap, $barangMap) {
                $idVal = $invPk ? ($row->{$invPk} ?? null) : null;
                $lokasiId = $row->id_lokasi ?? null;
                $barangId = $row->id_barang ?? null;

                return (object) [
                    'id' => $idVal,
                    'id_inventaris' => $idVal,
                    'id_lokasi' => $lokasiId,
                    'id_barang' => $barangId,
                    'jumlah' => $row->jumlah ?? 1,
                    'kondisi' => $row->kondisi ?? 'Habis',
                    'tanggal_cek' => $row->tanggal_cek ?? $row->tanggal ?? now()->toDateString(),
                    'keterangan' => $row->keterangan ?? '',
                    'lokasi' => (object) [
                        'nama_lokasi' => ($lokasiId && $lokasiMap->has($lokasiId)) ? $lokasiMap->get($lokasiId) : ($row->nama_lokasi ?? '-'),
                    ],
                    'barang' => (object) [
                        'nama_barang' => ($barangId && $barangMap->has($barangId)) ? $barangMap->get($barangId) : ($row->nama_barang ?? '-'),
                    ],
                    'creator' => (object) [
                        'nama_lengkap' => auth()->user()->nama_lengkap ?? auth()->user()->username ?? 'Petugas',
                        'username' => auth()->user()->username ?? 'petugas',
                        'hakAkses' => (object) ['nama_hak' => 'Petugas'],
                    ],
                ];
            });
        }

        if ($tanggalFilter !== null && $tanggalFilter !== '') {
            $pikets = $pikets->filter(function ($row) use ($tanggalFilter) {
                return substr((string) ($row->tanggal ?? ''), 0, 10) === $tanggalFilter;
            })->values();
        }

        $totalLokasi = $lokasis->count();
        $sudahDibersihkan = $pikets->count();

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $pikets = $pikets->filter(function ($row) use ($needle) {
                $haystack = mb_strtolower(implode(' ', [
                    $row->petugas->nama_petugas ?? '',
                    $row->petugas->rombel->nama_rombel ?? '',
                    $row->lokasi->nama_lokasi ?? '',
                    $row->status ?? '',
                    $row->nama_murid ?? '',
                    $row->keterangan ?? '',
                ]));

                return str_contains($haystack, $needle);
            })->values();
        }

        return view('petugas.piket.index', compact(
            'tanggal',
            'search',
            'totalLokasi',
            'sudahDibersihkan',
            'pikets',
            'inventaris',
            'rombels',
            'lokasis',
            'barangs'
        ));
    }

    public function storePiket(Request $request)
    {
        $validated = $request->validate([
            'tanggal'      => ['nullable', 'date'],
            'nama_petugas' => ['nullable', 'string', 'max:255'],
            'id_rombel'    => ['nullable'],
            'id_lokasi'    => ['nullable'],
            'status'       => ['nullable', 'string', 'max:50'],
            'nama_murid'   => ['nullable', 'string'],
        ]);

        $table = $this->resolvePiketTable();
        if (!$table) {
            return back()->with('error', 'Tabel piket_toilet tidak ditemukan.');
        }

        $rombels = $this->getPplgKelas10Rombels();
        $actorId = $this->resolveActorId();
        $namaPetugas = trim((string) ($validated['nama_petugas'] ?? ''));
        $namaMurid = $this->normalizeLines((string) ($validated['nama_murid'] ?? ''));
        $statusVal = $this->normalizeStatus($validated['status'] ?? 'Baik');
        $tglVal = $validated['tanggal'] ?? now()->toDateString();

        $selectedRombelId = $validated['id_rombel'] ?? null;
        $selectedRombelObj = $rombels->firstWhere('id_rombel', $selectedRombelId)
            ?? $rombels->firstWhere('id', $selectedRombelId)
            ?? $rombels->first();
        $namaRombelVal = $selectedRombelObj->nama_rombel ?? 'PPLG X-1';

        $payload = [];
        if (Schema::hasColumn($table, 'tanggal')) {
            $payload['tanggal'] = $tglVal;
        } elseif (Schema::hasColumn($table, 'tgl')) {
            $payload['tgl'] = $tglVal;
        }

        if (Schema::hasColumn($table, 'id_lokasi')) {
            $payload['id_lokasi'] = !empty($validated['id_lokasi'])
                ? (int) $validated['id_lokasi']
                : $this->resolveDefaultLokasiId();
        }

        if (Schema::hasColumn($table, 'id_rombel')) {
            if (is_numeric($selectedRombelId)) {
                $payload['id_rombel'] = (int) $selectedRombelId;
            } else {
                $payload['id_rombel'] = $this->resolveDefaultRombelId();
            }
        }

        if (Schema::hasColumn($table, 'nama_rombel')) {
            $payload['nama_rombel'] = $namaRombelVal;
        }

        if (Schema::hasColumn($table, 'status')) {
            $payload['status'] = $statusVal;
        }

        if (Schema::hasColumn($table, 'nama_petugas')) {
            $payload['nama_petugas'] = $namaPetugas;
        }

        if (Schema::hasColumn($table, 'nama_murid')) {
            $payload['nama_murid'] = $namaMurid;
        } elseif (Schema::hasColumn($table, 'nama_siswa')) {
            $payload['nama_siswa'] = $namaMurid;
        }

        $encodedMeta = json_encode([
            'nama_petugas' => $namaPetugas,
            'nama_murid'   => $namaMurid,
            'id_rombel'    => $selectedRombelId,
            'nama_rombel'  => $namaRombelVal,
        ], JSON_UNESCAPED_UNICODE);

        if (Schema::hasColumn($table, 'keterangan')) {
            $payload['keterangan'] = $encodedMeta;
        } elseif (Schema::hasColumn($table, 'catatan')) {
            $payload['catatan'] = $encodedMeta;
        }

        if (Schema::hasColumn($table, 'id_petugas')) {
            $payload['id_petugas'] = $actorId;
        }
        if (Schema::hasColumn($table, 'id_user')) {
            $payload['id_user'] = $actorId;
        }
        if (Schema::hasColumn($table, 'created_by')) {
            $payload['created_by'] = $actorId;
        }
        if (Schema::hasColumn($table, 'updated_by')) {
            $payload['updated_by'] = $actorId;
        }
        if (Schema::hasColumn($table, 'created_at')) {
            $payload['created_at'] = now();
        }
        if (Schema::hasColumn($table, 'updated_at')) {
            $payload['updated_at'] = now();
        }

        DB::table($table)->insert($payload);

        return redirect()->route('petugas.piket.index', ['tanggal' => $tglVal])
            ->with('success', 'Data piket toilet berhasil disimpan.');
    }

    public function updatePiket(Request $request,$id)
    {
        $table =$this->resolvePiketTable();
        $pk =$table ? $this->resolvePk($table, ['id_piket', 'id_piket_toilet', 'id']) : null;
        if (!$table || !$pk) {
            return back()->with('error', 'Data piket toilet tidak dapat diperbarui.');
        }

        $existing = DB::table($table)->where($pk,$id)->first();
        if (!$existing) {
            return back()->with('error', 'Data piket tidak ditemukan.');
        }

        $rombels = $this->getPplgKelas10Rombels();$actorId = $this->resolveActorId();$payload = [];

        if ($request->filled('tanggal') && Schema::hasColumn($table, 'tanggal')) {
            $payload['tanggal'] =$request->input('tanggal');
        }

        if ($request->filled('status') && Schema::hasColumn($table, 'status')) {$payload['status'] = $this->normalizeStatus($request->input('status'));
        }

        if ($request->filled('id_lokasi') && Schema::hasColumn($table, 'id_lokasi')) {
            $payload['id_lokasi'] = (int)$request->input('id_lokasi');
        }

        $prevPetugas =$existing->nama_petugas ?? '';
        $prevMurid =$existing->nama_murid ?? '';
        $prevRombelId =$existing->id_rombel ?? null;
        $prevRombelName =$existing->nama_rombel ?? '';

        $decodedPrev = json_decode((string) ($existing->keterangan ?? $existing->catatan ?? ''), true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedPrev)) {$prevPetugas = $decodedPrev['nama_petugas'] ?? $prevPetugas;
            $prevMurid = $decodedPrev['nama_murid'] ?? $prevMurid;
            $prevRombelId = $decodedPrev['id_rombel'] ?? $prevRombelId;
            $prevRombelName = $decodedPrev['nama_rombel'] ?? $prevRombelName;
        }

        $rombelInput =$request->filled('id_rombel') ? $request->input('id_rombel') :$prevRombelId;
        $matchedRombel = $rombels->firstWhere('id_rombel',$rombelInput) ?? $rombels->firstWhere('id',$rombelInput);
        $namaRombelFinal =$matchedRombel->nama_rombel ?? ($prevRombelName !== '' ?$prevRombelName : 'PPLG X-1');

        if ($request->filled('id_rombel') && Schema::hasColumn($table, 'id_rombel')) {
            $payload['id_rombel'] = is_numeric($rombelInput) ? (int) $rombelInput :$this->resolveDefaultRombelId();
        }

        if ($namaRombelFinal !== '' && Schema::hasColumn($table, 'nama_rombel')) {
            $payload['nama_rombel'] =$namaRombelFinal;
        }

        $namaPetugas =$request->has('nama_petugas')
            ? trim((string) $request->input('nama_petugas'))
            : $prevPetugas;

        $namaMurid =$request->has('nama_murid')
            ? $this->normalizeLines((string)$request->input('nama_murid'))
            : $prevMurid;

        if ($request->has('nama_petugas') && Schema::hasColumn($table, 'nama_petugas')) {
            $payload['nama_petugas'] =$namaPetugas;
        }

        if ($request->has('nama_murid')) {
            if (Schema::hasColumn($table, 'nama_murid')) {
                $payload['nama_murid'] =$namaMurid;
            } elseif (Schema::hasColumn($table, 'nama_siswa')) {
                $payload['nama_siswa'] =$namaMurid;
            }
        }

        $encodedMeta = json_encode([
            'nama_petugas' => $namaPetugas,
            'nama_murid'   => $namaMurid,
            'id_rombel'    => $rombelInput,
            'nama_rombel'  => $namaRombelFinal,
        ], JSON_UNESCAPED_UNICODE);

        if (Schema::hasColumn($table, 'keterangan')) {
            $payload['keterangan'] =$encodedMeta;
        } elseif (Schema::hasColumn($table, 'catatan')) {
            $payload['catatan'] =$encodedMeta;
        }

        if (Schema::hasColumn($table, 'updated_by')) {
            $payload['updated_by'] =$actorId;
        }
        if (Schema::hasColumn($table, 'updated_at')) {$payload['updated_at'] = now();
        }

        if (!empty($payload)) {
            DB::table($table)->where($pk, $id)->update($payload);
        }

        return redirect()->route('petugas.piket.index')
            ->with('success', 'Data piket toilet berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $table =$this->resolvePiketTable();
        $pk =$table ? $this->resolvePk($table, ['id_piket', 'id_piket_toilet', 'id']) : null;
        if ($table &&$pk) {
            DB::table($table)->where($pk,$id)->delete();
        }

        return redirect()->route('petugas.piket.index')
            ->with('success', 'Data piket toilet berhasil dihapus.');
    }

    public function storeInventaris(Request $request)
    {
        $validated =$request->validate([
            'nama_lokasi'  => ['required', 'string', 'max:255'],
            'nama_barang'  => ['required', 'string', 'max:255'],
            'kondisi'      => ['required', 'string', 'max:50'],
            'tanggal_cek'  => ['required', 'date'],
            'jumlah'       => ['required', 'integer', 'min:1'],
            'petugas_text' => ['nullable', 'string', 'max:255'],
            'keterangan'   => ['nullable', 'string'],
        ]);

        $table =$this->resolveInventarisTable();
        if (!$table) {
            return back()->with('error', 'Tabel inventaris_toilet tidak ditemukan.');
        }

        $actorId =$this->resolveActorId();
        $lokasiId =$this->resolveOrCreateLokasiId($validated['nama_lokasi']);$barangId = $this->resolveOrCreateBarangId($validated['nama_barang']);

        $metaKet = json_encode([
            'petugas' => trim((string) ($validated['petugas_text'] ?? 'Petugas')),
            'keterangan' => trim((string) ($validated['keterangan'] ?? '')),
        ], JSON_UNESCAPED_UNICODE);

        $payload = [];
        if (Schema::hasColumn($table, 'id_lokasi') &&$lokasiId) {
            $payload['id_lokasi'] =$lokasiId;
        }
        if (Schema::hasColumn($table, 'nama_lokasi')) {
            $payload['nama_lokasi'] = trim($validated['nama_lokasi']);
        }
        if (Schema::hasColumn($table, 'id_barang') &&$barangId) {
            $payload['id_barang'] =$barangId;
        }
        if (Schema::hasColumn($table, 'nama_barang')) {
            $payload['nama_barang'] = trim($validated['nama_barang']);
        }
        if (Schema::hasColumn($table, 'jumlah')) {
            $payload['jumlah'] = (int)$validated['jumlah'];
        }
        if (Schema::hasColumn($table, 'kondisi')) {
            $payload['kondisi'] =$validated['kondisi'];
        }
        if (Schema::hasColumn($table, 'tanggal_cek')) {
            $payload['tanggal_cek'] =$validated['tanggal_cek'];
        } elseif (Schema::hasColumn($table, 'tanggal')) {
            $payload['tanggal'] =$validated['tanggal_cek'];
        }
        if (Schema::hasColumn($table, 'keterangan')) {
            $payload['keterangan'] =$metaKet;
        } elseif (Schema::hasColumn($table, 'catatan')) {
            $payload['catatan'] =$metaKet;
        }
        if (Schema::hasColumn($table, 'id_user')) {
            $payload['id_user'] =$actorId;
        }
        if (Schema::hasColumn($table, 'created_by')) {
            $payload['created_by'] =$actorId;
        }
        if (Schema::hasColumn($table, 'updated_by')) {
            $payload['updated_by'] =$actorId;
        }
        if (Schema::hasColumn($table, 'created_at')) {$payload['created_at'] = now();
        }
        if (Schema::hasColumn($table, 'updated_at')) {$payload['updated_at'] = now();
        }

        DB::table($table)->insert($payload);

        return redirect()->route('petugas.piket.index')
            ->with('success', 'Data inventaris toilet berhasil disimpan.');
    }

    public function updateInventaris(Request $request,$id)
    {
        $validated =$request->validate([
            'nama_lokasi'  => ['required', 'string', 'max:255'],
            'nama_barang'  => ['required', 'string', 'max:255'],
            'kondisi'      => ['required', 'string', 'max:50'],
            'tanggal_cek'  => ['required', 'date'],
            'jumlah'       => ['required', 'integer', 'min:1'],
            'petugas_text' => ['nullable', 'string', 'max:255'],
            'keterangan'   => ['nullable', 'string'],
        ]);

        $table =$this->resolveInventarisTable();
        $pk =$table ? $this->resolvePk($table, ['id_inventaris', 'id']) : null;
        if (!$table || !$pk) {
            return back()->with('error', 'Data inventaris tidak dapat diperbarui.');
        }

        $actorId =$this->resolveActorId();
        $lokasiId =$this->resolveOrCreateLokasiId($validated['nama_lokasi']);$barangId = $this->resolveOrCreateBarangId($validated['nama_barang']);

        $metaKet = json_encode([
            'petugas' => trim((string) ($validated['petugas_text'] ?? 'Petugas')),
            'keterangan' => trim((string) ($validated['keterangan'] ?? '')),
        ], JSON_UNESCAPED_UNICODE);

        $payload = [];
        if (Schema::hasColumn($table, 'id_lokasi') &&$lokasiId) {
            $payload['id_lokasi'] =$lokasiId;
        }
        if (Schema::hasColumn($table, 'nama_lokasi')) {
            $payload['nama_lokasi'] = trim($validated['nama_lokasi']);
        }
        if (Schema::hasColumn($table, 'id_barang') &&$barangId) {
            $payload['id_barang'] =$barangId;
        }
        if (Schema::hasColumn($table, 'nama_barang')) {
            $payload['nama_barang'] = trim($validated['nama_barang']);
        }
        if (Schema::hasColumn($table, 'jumlah')) {
            $payload['jumlah'] = (int)$validated['jumlah'];
        }
        if (Schema::hasColumn($table, 'kondisi')) {
            $payload['kondisi'] =$validated['kondisi'];
        }
        if (Schema::hasColumn($table, 'tanggal_cek')) {
            $payload['tanggal_cek'] =$validated['tanggal_cek'];
        } elseif (Schema::hasColumn($table, 'tanggal')) {
            $payload['tanggal'] =$validated['tanggal_cek'];
        }
        if (Schema::hasColumn($table, 'keterangan')) {
            $payload['keterangan'] =$metaKet;
        } elseif (Schema::hasColumn($table, 'catatan')) {
            $payload['catatan'] =$metaKet;
        }
        if (Schema::hasColumn($table, 'updated_by')) {
            $payload['updated_by'] =$actorId;
        }
        if (Schema::hasColumn($table, 'updated_at')) {$payload['updated_at'] = now();
        }

        DB::table($table)->where($pk, $id)->update($payload);

        return redirect()->route('petugas.piket.index')
            ->with('success', 'Data inventaris toilet berhasil diperbarui.');
    }

    public function destroyInventaris($id)
    {
        $table =$this->resolveInventarisTable();
        $pk =$table ? $this->resolvePk($table, ['id_inventaris', 'id']) : null;
        if ($table &&$pk) {
            DB::table($table)->where($pk,$id)->delete();
        }

        return redirect()->route('petugas.piket.index')
            ->with('success', 'Data inventaris toilet berhasil dihapus.');
    }
}