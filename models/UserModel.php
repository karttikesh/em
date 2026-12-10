<?php   declare(strict_types=1);
    class UserModel extends Model{
        public function login($username, $password){
            $sql = "SELECT * FROM users WHERE username = ?";
            $user = $this->query($sql, [$username]);
            if($user->rowCount() > 0){
                $user = $user->fetch();
                if(password_verify($password, $user->password)){
                    alert("Login successfull", "success");
                    $_SESSION['user'] = $user;                    
                    return redirect('admin/dashboard');
                }else{
                    alert("Username or password is wrong. Please check and login again.");
                    return redirect('back');
                }
            }else{
                alert("Username or password is wrong. Please check and login again.");
                return redirect('back');
            }

        }
    }