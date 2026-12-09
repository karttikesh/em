<?php   declare(strict_types=1);
    class Home extends Controller{
        private Model $userModel;
        public function __construct(){
            $this->userModel = new UserModel();
        }

        public function index($request){
            if($request->method === 'POST'){
                prnt($request->postData, __FILE__, __LINE__, true);
            }
            return $this->render($request, 'home');
        }
    }