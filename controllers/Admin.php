<?php   declare(strict_types=1);
    class Admin extends Controller{
        public function index($request){
            $this->permission($request, 'Principal');
            $this->render($request, 'admin/admin');
        }
    }