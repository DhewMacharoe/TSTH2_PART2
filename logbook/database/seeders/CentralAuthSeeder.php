<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\UserCredential;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class CentralAuthSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            'web_admin',
            'admin',
            'pic_gudang',
            'pic_lab',
            'warehouse',
            'agronom',
            'pimpinan',
            'admin_katalog',
            'kepala_departemen',
            'kepala_divisi',
            'leader',
            'karyawan',
            'employee',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $pw = Hash::make('password');

        $accounts = [
            ['email' => 'admin@tsth2.id',    'name' => 'Web Administrator',                 'role' => 'web_admin',         'divisi' => null],
            ['email' => 'admin@logbook.com', 'name' => 'Administrator Logbook',             'role' => 'admin',             'divisi' => null],
            ['email' => 'gudang@tsth2.id',   'name' => 'PIC Gudang Logistik',               'role' => 'pic_gudang',        'divisi' => 'General Affair'],
            ['email' => 'pic@tsth2.id',      'name' => 'PIC Warehouse (General Affair)',    'role' => 'pic_gudang',        'divisi' => 'General Affair'],
            ['email' => 'piclab@tsth2.id',   'name' => 'PIC Warehouse (Riset & Inovasi)',   'role' => 'pic_lab',           'divisi' => 'Riset dan Inovasi'],
            ['email' => 'wh@tsth2.id',       'name' => 'Staff Warehouse',                   'role' => 'warehouse',         'divisi' => 'gudang'],
            ['email' => 'agro@tsth2.id',     'name' => 'Agronom & Peneliti',                'role' => 'agronom',           'divisi' => 'lapangan'],
            ['email' => 'katalog@tsth2.id',  'name' => 'Admin Katalog Flora',               'role' => 'admin_katalog',     'divisi' => null],
            ['email' => 'pimpinan@tsth2.id', 'name' => 'Direktur Eksekutif TSTH2',          'role' => 'pimpinan',          'divisi' => null],
            ['email' => 'kadep@gmail.com',   'name' => 'Kepala Departemen General Affair',  'role' => 'kepala_departemen', 'divisi' => null],
            ['email' => 'kadiv@gmail.com',   'name' => 'Kepala Divisi Operasional',         'role' => 'kepala_divisi',     'divisi' => null],
            ['email' => 'karyawan@tsth2.id', 'name' => 'Karyawan Operasional',              'role' => 'employee',          'divisi' => null],
        ];

        foreach ($accounts as $acc) {
            $user = User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'password' => $pw,
                    'role' => $acc['role'],
                    'divisi' => $acc['divisi'],
                    'force_logout' => false,
                ]
            );

            $user->syncRoles([$acc['role']]);

            UserCredential::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'email' => $user->email,
                    'username' => $user->username,
                ]
            );
        }
    }
}
