<?php
namespace App\Core;

class DatabaseSessionHandler implements \SessionHandlerInterface
{
    private \PDO $pdo;
    private int $lifetime;

    public function __construct(\PDO $pdo, int $lifetime = 3600)
    {
        $this->pdo      = $pdo;
        $this->lifetime = $lifetime;
    }

    /** Appelé au session_start() */
    public function open(string $path, string $name): bool
    {
        return true;
    }

    /** Appelé à la fin du script */
    public function close(): bool
    {
        return true;
    }

    /** Lit les données de session depuis la BDD */
    public function read(string $id): string|false
    {
        $stmt = $this->pdo->prepare('
            SELECT data FROM sessions
            WHERE id = :id AND expires_at > NOW()
        ');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ? $row['data'] : '';
    }

    /** Écrit les données de session en BDD */
    public function write(string $id, string $data): bool
    {
        $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

        $stmt = $this->pdo->prepare("
            INSERT INTO sessions (id, user_id, data, created_at, expires_at)
            VALUES (:id, :user_id, :data, NOW(), NOW() + INTERVAL '1 hour')
            ON CONFLICT (id) DO UPDATE
            SET data       = EXCLUDED.data,
                user_id    = EXCLUDED.user_id,
                expires_at = NOW() + INTERVAL '1 hour'
        ");

        return $stmt->execute([
            'id'      => $id,
            'user_id' => $userId,
            'data'    => $data,
        ]);
    }

    /** Supprime une session (logout) */
    public function destroy(string $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /** Nettoie les sessions expirées */
    public function gc(int $max_lifetime): int|false
    {
        $stmt = $this->pdo->prepare('
            DELETE FROM sessions WHERE expires_at < NOW()
        ');
        $stmt->execute();
        return $stmt->rowCount();
    }
}