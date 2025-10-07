<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Admin Seeder
        $user = User::create([
            'name' => 'Admin', 
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        //Usuario Seeder
        $user2 = User::create([
            'name' => 'Usuario1',
            'apellido_p' => 'García',
            'apellido_m' => 'Pérez',
            'email' => 'usuario1@gmail.com',
            'password' => bcrypt('12345678'),
            'numero_t' => '914 144 3322',
            'curp' => 'BUHE981106HTCRRN07',
            
        ]);

        //PromotorDerechos Seeder
        $user3 = User::create([
            'name' => 'Yeli',
            'apellido_p' => 'Delfina',
            'apellido_m' => 'Pérez', 
            'numero_t' => '914 144 3322',
            'curp' => 'BUHE981106HTCRRN07',
            'direccion' => 'Centro, 86220 Nacajuca, Tabasco',
            'rfc' => 'MELM8305281HO',
            'cargo' => 'Promotor',
            'email' => 'promotorDerechos@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        //PromotorFomento Seeder
        $user4 = User::create([
            'name' => 'Rosalino', 
            'apellido_p' => 'De La Rosa',
            'apellido_m' => 'Jiménez', 
            'numero_t' => '914 144 3322',
            'curp' => 'BUHE981106HTCRRN07',
            'direccion' => 'Centro, 86220 Nacajuca, Tabasco',
            'rfc' => 'MELM8305281HO',
            'cargo' => 'Promotor',
            'email' => 'promotorFomento@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        //PromotorManifestaciones Seeder
        $user5 = User::create([
            'name' => 'Ana María', 
            'apellido_p' => 'Isidro',
            'apellido_m' => 'De La Cruz', 
            'numero_t' => '914 144 3322',
            'curp' => 'BUHE981106HTCRRN07',
            'direccion' => 'Centro, 86220 Nacajuca, Tabasco',
            'rfc' => 'MELM8305281HO',
            'cargo' => 'Promotor',
            'email' => 'promotorManifestaciones@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        //PromotorMedicina Seeder
        $user6 = User::create([
            'name' => 'María Guadalupe', 
            'apellido_p' => 'Hernández',
            'apellido_m' => 'De La Cruz', 
            'numero_t' => '914 144 3322',
            'curp' => 'BUHE981106HTCRRN07',
            'direccion' => 'Centro, 86220 Nacajuca, Tabasco',
            'rfc' => 'MELM8305281HO',
            'cargo' => 'Promotor',
            'email' => 'promotorMedicina@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        //PromotorDefensoria Seeder
        $user7 = User::create([
            'name' => 'Crisosto', 
            'apellido_p' => 'Hernández',
            'apellido_m' => 'Pérez', 
            'numero_t' => '914 144 3322',
            'curp' => 'BUHE981106HTCRRN07',
            'direccion' => 'Centro, 86220 Nacajuca, Tabasco',
            'rfc' => 'MELM8305281HO',
            'cargo' => 'Promotor',
            'email' => 'promotorDefensoria@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        //PromotorPAEI Seeder
        $user8 = User::create([
            'name' => 'Susana', 
            'apellido_p' => 'Carrillo',
            'apellido_m' => 'Martínez', 
            'numero_t' => '914 144 3322',
            'curp' => 'BUHE981106HTCRRN07',
            'direccion' => 'Centro, 86220 Nacajuca, Tabasco',
            'rfc' => 'MELM8305281HO',
            'cargo' => 'Promotor',
            'email' => 'promotorPAEI@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        //PromotorDivulgacion Seeder
        $user9 = User::create([
            'name' => 'Divulgacion', 
            'email' => 'promotorDivulgacion@gmail.com',
            'password' => bcrypt('12345678')
        ]);
        
        //Role de Admin
        $role = Role::create(['name' => 'Admin']);
       
        $role->syncPermissions(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,46);
       
        $user->assignRole([$role->id]);

        //Role de Usuario
        $role2 = Role::create(['name' => 'Usuario']);
        $role2->givePermissionTo(45);
        $user2->assignRole([$role2->id]);

        //Role de Derechos
        $role3 = Role::create(['name' => 'PromotorDerechos']);
        $role3->syncPermissions(22,23,24,25,13,46);
        $user3->assignRole([$role3->id]);

        //Role de Fomento
        $role4 = Role::create(['name' => 'PromotorEconomico']);
        $role4->syncPermissions(26,27,28,29,13,46); //Fomento
        $user4->assignRole([$role4->id]);

        //Role de Manifestaciones
        $role5 = Role::create(['name' => 'PromotorCulturales']);
        $role5->syncPermissions(30,31,32,33,13,46); //culturales
        $user5->assignRole([$role5->id]);

        //Role de Medicina
        $role6 = Role::create(['name' => 'PromotorMedicina']);
        $role6->syncPermissions(34, 35, 36, 37,13,46); //Medicina
        $user6->assignRole([$role6->id]);

        //Role de Defensoria
        $role7 = Role::create(['name' => 'PromotorDefensoria']);
        $role7->syncPermissions(14,15,16,17,13,46);// Defensoria
        $user7->assignRole([$role7->id]);

        //Role de PAEI
        $role8 = Role::create(['name' => 'PromotorProbipi']);
        $role8->syncPermissions(18,19,20,21,13,46); //PROBIPI
        $user8->assignRole([$role8->id]);

        //Role de Divulgacion
        $role9 = Role::create(['name' => 'PromotorDivulgacion']);
        $role9->syncPermissions(9,10,11,12,38, 39, 40,41, 42, 43, 44,13,46); //Divulgacion
        $user9->assignRole([$role9->id]);
    }
}