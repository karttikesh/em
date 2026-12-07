<?php declare(strict_types=1);
  class Users{
    private $user;
    private UserModel $model;

    public function __construct(){
      $this->model = new UserModel();
      $this->user = Session::get('USER');
    }

    public static function user(){
      return new Users();
    }

    public function create(
      string $name,
      string $username,
      string $mobile,
      string $email,
      string $password = 'User@123',
      string $repassword = 'User@123',
      string $role = 'admin',
      string $status = 'Active'
    ){
        if(strlen($name) < 3){
            return [false, "Enter correct name."];
        }else if(strlen($username) < 4){
            return [false, "Username should be atleast 4 charecter long."];
        }else if(strlen($password) < 6 || strlen($password) > 16){
            return [false, "Password length should be 6 to 16"];
        }else if($password !== $repassword){
            return [false, "Password not matched."];
        }else if(strlen($mobile) !== 10){
            return [false, "Mobile: $mobile should have only 10 digits"];
        }else if($this->model->checkDuplicate('username', $username)){
            return [false, "Username $username is already exist."];
        }else if($this->model->checkDuplicate('mobile', $mobile)){
            return [false, "Mobile number $mobile is already exist."];
        }      
        else if($this->model->checkDuplicate('email', $email)){
            return [false, "Email : $email is already exist."];
        }
        $password = password_hash($password, PASSWORD_BCRYPT);
        $value = [
            'name' => $name,
            'username' => $username,
            'mobile' => $mobile,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'status' => $status,
        ];

        $insert = $this->model->create($value);
        if($insert){
            return [true, $insert];
        }
        alert("Something went wrong");
        return redirect('back');
    }    

    public function currentUserDetails(){
      return $this->user;
    }

    public function getUsers(string $order = 'ASC', int $limit = 10, int $offset = 0): bool|\PDOStatement{
      return $this->model->getUsers($order, $limit, $offset);
    }

    public function getUserById(int $id){
      return $this->model->getUserBy('id', $id);
    }

    public function updateUser(array $data, array $where){
      $update = $this->model->updateUser($data, $where);
      if($update){
        alert("Succefully updated", "success");
        Session::delete('form');
        if($this->user->role !== 'admin' || $this->user->id == $where['id']){
            Session::set('USER', $this->getUserById($this->user->id));
            return redirect(\Core\URL::getName('profile'));
        }
        return redirect(\Core\URL::getName('view-user', ['id' => $where['id']]));
    }
    alert("Something went wrong");
    return redirect('back');
    }

    public function userPasswordReset(array $column, array $where){
      return $this->model->updateUserPassword($column, $where);
    }

    public function changeUserPhoto(string $image, array $where){
      return $this->model->changeProfilePhoto($image, $where);
    }

    public function deleteUser(int $id): bool|int{
      return $this->model->deleteUser($id);
    }

    public function authenticate($username, $password){
      $user = $this->model->getUserBy('username', $username);
      if($user && password_verify($password, $user->password)){
        unset($user->password);
        Session::set('USER', $user);
        $this->user = $user;
        return true;
      }
      return false;
    }

    public function id(): String|bool{
      if($this->isLogin()){
        return $this->user->id;
      }
      return false;
    }

    public function name(): String|bool{
      if($this->isLogin()){
        return $this->user->fname.' '.$this->user->lname;
      }
      return false;
    }

    public function username(): String|bool{
      if($this->isLogin()){
        return $this->user->username;
      }
      return false;
    }

    public function role(): String|bool{
      if($this->isLogin()){
        return $this->user->role;
      }
      return false;
    }

    public function password(): String|bool{
      if($this->isLogin()){
        return $this->user->password;
      }
      return false;
    }

    public function email(): String|bool{
      if($this->isLogin()){
        return $this->user->email;
      }
      return false;
    }

    public function mobile(): String|bool{
      if($this->isLogin()){
        return $this->user->mobile;
      }
      return false;
    }

    public function updated(): String|bool|null {
      if($this->isLogin()){
        return $this->user->updated;
      }
      return false;
    }

    public function created(): String|bool{
      if($this->isLogin()){
        return $this->user->created;
      }
      return false;
    }

    public function status(): String|bool{
      if($this->isLogin()){
        return $this->user->status;
      }
      return false;
    }

    public function isLogin(): bool{
      if($this->user !== null){
        return true;
      }
      return false;
    }
  }