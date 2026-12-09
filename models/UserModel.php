<?php   declare(strict_types=1);
    namespace models;
    class UserModel extends Model{
        public function login($username, $password){
            $sql = "SELECT * FROM users WHERE username = ?";
            $user = $this->query($sql, [$username]);
            prnt($user, __FILE__, __LINE__, true);
        }
    }