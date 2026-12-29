<?php

namespace App\Database\Seeds;

use App\Models\AuthorModel;
use App\Models\GroupModel;
use CodeIgniter\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run()
    {
        $groups  = new GroupModel();
        $authors = new AuthorModel();

        $author = $authors->where('email', 'info@luiscordero29.com')->first();

        if (! $author) {
            throw new \RuntimeException('El autor info@luiscordero29.com no existe. Ejecuta AuthorSeeder primero.');
        }

        foreach (['ADMIN', 'BLOG'] as $name) {
            $group = $groups->where('group', $name)->first();

            if (! $group) {
                $groups->insert(['group' => $name]);
                $group = $groups->where('group', $name)->first();
            }

            $groups->addAuthor($group['group_id'], $author['author_id']);
        }
    }
}
