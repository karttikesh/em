<?php   declare(strict_types=1);
    class Admin extends Controller{
        public function __construct(){
            $this->setLayout('admin');
        }

        public function index($request){
            $context = ['title' => 'Admin Portal'];
            $this->permission($request, 'guest');            
            return $this->render($request, 'admin/admin', $context);
        }

        public function dashboard($request){
            if($request->user->isGuest){
                return redirect('home');
            }
            return $this->render($request, 'admin/admin');
        }

        public function change_password($request){
            return $this->render($request, 'admin/change_password');
        }
    }