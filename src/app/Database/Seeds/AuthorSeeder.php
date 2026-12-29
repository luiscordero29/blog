<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\AuthorModel;

class AuthorSeeder extends Seeder
{
    public function run()
    {
        $model = new AuthorModel();

        if ($model->where('email', 'info@luiscordero29.com')->first()) {
            return;
        }

        $model->insert([
            'display_name' => 'Luis Cordero',
            'email' => 'info@luiscordero29.com',
            'password_hash' => password_hash('2036Gabriel02#$%', PASSWORD_DEFAULT),
        ]);
    }
}
