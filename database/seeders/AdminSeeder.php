<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminModel;

class AdminSeeder extends Seeder
{
    public function run()
    {
        AdminModel::updateOrCreate(
            ['ID_ADMIN' => 1],
            [
                'USUARIO' => 'admin',
                'CONTRASENA' => '84265',
            ]
        );
    }
}
