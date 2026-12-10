<?php   declare(strict_types=1);
    class User{
        public ?object $user;
        public bool $isUser = false;
        public bool $isGuest = true;
        public function __construct(){
            $user = $_SESSION['user'] ?? null;
            if($user){
                $this->user = $user;
                $this->isUser = true;
                $this->isGuest = false;
            }
        }
    }
