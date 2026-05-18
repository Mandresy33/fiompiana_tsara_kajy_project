<?php
namespace App\Models;

use App\Core\Model;

class UserModel extends Model
{
    public function getUserByEmail(string $email): array|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT * FROM users WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}