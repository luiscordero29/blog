<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class AuthorModel extends Model
{
    protected $table            = 'authors';
    protected $primaryKey       = 'author_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'author_id',
        'display_name',
        'email',
        'password_hash',
    ];
    protected $beforeInsert     = ['generateAuthorId'];

    protected function generateAuthorId(array $data): array
    {
        if (empty($data['data']['author_id'])) {
            $data['data']['author_id'] = Uuid::uuid4()->toString();
        }

        return $data;
    }

    /**
     * Devuelve los grupos a los que pertenece un autor.
     *
     * @return list<array<string, mixed>>
     */
    public function getGroups(string $authorId): array
    {
        return $this->db->table('groups_authors ga')
            ->select('g.group_id, g.group')
            ->join('groups g', 'g.group_id = ga.group_id')
            ->where('ga.author_id', $authorId)
            ->orderBy('g.group', 'ASC')
            ->get()
            ->getResultArray();
    }
}
