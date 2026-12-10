<?php   declare(strict_types=1);
    class Home extends Controller{
        private UserModel $userModel;
        public function __construct(){
            $this->userModel = $this->registerModel('UserModel');
        }

        public function index($request){
            if($request->user->isUser){
                return redirect('admin/dashboard');
            }
            if($request->method === 'POST'){
                return $this->userModel->login($request->postData->username, $request->postData->password);
            }
            return $this->render($request, 'home');
        }

        public function logout($request){
            if($request->method === 'POST' && isset($request->postData->logout)){
                unset($_SESSION['user']);
                $request->user->isUser = false;
                $request->user->isGuest = true;
                alert("Sussessfully logout.", 'success');
                return redirect('home');
            }else{
                return $this->error($request);
            }
        }
    }