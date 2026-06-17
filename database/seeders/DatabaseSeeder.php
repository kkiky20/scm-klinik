<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Obat;
use App\Models\Kategori;
use App\Models\Jenis;
use App\Models\Satuan;
use App\Models\Supplier;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Users
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@klinik.com',
            'username' => 'admin',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        User::factory()->create([
            'name' => 'Manajer Klinik',
            'email' => 'manajer@klinik.com',
            'username' => 'manajer',
            'password' => bcrypt('password'),
            'role' => 'manajer'
        ]);

        // Kategori (5)
        $kategoriList = [];
        $katNames = ['Analgesik', 'Antibiotik', 'Vitamin', 'Antihistamin', 'Kortikosteroid'];
        foreach ($katNames as $nama) {
            $kategoriList[] = Kategori::create(['nama' => $nama]);
        }

        // Jenis (5)
        $jenisList = [];
        $jenNames = ['Tablet', 'Sirup', 'Kapsul', 'Salep', 'Injeksi'];
        foreach ($jenNames as $nama) {
            $jenisList[] = Jenis::create(['nama' => $nama]);
        }

        // Satuan (5)
        $satuanList = [];
        $satNames = ['Strip', 'Botol', 'Pcs', 'Tube', 'Vial'];
        foreach ($satNames as $nama) {
            $satuanList[] = Satuan::create(['nama' => $nama]);
        }

        // Supplier (20)
        $supplierList = [];
        for ($i = 0; $i < 20; $i++) {
            $supplierList[] = Supplier::create([
                'nama' => $faker->company,
                'no_telepon' => $faker->phoneNumber,
                'email' => $faker->unique()->companyEmail,
                'alamat' => $faker->address
            ]);
        }

        // Obat (20)
        $obatList = [];
        for ($i = 1; $i <= 20; $i++) {
            $obat = Obat::create([
                'nama' => ucwords($faker->words(2, true)) . ' ' . $faker->randomElement(['500mg', '10mg', '250ml', '50ml', '15g']),
                'kode' => 'OBT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'kategori_id' => $faker->randomElement($kategoriList)->id,
                'jenis_id' => $faker->randomElement($jenisList)->id,
                'satuan_id' => $faker->randomElement($satuanList)->id,
                'stok' => $faker->numberBetween(10, 500),
                'tgl_kadaluarsa' => $faker->dateTimeBetween('now', '+2 years')->format('Y-m-d')
            ]);
            $obatList[] = $obat;
        }

        // Transaksi Masuk (25)
        for ($i = 0; $i < 25; $i++) {
            $o = $faker->randomElement($obatList);
            $qty = $faker->numberBetween(5, 25);
            Transaksi::create([
                'obat_id' => $o->id,
                'jenis' => 'masuk',
                'jumlah' => $qty,
                'tanggal' => $faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
                'keterangan' => 'Pengadaan dari ' . $faker->randomElement($supplierList)->nama
            ]);
        }

        // Transaksi Keluar (25)
        for ($i = 0; $i < 25; $i++) {
            $o = $faker->randomElement($obatList);
            $qty = $faker->numberBetween(1, 25);
            Transaksi::create([
                'obat_id' => $o->id,
                'jenis' => 'keluar',
                'jumlah' => $qty,
                'tanggal' => $faker->dateTimeBetween('-1 months', 'now')->format('Y-m-d'),
                'keterangan' => 'Resep dokter no. ' . $faker->numerify('RSP-####')
            ]);
        }

        // Transaksi Retur (5)
        for ($i = 0; $i < 5; $i++) {
            $o = $faker->randomElement($obatList);
            $qty = $faker->numberBetween(1, 5);
            Transaksi::create([
                'obat_id' => $o->id,
                'jenis' => 'retur',
                'jumlah' => $qty,
                'tanggal' => $faker->dateTimeBetween('-1 months', 'now')->format('Y-m-d'),
                'keterangan' => 'Retur barang rusak ke supplier'
            ]);
        }

        // Transaksi Kadaluarsa (5)
        for ($i = 0; $i < 5; $i++) {
            $o = $faker->randomElement($obatList);
            $qty = $faker->numberBetween(1, 20);
            Transaksi::create([
                'obat_id' => $o->id,
                'jenis' => 'kadaluarsa',
                'jumlah' => $qty,
                'tanggal' => $faker->dateTimeBetween('-1 months', 'now')->format('Y-m-d'),
                'keterangan' => 'Pemusnahan barang expired'
            ]);
        }
    }
}
