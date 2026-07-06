<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Kelas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $adminRole = Role::where('role_name', 'Admin')->first()->id;
        $guruRole = Role::where('role_name', 'Guru')->first()->id;
        $siswaRole = Role::where('role_name', 'Siswa')->first()->id;

        // Seed Admin User
        $admin = User::factory()->create([
            'role_id' => $adminRole,
            'class_id' => null,
            'name' => 'Admin User',
            'email' => 'admin@elearning.test',
            'nuptk' => '198101012005011001',
            'nis' => null,
        ]);

        // Seed Teachers
        $budi = User::factory()->create([
            'role_id' => $guruRole,
            'class_id' => null,
            'name' => 'Budi Guru',
            'email' => 'guru@elearning.test',
            'nuptk' => '197502022003021002',
            'nis' => null,
        ]);

        $siti = User::factory()->create([
            'role_id' => $guruRole,
            'class_id' => null,
            'name' => 'Siti Guru',
            'email' => 'siti@elearning.test',
            'nuptk' => '198503032009032003',
            'nis' => null,
        ]);

        $dewi = User::factory()->create([
            'role_id' => $guruRole,
            'class_id' => null,
            'name' => 'Dewi Guru',
            'email' => 'dewi@elearning.test',
            'nuptk' => '199004042015042004',
            'nis' => null,
        ]);

        // Seed Kelas with Wali Kelas
        $class10A = Kelas::firstOrCreate(['class_name' => '10-A'], [
            'wali_kelas_id' => $budi->id,
            'sort_order' => 1,
        ]);
        $class11B = Kelas::firstOrCreate(['class_name' => '11-B'], [
            'wali_kelas_id' => $siti->id,
            'sort_order' => 2,
        ]);
        $class12C = Kelas::firstOrCreate(['class_name' => '12-C'], [
            'wali_kelas_id' => $dewi->id,
            'sort_order' => 3,
        ]);

        // Seed Siswa User
        User::factory()->create([
            'role_id' => $siswaRole,
            'class_id' => $class10A->id,
            'name' => 'Andi Siswa',
            'email' => 'siswa@elearning.test',
            'nis' => '2026000001',
            'nuptk' => null,
        ]);
    }
}
