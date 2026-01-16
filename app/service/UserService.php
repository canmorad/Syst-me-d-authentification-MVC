<?php
require_once 'C:\wamp64\www\Digital_Garden_Avancee\repository\UserRepository.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\User.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\UserRole.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\repository\roleRepository.php';
require_once 'C:\wamp64\www\Digital_Garden_Avancee\repository\UserRoleRepository.php';



class UserService
{
    private UserRepository $userRepo;

    public function __construct($conn)
    {
        $this->userRepo = new UserRepository($conn);
    }

    public function register($user)
    {
        if ($this->userRepo->findByUsername($user->getNomUtilisateur())) {
            return false;
        }

        return $this->userRepo->addUser($user);
    }

    public function login($user)
    {
        $data = $this->userRepo->findByUsername($user->getNomUtilisateur());

        if (!$data)
            return null;
        if ($data['motDePasse'] !== $user->getMotDePasse())
            return null;
        if ($data['statut'] !== 'actif')
            return 'inactive';

        $user->setId($data['id']);
        $user->setNomComplet($data['nomcomplet']);

        // 🔹 récupérer les rôles
        $roles = $this->userRepo->getRolesByUserId($data['id']);
        $user->setRoles($roles);

        return $user;
    }

    public function getAllUsers(): array
    {
        return $this->userRepo->getAllUsers();
    }

    public function accepterUser($idUser): void
    {
        $this->userRepo->accepterUser($idUser);
    }

    public function bloquerUser($idUser): void
    {
        $this->userRepo->bloquerUser($idUser);
    }

}
