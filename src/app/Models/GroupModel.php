<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class GroupModel extends Model
{
    protected $table = 'groups';
    protected $primaryKey = 'group_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'group_id',
        'group',
        'created_at',
    ];
    protected $beforeInsert     = ['generateGroupId'];

    protected function generateGroupId(array $data): array
    {
        if (empty($data['data']['group_id'])) {
            $data['data']['group_id'] = Uuid::uuid4()->toString();
        }

        return $data;
    }

    /**
     * Asigna un autor a un grupo en groups_authors.
     * Devuelve false si el autor ya pertenece al grupo.
     */
    public function addAuthor(string $groupId, string $authorId): bool
    {
        $builder = $this->db->table('groups_authors');

        $exists = $builder
            ->where(['group_id' => $groupId, 'author_id' => $authorId])
            ->countAllResults() > 0;

        if ($exists) {
            return false;
        }

        return (bool) $this->db->table('groups_authors')->insert([
            'group_id'  => $groupId,
            'author_id' => $authorId,
        ]);
    }

    /**
     * Quita un autor de un grupo en groups_authors.
     * Devuelve false si el autor no pertenecía al grupo.
     */
    public function removeAuthor(string $groupId, string $authorId): bool
    {
        $builder = $this->db->table('groups_authors');

        $builder->where(['group_id' => $groupId, 'author_id' => $authorId])->delete();

        return $this->db->affectedRows() > 0;
    }
}
