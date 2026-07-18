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
    public function emailExists(string $email): bool
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT COUNT(*) FROM users WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);
        return (int)$stmt->fetchColumn() > 0;
    }
    public function createUserWithDetails(
        string $name, string $firstname, string $email, string $password,
        string $account_type, string $localisation, string $language,
        float $land_area, int $year_of_experience,
        string $client_type, string $preference,
        array $phones
    ): bool {
        $pdo = $this->db->getPdo();

        try {
            $pdo->beginTransaction();

            // 1. Insérer l'utilisateur principal
            $stmt = $pdo->prepare('
                INSERT INTO users (name, firstname, email, password, account_type, localisation, language)
                VALUES (:name, :firstname, :email, :password, :account_type, :localisation, :language)
            ');
            $stmt->execute([
                'name'         => $name,
                'firstname'    => $firstname,
                'email'        => $email,
                'password'     => password_hash($password, PASSWORD_BCRYPT),
                'account_type' => $account_type,
                'localisation' => $localisation,
                'language'     => $language,
            ]);
            $userId = (int)$pdo->lastInsertId();

            // 2. Détails spécifiques selon le type
            if ($account_type === 'farmer') {
                $stmt = $pdo->prepare('
                    INSERT INTO farmers (user_id, land_area, year_of_experience)
                    VALUES (:user_id, :land_area, :year_of_experience)
                ');
                $stmt->execute([
                    'user_id'            => $userId,
                    'land_area'          => $land_area,
                    'year_of_experience' => $year_of_experience,
                ]);
            } elseif ($account_type === 'client') {
                $stmt = $pdo->prepare('
                    INSERT INTO clients (user_id, client_type, preference)
                    VALUES (:user_id, :client_type, :preference)
                ');
                $stmt->execute([
                    'user_id'     => $userId,
                    'client_type' => $client_type,
                    'preference'  => $preference,
                ]);
            } elseif ($account_type === 'supplier') {
                $stmt = $pdo->prepare('
                INSERT INTO suppliers (user_id) VALUES (:user_id)
                ');
                $stmt->execute(['user_id' => $userId]);
            }

            // 3. Téléphones
            $stmtPhone = $pdo->prepare('
                INSERT INTO phones (user_id, phone) VALUES (:user_id, :phone)
            ');
            foreach ($phones as $phone) {
                $stmtPhone->execute(['user_id' => $userId, 'phone' => $phone]);
            }

            $pdo->commit();
            return true;

        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log($e->getMessage()); // écrit dans le log serveur
            // Temporairement pour déboguer :
            throw $e; // affiche l'erreur directement dans le navigateur
            return false;
        }
    }
}