<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Permissions
        $permissions = [
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',
            'divulgacion-list',
            'divulgacion-create',
            'divulgacion-edit',
            'divulgacion-delete',
            'dashboard',
            'defensoria-create',
            'defensoria-edit',
            'defensoria-delete',
            'defensoria-list',
            'probi-create',
            'probi-edit',
            'probi-delete',
            'probi-list',
            'derechos-create',
            'derechos-edit',
            'derechos-delete',
            'derechos-list',
            'fomento-create',
            'fomento-edit',
            'fomento-delete',
            'fomento-list',
            'culturales-create',
            'culturales-edit',
            'culturales-delete',
            'culturales-list',
            'medicina-create',
            'medicina-edit',
            'medicina-delete',
            'medicina-list',
            'footer-edit',
            'footer-delete',
            'footer-list',
            'slider-create',
            'slider-edit',
            'slider-delete',
            'slider-list',
            'usuario',
            'chat-buscar',
        ];
       
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}