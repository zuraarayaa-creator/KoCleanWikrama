<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\HakAkses;
use App\Models\User;
use App\Models\Rombel;
use App\Models\LokasiToilet;
use App\Models\Barang;
use App\Models\Siswa;
use App\Models\PetugasKokurikuler;
use App\Models\RekapKehadiran;
use App\Models\DataSampah;
use App\Models\PiketToilet;
use App\Models\InventarisToilet;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Hak Akses (Role)
        $adminRole = HakAkses::create(['nama_hak' => 'admin']);
        $petugasRole = HakAkses::create(['nama_hak' => 'petugas']);

        // 2. Akun Login (Admin & Petugas)
        $admin = User::create([
            'id_hak' => $adminRole->id_hak,
            'username' => 'admin',
            'email' => 'admin@smkwikrama.sch.id',
            'password' => Hash::make('password123'),
        ]);

        $petugasUser = User::create([
            'id_hak' => $petugasRole->id_hak,
            'username' => 'petugas',
            'email' => 'petugas@smkwikrama.sch.id',
            'password' => Hash::make('password123'),
        ]);

        // 3. Data Master Rombel (PPLG X-1 s/d PPLG X-5)
        $pplgX1 = Rombel::create(['nama_rombel' => 'PPLG X-1']);
        Rombel::create(['nama_rombel' => 'PPLG X-2']);
        Rombel::create(['nama_rombel' => 'PPLG X-3']);
        Rombel::create(['nama_rombel' => 'PPLG X-4']);
        Rombel::create(['nama_rombel' => 'PPLG X-5']);

        // 4. Data Master Lokasi Toilet
        $locSiliwangi = LokasiToilet::create(['nama_lokasi' => 'Siliwangi lantai 1', 'keterangan' => 'Gedung Siliwangi']);
        $locMewah = LokasiToilet::create(['nama_lokasi' => 'Mewah lantai 1', 'keterangan' => 'Gedung Mewah']);
        $locRps = LokasiToilet::create(['nama_lokasi' => 'RPS lantai satu', 'keterangan' => 'Ruang Praktik Siswa']);
        $locTamu = LokasiToilet::create(['nama_lokasi' => 'Toilet Tamu', 'keterangan' => 'Area Lobby']);

        // 5. Data Master Barang
        $sabun = Barang::create(['nama_barang' => 'Sabun']);
        $sikat = Barang::create(['nama_barang' => 'Sikat WC']);
        $tisu = Barang::create(['nama_barang' => 'Tisu Gulung']);

        // 6. Data Siswa
        $keonho = Siswa::create(['id_user' => $petugasUser->id_user, 'id_rombel' => $pplgX1->id_rombel, 'nama_siswa' => 'Keonho', 'nis' => '124001']);
        $martin = Siswa::create(['id_user' => $petugasUser->id_user, 'id_rombel' => $pplgX1->id_rombel, 'nama_siswa' => 'Martin', 'nis' => '124002']);
        $niki = Siswa::create(['id_user' => $petugasUser->id_user, 'id_rombel' => $pplgX1->id_rombel, 'nama_siswa' => 'Niki', 'nis' => '124003']);
        $jake = Siswa::create(['id_user' => $petugasUser->id_user, 'id_rombel' => $pplgX1->id_rombel, 'nama_siswa' => 'Jake', 'nis' => '124004']);

        // 7. Petugas Kokurikuler
        $ptg1 = PetugasKokurikuler::create(['id_siswa' => $keonho->id_siswa, 'id_rombel' => $pplgX1->id_rombel, 'nama_petugas' => 'sandra dila']);
        $ptg2 = PetugasKokurikuler::create(['id_siswa' => $martin->id_siswa, 'id_rombel' => $pplgX1->id_rombel, 'nama_petugas' => 'peter, sagita']);
        $ptg3 = PetugasKokurikuler::create(['id_siswa' => $niki->id_siswa, 'id_rombel' => $pplgX1->id_rombel, 'nama_petugas' => 'Niki']);
        $ptg4 = PetugasKokurikuler::create(['id_siswa' => $jake->id_siswa, 'id_rombel' => $pplgX1->id_rombel, 'nama_petugas' => 'zura']);

        // 8. Data Rekap Kehadiran
        RekapKehadiran::create([
            'id_siswa' => $keonho->id_siswa,
            'id_rombel' => $pplgX1->id_rombel,
            'jenis_kegiatan' => 'Kebersihan Kelas',
            'tanggal' => date('Y-m-d'),
            'konfirmasi' => true,
            'kegiatan_dilakukan' => 'Mengambil tong sampah di setiap kelas',
            'created_by' => $admin->id_user,
        ]);

        RekapKehadiran::create([
            'id_siswa' => $martin->id_siswa,
            'id_rombel' => $pplgX1->id_rombel,
            'jenis_kegiatan' => 'Pemilahan Sampah',
            'tanggal' => date('Y-m-d'),
            'konfirmasi' => true,
            'kegiatan_dilakukan' => 'Memilah sampah',
            'created_by' => $admin->id_user,
        ]);

        RekapKehadiran::create([
            'id_siswa' => $jake->id_siswa,
            'id_rombel' => $pplgX1->id_rombel,
            'jenis_kegiatan' => 'Daur Ulang',
            'tanggal' => date('Y-m-d'),
            'konfirmasi' => true,
            'kegiatan_dilakukan' => 'Mengolah sampah untuk didaur ulang',
            'created_by' => $admin->id_user,
        ]);

        // 9. Data Sampah
        DataSampah::create([
            'id_rombel' => $pplgX1->id_rombel,
            'tanggal' => '2026-11-24',
            'residu_gram' => 100,
            'organik_gram' => 200,
            'anorganik_gram' => 100,
            'created_by' => $petugasUser->id_user,
        ]);

        DataSampah::create([
            'id_rombel' => $pplgX1->id_rombel,
            'tanggal' => date('Y-m-d'),
            'residu_gram' => 250,
            'organik_gram' => 300,
            'anorganik_gram' => 150,
            'created_by' => $petugasUser->id_user,
        ]);

        // 10. Data Piket Toilet
        PiketToilet::create([
            'id_petugas' => $ptg1->id_petugas,
            'id_lokasi' => $locSiliwangi->id_lokasi,
            'tanggal' => date('Y-m-d'),
            'status' => 'Baik',
            'keterangan' => 'Ritra PPLG X-1, Kira PPLG X-3',
            'created_by' => $admin->id_user,
        ]);

        PiketToilet::create([
            'id_petugas' => $ptg2->id_petugas,
            'id_lokasi' => $locMewah->id_lokasi,
            'tanggal' => date('Y-m-d'),
            'status' => 'Cukup',
            'keterangan' => 'Wira PPLG X-5',
            'created_by' => $admin->id_user,
        ]);

        // 11. Data Inventaris Toilet
        InventarisToilet::create([
            'id_lokasi' => $locSiliwangi->id_lokasi,
            'id_barang' => $sabun->id_barang,
            'jumlah' => 2,
            'kondisi' => 'Habis',
            'keterangan' => 'Perlu isi ulang',
            'tanggal_cek' => date('Y-m-d'),
            'created_by' => $admin->id_user,
        ]);

        InventarisToilet::create([
            'id_lokasi' => $locMewah->id_lokasi,
            'id_barang' => $sikat->id_barang,
            'jumlah' => 1,
            'kondisi' => 'Rusak',
            'keterangan' => 'Gagang patah',
            'tanggal_cek' => date('Y-m-d'),
            'created_by' => $petugasUser->id_user,
        ]);
    }
}