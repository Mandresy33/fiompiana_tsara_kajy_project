<?php
namespace App\Models;

use App\Core\Model;

class ForumModel extends Model
{
    public function getSubjects(): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT fs.*, u.name, u.firstname, u.email
            FROM forumsubject fs
            JOIN users u ON u.id = fs.farmer_id
            ORDER BY fs.creation_date DESC
        ');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getSubjectById(int $id): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT fs.*, u.name, u.firstname, u.email
            FROM forumsubject fs
            JOIN users u ON u.id = fs.farmer_id
            WHERE fs.id = :id
        ');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getResponses(int $subjectId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT fr.*, u.name, u.firstname
            FROM forumresponse fr
            JOIN users u ON u.id = fr.user_id
            WHERE fr.subject_id = :subject_id
            ORDER BY fr.response_date ASC
        ');
        $stmt->execute(['subject_id' => $subjectId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function createSubject(int $farmerId, string $title, string $content, string $tags): int
    {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO forumsubject (farmer_id, title, content, tags, creation_date, view_number, reaction_number)
            VALUES (:farmer_id, :title, :content, :tags, CURRENT_TIMESTAMP, 0, 0)
            RETURNING id
        ');
        $stmt->execute([
            'farmer_id' => $farmerId,
            'title' => $title,
            'content' => $content,
            'tags' => $tags,
        ]);
        return (int)$stmt->fetchColumn();
    }

    public function createResponse(int $subjectId, int $userId, string $content): int
    {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO forumresponse (subject_id, user_id, content, response_date, "isSolution")
            VALUES (:subject_id, :user_id, :content, CURRENT_TIMESTAMP, false)
            RETURNING id
        ');
        $stmt->execute([
            'subject_id' => $subjectId,
            'user_id' => $userId,
            'content' => $content,
        ]);
        return (int)$stmt->fetchColumn();
    }

    public function getCategories(): array
    {
        return [
            ['id' => 1, 'name' => 'Santé'],
            ['id' => 2, 'name' => 'Finance'],
            ['id' => 3, 'name' => 'Technique'],
            ['id' => 4, 'name' => 'Marché'],
        ];
    }
}
