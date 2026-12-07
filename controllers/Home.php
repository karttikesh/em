<?php   declare(strict_types=1);
    class Home extends Controller{
        public function index($request){
            return $this->render($request, 'home');
        }

        public function about($request){
            return $this->render($request, 'home');
        }
    }