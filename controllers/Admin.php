<?php   declare(strict_types=1);
    class Admin extends Controller{
        public function index($request){
            $context = ['title' => 'Admin Portal'];
            $this->permission($request, 'guest');
            $this->setLayout('admin');
            return $this->render($request, 'admin/admin', $context);
        }
    }