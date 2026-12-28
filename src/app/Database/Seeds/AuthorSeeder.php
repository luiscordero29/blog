<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\AuthorModel;
use Ramsey\Uuid\Uuid;

class AuthorSeeder extends Seeder
{
    public function run()
    {
        $author_id = Uuid::uuid4()->toString();

        $model = new AuthorModel();

        $model->insert([
            'author_id' => $author_id,
            'display_name' => 'Luis Cordero',
            'email' => 'info@luiscordero29.com',
            'password_hash' => password_hash('2036Gabriel02#$%', PASSWORD_DEFAULT),
        ]);
    }
}
