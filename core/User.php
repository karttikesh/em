<?php   declare(strict_types=1);
    class User extends Model{
        public ?object $user;
        public bool $isUser;
        public bool $isAdmin;
        public bool $isSuperUser;
        public string $role;
        public function __construct(){
            $user = [
                'id' => 1,
                'name' => 'Karttikesh Kumar',
                'mobile' => '9973024161',
                'role' => 'principal',
                'username' => 'karttikesh',
                'password' => 'Dilkyakare',
                'profile' => ['dob' => '21-Oct-1983', 'gender' => 'male', 'city' => 'Darbhanga'],
            ];
            $this->user = toObject($user);
            // $this->user = null;
            // $this->isUser = $this->user ? true : false;
            $this->isUser = false;
            $this->isAdmin = $this->user->role === 'admin' ? true : false;
            $this->role = $this->user->role;
            $this->isSuperUser = $this->user->role === 'superUser' ? true : false;
        }

        public function definedRole(){
            return DEFINED_ROLE;
        }

        private function isLogin(){
            return true;
        }
    }
