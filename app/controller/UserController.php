<?php
require_once 'C:\wamp64\www\Digital_Garden_Avancee\service\UserService.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\config\Connection.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\User.php';

class UserController
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService(Connection::getConnection());
    }

    public function register()
    {
        $nomComplet = trim($_POST['fullname']);
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if (!$nomComplet || !$username || !$password) {
            echo json_encode(['type' => 'error', 'message' => 'Champs obligatoires']);
            exit;
        }

        $user = new User($username, $password);
        $user->setNomComplet($nomComplet);

        if (!$this->userService->register($user)) {
            echo json_encode(['type' => 'error', 'message' => 'Utilisateur déjà existant']);
            exit;
        }

        echo json_encode([
            'type' => 'success',
            'message' => 'Inscription réussie',
            'redirect' => '../public/login.php'
        ]);
        exit;
    }
    public function login()
    {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if (!$username || !$password) {
            echo json_encode([
                'type' => 'error',
                'message' => 'Champs obligatoires'
            ]);
            exit;
        }

        $user = new User($username, $password);
        $res = $this->userService->login($user);

        if ($res === null) {
            echo json_encode([
                'type' => 'error',
                'message' => 'Identifiants incorrects'
            ]);
            exit;
        }

        if ($res === 'inactive') {
            echo json_encode([
                'type' => 'error',
                'message' => 'Compte non actif'
            ]);
            exit;
        }

        $_SESSION['idUser'] = $res->getId();
        $_SESSION['nom'] = $res->getNomComplet();
        $redirect = '../public/dashboard_user.php';

        if (in_array('admine', $res->getRoles())) {
            $redirect = '../public/dashboard_admine.php';
        }

        echo json_encode([
            'type' => 'success',
            'message' => 'Connexion réussie',
            'redirect' => $redirect,
            'user' => [
                'id' => $res->getId(),
                'nom' => $res->getNomComplet(),
                'roles' => $res->getRoles()
            ]
        ]);
        exit;
    }

    public function getAllUsers()
    {
        $users = $this->userService->getAllUsers();

        $result = [];

        foreach ($users as $user) {
            $result[] = [
                'id' => $user->getId(),
                'nomComplet' => $user->getNomComplet(),
                'username' => $user->getNomUtilisateur(),
                'statut' => $user->getStatut(),
                'roles' => $user->getRoles()
            ];

        }

        echo json_encode([
            'type' => 'success',
            'users' => $result
        ]);
        exit;
    }

    public function accepterUser()
{
    $idUser = $_POST['idUser'];
    $this->userService->accepterUser($idUser);

    echo json_encode([
        'type' => 'success',
        'message' => 'Utilisateur accepté',
        'newStatus' => 'actif'
    ]);
    exit;
}


    public function bloquerUser(): void
    {
        $idUser = $_POST['idUser'];
        $this->userService->bloquerUser($idUser);

        echo json_encode([
            'type' => 'success',
            'message' => 'Utilisateur bloquer',
            'newStatus' => 'bloque'
        ]);
        exit;
    }



}

