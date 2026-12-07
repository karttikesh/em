<?php   declare(strict_types=1);
    class Admin extends Controller{
        public function index($request){
            $this->permission($request, 'All');
            // echo "<br>This is index method of Admin Class<br>";
        }
    }