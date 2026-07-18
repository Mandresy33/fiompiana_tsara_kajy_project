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
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email']= $user['email'];
        $_SESSION['user_account_type'] = $user['account_type'];

        // 5. Rediriger vers l'accueil
        $destination = match($_SESSION['user_account_type']) {
            'supplier' => '/supplier/dashboard',
            'farmer'   => '/farmer/projects',
            'client'   => '/client/demands',
            default    => '/welcome',
        };
        header('Location: ' . $destination);
        exit;
    }

    // Déconnexion
    public function logout(): void
    {
        //session_start();
        session_destroy();
        header('Location: /login');
        exit;
    }
    // Affiche le formulaire d'inscription
    public function register(): void
    {
        $this->render('auth/register', [
            'title' => 'Inscription',
            'error' => null,
            // Remettre les anciennes valeurs en cas d'erreur (absentes au premier chargement)
            'old'   => [],
        ], 'auth');
    }

    // Traite le formulaire d'inscription
    public function registerStore(): void
    {
        $userModel = new UserModel();

        // Récupération
        $name         = trim($_POST['name']         ?? '');
        $firstname    = trim($_POST['firstname']    ?? '');
        $email        = trim($_POST['email']        ?? '');
        $password     = trim($_POST['password']     ?? '');
        $account_type = trim($_POST['account_type'] ?? '');
        $localisation = trim($_POST['localisation'] ?? '');
        $language     = trim($_POST['language']     ?? 'en');
        $land_area          = trim($_POST['land_area']          ?? '');
        $year_of_experience = trim($_POST['year_of_experience'] ?? '');
        $client_type        = trim($_POST['client_type']        ?? '');
        $preference         = trim($_POST['preference']         ?? '');
        $phones = array_filter(
            array_map('trim', $_POST['phones'] ?? []),
            fn($p) => $p !== ''
        );

        // Conserver les valeurs pour ré-affichage en cas d'erreur
        $old = compact(
            'name','firstname','email','account_type',
            'localisation','language','land_area',
            'year_of_experience','client_type','preference'
        );

        // Validation
        $error = null;
        if (empty($name) || empty($firstname) || empty($email) || empty($password) || empty($account_type)) {
            $error = "Tous les champs obligatoires doivent être remplis.";
        } elseif (!in_array($account_type, ['farmer', 'client', 'supplier'], true)) {
            // "admin" n'est volontairement pas autorisé via l'auto-inscription publique.
            $error = "Type de compte invalide.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Adresse email invalide.";
        } elseif (strlen($password) < 6) {
            $error = "Le mot de passe doit contenir au moins 6 caractères.";
        } elseif ($userModel->emailExists($email)) {
            $error = "Cet email est déjà utilisé.";
        } elseif ($account_type === 'farmer' && (
            empty($land_area) || !is_numeric($land_area) ||
            empty($year_of_experience) || !is_numeric($year_of_experience)
        )) {
            $error = "Pour un agriculteur, la superficie et les années d'expérience (numériques) sont obligatoires.";
        } elseif (empty($phones)) {
            $error = "Au moins un numéro de téléphone est requis.";
        } elseif ($account_type === 'client' && empty($client_type)) {
            $error = "Pour un client, le type de client est obligatoire.";
        }

        if ($error) {
            $this->render('auth/register', [
                'title' => 'Inscription',
                'error' => $error,
                'old'   => $old,
            ], 'auth');
            return;
        }

        // Création
        $success = $userModel->createUserWithDetails(
            $name, $firstname, $email, $password, $account_type, $localisation, $language,
            (float)$land_area, (int)$year_of_experience, $client_type, $preference, $phones
        );

        if ($success) {
            $this->render('auth/register_success', [
                'title'    => 'Compte créé',
                'firstname' => $firstname,
            ], 'auth');
        } else {
            $this->render('auth/register', [
                'title' => 'Inscription',
                'error' => "Échec de la création du compte. Réessayez.",
                'old'   => $old,
            ], 'auth');
        }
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