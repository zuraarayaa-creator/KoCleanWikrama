<?php

namespace Tests\Feature;

use App\Http\Controllers\Petugas\DataSampahController;
use App\Models\User;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    public function test_admin_dashboard_displays_waste_charts_from_petugas_data(): void
    {
        $data = [
            'totalResidu' => 10,
            'totalOrganik' => 20,
            'totalAnorganik' => 30,
            'mingguan' => [
                'minggu 1' => ['residu' => 10, 'organik' => 20, 'anorganik' => 30, 'count' => 1],
                'minggu 2' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0, 'count' => 0],
                'minggu 3' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0, 'count' => 0],
                'minggu 4' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0, 'count' => 0],
            ],
            'rataKategori' => ['residu' => 10, 'organik' => 20, 'anorganik' => 30],
        ];

        $user = new User(['username' => 'admin']);
        $user->setRelation('hakAkses', (object) ['nama_hak' => 'admin']);
        $this->actingAs($user);

        $this->mock(DataSampahController::class, function ($mock) use ($data) {
            $mock->shouldReceive('index')
                ->once()
                ->andReturn(view('petugas.sampah.index', $data));
        });

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('barChartMingguan')
            ->assertSee('donutChartSampah')
            ->assertSee('10 grm')
            ->assertSee('20 grm')
            ->assertSee('30 grm');
    }
}
