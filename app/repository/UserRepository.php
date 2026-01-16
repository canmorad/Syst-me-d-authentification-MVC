<?php
require_once 'C:\wamp64\www\Digital_Garden_Avancee\entity\User.php';
class UserRepository
{
    private $conn;
    private $utilisateurRoleRepository;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addUser($user)
    {
        $query = "insert into utilisateurs (nomComplet, nomUtilisateur, motDePasse)
        values (:nomComplet, :nomUtilisateur, :motDePasse)";
        $stm = $this->conn->prepare($query);

        $stm->execute([
            ':nomComplet' => $user->getNomComplet(),
            ':nomUtilisateur' => $user->getNomUtilisateur(),
            ':motDePasse' => $user->getMotDePasse()
        ]);

        $user->setId($this->conn->lastInsertId());
        return $user;
    }

    public function accepterUser($idUser)
    {
        $query = "update utilisateurs 
              set statut = 'actif' 
              where id = :id";
        $stm = $this->conn->prepare($query);
        return $stm->execute([
            ':id' => $idUser
        ]);
    }

    public function bloquerUser($idUser)
    {
        $query = "update utilisateurs 
              set statut = 'bloque' 
              where id = :id";
        $stm = $this->conn->prepare($query);
        return $stm->execute([
            ':id' => $idUser
        ]);
    }

    public function mettreEnAttente($idUser)
    {
        $query = "update utilisateurs 
              set statut = 'en_attente' 
              where id = :id";
        $stm = $this->conn->prepare($query);
        return $stm->execute([
            ':id' => $idUser
        ]);
    }


    public function findByUsername($username)
    {
        $query = "
                select u.id, u.nomcomplet, u.nomutilisateur, u.motDePasse, u.statut, r.role
                from utilisateurs u
                join utilisateurroles ur on u.id = ur.idutilisateur
                join roles r on ur.idrole = r.id
                where u.nomutilisateur = :username
            ";

        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':username' => $username
        ]);

        $user = $stm->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            return $user;
        }
        return null;
    }

    public function getRolesByUserId($idUser)
    {
        $query = "SELECT r.role 
              FROM roles r
              JOIN utilisateurRoles ur ON r.id = ur.idRole
              WHERE ur.idUtilisateur = :idUser";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['idUser' => $idUser]);
        $roles = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return $roles;
    }

    public function getAllUsers(): array
    {
        $sql = "
        SELECT 
            u.id,
            u.nomComplet,
            u.nomUtilisateur,
            u.statut,
            u.dateInscription,
            r.role
        FROM utilisateurs u
        LEFT JOIN utilisateurRoles ur ON ur.idUtilisateur = u.id
        LEFT JOIN roles r ON r.id = ur.idRole
        ORDER BY u.dateInscription DESC
    ";

        $stm = $this->conn->prepare($sql);
        $stm->execute();
        $rows = $stm->fetchAll(PDO::FETCH_ASSOC);

        $users = [];

        foreach ($rows as $row) {
            $id = $row['id'];

            if (!isset($users[$id])) {
                $user = new User($row['nomUtilisateur'], '');
                $user->setId($id);
                $user->setNomComplet($row['nomComplet']);
                $user->setStatut($row['statut']);
                // $user->setDateInscription($row['dateInscription']);
                $user->setRoles([]);
                $users[$id] = $user;
            }

            if ($row['role']) {
                $roles = $users[$id]->getRoles();
                $roles[] = $row['role'];
                $users[$id]->setRoles(array_unique($roles));
            }
        }

        return array_values($users);
    }

    public function findById($user)
    {
        $query = "select * from utilisateurs where id = :id";
        $stm = $this->conn->prepare($query);

        $res = $stm->execute([
            ':id' => $user->getId()
        ]);

        $res = $stm->fetch();

        if ($res) {
            $user->setNomUtilisateur($res['nomUtilisateur']);
            $user->setMotDePasse($res['motDePasse']);
            return $user;
        }
        return null;
    }

}
