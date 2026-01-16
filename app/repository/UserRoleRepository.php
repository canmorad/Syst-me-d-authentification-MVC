<?php
// require_once '../config/Connection.php';
// require_once '../entity/Role.php';
// require_once '../repository/UserRole.php';
class UserRoleRepository
{
    private $conn;
    private $utilisateurRole;

    public function __construct($conn)
    {
        $this->conn = $conn;
        // $this->utilisateurRole = new UserRole();
    }

    public function addUserRole($userRole)
    {
        $query = "insert into utilisateurRoles (idUtilisateur, idRole)
        values (:idUtilisateur, :idRole)";
        $stm = $this->conn->prepare($query);

        $stm->execute([
            ':idUtilisateur' =>  $userRole->getUtilisateur()->getId(),
            ':idRole' => $userRole->getRole()->getId()
        ]);
    }

//     public function findByRole($role)
//     {
//         $query = "select * from roles where role:role";
//         $stm = $this->conn->prepare($query);

//         $rowRole = $stm->execute([
//             ':role' => $role
//         ]);

//         $rowRole = $stm->fetch();

//         if ($rowRole) {
//             $r = new Role($rowRole['role']);
//             $r->setId($rowRole['id']);
//             return $r;
//         }

//         return null;
//     }
}
