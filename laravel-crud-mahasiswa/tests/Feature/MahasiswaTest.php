<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_tambah_data_mahasiswa_ke_database()
    {
        // Data mahasiswa untuk di-test
        $data = [
            'nim' => '2311104041',
            'nama' => 'Kafka Putra Riyadi',
            'jurusan' => 'Teknik Informatika',
            'email' => 'kafka@example.com',
            'alamat' => 'Jl. Contoh No. 123'
        ];

        // Simpan ke database
        $mahasiswa = Mahasiswa::create($data);

        // Assert: Data tersimpan di database
        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '2311104041',
            'email' => 'kafka@example.com'
        ]);

        // Assert: Data yang disimpan sesuai
        $this->assertEquals('Kafka Putra Riyadi', $mahasiswa->nama);
        $this->assertEquals('Teknik Informatika', $mahasiswa->jurusan);
    }

    /** @test */
    public function test_validasi_data_form_input_tidak_lengkap()
    {
        // Data tidak lengkap (tanpa nama dan email)
        $data = [
            'nim' => '2311104042',
            'jurusan' => 'Teknik Informatika',
            // 'nama' tidak diisi
            // 'email' tidak diisi
        ];

        // Coba simpan (seharusnya gagal)
        $response = Mahasiswa::create($data);

        // Assert: Data tidak tersimpan di database
        $this->assertDatabaseMissing('mahasiswas', [
            'nim' => '2311104042'
        ]);

        // Alternatif: Test validation melalui HTTP request
        $response = $this->post(route('mahasiswa.store'), $data);

        // Assert: Redirect back dengan error
        $response->assertStatus(302); // Redirect
        $response->assertSessionHasErrors(['nama', 'email']);

        // Assert: Pesan error muncul
        $response->assertSessionHasErrors([
            'nama' => 'The nama field is required.',
            'email' => 'The email field is required.'
        ]);
    }

    /** @test */
    public function test_validasi_email_tidak_valid()
    {
        // Data dengan email tidak valid
        $data = [
            'nim' => '2311104043',
            'nama' => 'John Doe',
            'jurusan' => 'Sistem Informasi',
            'email' => 'email-tidak-valid', // Email tidak valid
        ];

        $response = $this->post(route('mahasiswa.store'), $data);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseMissing('mahasiswas', ['nim' => '2311104043']);
    }

    /** @test */
    public function test_nim_harus_unik()
    {
        // Buat data pertama
        Mahasiswa::create([
            'nim' => '2311104044',
            'nama' => 'Mahasiswa Pertama',
            'jurusan' => 'Teknik Komputer',
            'email' => 'pertama@example.com',
        ]);

        // Coba buat dengan NIM yang sama
        $data = [
            'nim' => '2311104044', // NIM sudah ada
            'nama' => 'Mahasiswa Kedua',
            'jurusan' => 'Manajemen Informatika',
            'email' => 'kedua@example.com',
        ];

        $response = $this->post(route('mahasiswa.store'), $data);

        $response->assertSessionHasErrors(['nim']);
    }
}