<?php
namespace App\Models;

use App\Core\Model;

class NotificationModel extends Model
{
    public function sendToMany(array $userIds, string $message): bool
    {
        if (empty($userIds) || empty(trim($message))) {
            return false;
        }

        // Simule l'envoi / sauvegarde des notifications pour chaque client
        foreach ($userIds as $userId) {
            error_log(sprintf('[NotificationModel] Envoi à user_id #%d : %s', (int)$userId, $message));
        }

        return true;
    }
}
