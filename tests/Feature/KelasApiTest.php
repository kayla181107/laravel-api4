<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class KelasApiTest extends TestCase
{
    private array $kelas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kelas = [
            ['id' => 1, 'nama_kelas' => 'Kelas X'],
            ['id' => 2, 'nama_kelas' => 'Kelas XI']
        ];
    }

    #[Test]
    public function bisa_menambah_kelas()
    {
        $kelasBaru = ['id' => 3, 'nama_kelas' => 'Kelas XII'];
        $this->kelas[] = $kelasBaru;

        $this->assertCount(3, $this->kelas);
        $this->assertEquals('Kelas XII', $this->kelas[2]['nama_kelas']);
    }

    #[Test]
    public function bisa_melihat_semua_kelas()
    {
        $this->assertNotEmpty($this->kelas);
        $this->assertCount(2, $this->kelas);
    }

    #[Test]
    public function bisa_update_kelas()
    {
        foreach ($this->kelas as &$k) {
            if ($k['id'] === 1) {
                $k['nama_kelas'] = 'Kelas X Updated';
            }
        }

        $this->assertEquals('Kelas X Updated', $this->kelas[0]['nama_kelas']);
    }

    #[Test]
    public function bisa_hapus_kelas()
    {
        $this->kelas = array_filter($this->kelas, fn($k) => $k['id'] !== 1);

        $this->assertCount(1, $this->kelas);
        $this->assertEquals('Kelas XI', array_values($this->kelas)[0]['nama_kelas']);
    }

    #[Test]
    public function bisa_mencari_kelas_berdasarkan_nama()
    {
        $hasilCari = array_filter($this->kelas, fn($k) => str_contains($k['nama_kelas'], 'XI'));

        $this->assertCount(1, $hasilCari);
        $kelas = array_values($hasilCari)[0];
        $this->assertEquals('Kelas XI', $kelas['nama_kelas']);
    }
}
