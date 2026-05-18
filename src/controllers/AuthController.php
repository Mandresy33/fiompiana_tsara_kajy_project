<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;

class AuthController extends Controller
{
    // Affiche le formulaire
    public function index(): void
    {
        $this->render('auth/login', [
            'title' => 'Connexion',
            'error' => null,
        ], 'auth');
    }

    // Traite le formulaire
    public function store(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        // 1. Validation champs vides
        if (empty($email) || empty($password)) {
            $this->render('auth/login', [
                'title' => 'Connexion',
                'error' => 'Veuillez remplir tous les champs.',
            ], 'auth');
            return;
        }

        // 2. Chercher l'utilisateur en base
        $userModel = new UserModel();
        $user      = $userModel->getUserByEmail($email);

        // 3. Vérifier mot de passe
        if (!$user || !password_verify($password, $user['password'])) {
            $this->render('auth/login', [
                'title' => 'Connexion',
                'error' => 'Email ou mot de passe incorrect.',
            ], 'auth');
            return;
        }

        // 4. Créer la session
        session_start();
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email']= $user['email'];
        $_SESSION['user_account_type'] = $user['account_type'];

        // 5. Rediriger vers l'accueil
        header('Location: /welcome');
        exit;
    }

    // Déconnexion
    public function logout(): void
    {
        session_start();
        session_destroy();
        header('Location: /login');
        exit;
    }
    public function welcome(): void
{
    // Protéger la page : si pas connecté → retour login
    if (empty($_SESSION['user_id'])) {
        header('Location: /login');
        exit;
    }

    $this->render('auth/welcome', [
        'title'     => 'Bienvenue',
        'name'      => $_SESSION['user_name']  ?? 'Utilisateur',
        'email'     => $_SESSION['user_email'] ?? '',
        'account_type' => $_SESSION['user_account_type'] ?? 'simple',
    ], 'auth');
}
}