<?php
require_once 'model/User.php';

class AuthController {

    // LOGIN
    public function login(){

        if($_SERVER['REQUEST_METHOD']=='POST'){

            $model = new User();

            $user = $model->login(
                $_POST['email'],
                $_POST['password']
            );

            if($user){

$_SESSION['user'] = [
"user_id"=>$user['user_id'],
"full_name"=>$user['full_name'],
"email"=>$user['email'],
"role_id"=>$user['role_id']
];

header("Location: index.php");
exit;
}

            $error="Sai tài khoản hoặc mật khẩu";
        }

        require 'view/login.php';
    }

    // REGISTER
    public function register(){

        if($_SERVER['REQUEST_METHOD']=='POST'){

            $model = new User();

            $model->register($_POST);

            // auto login
            $user = $model->login(
                $_POST['email'],
                $_POST['password']
            );

            $_SESSION['user'] = [
"user_id"=>$user['user_id'],
"full_name"=>$user['full_name'],
"email"=>$user['email'],
"role_id"=>$user['role_id']
];

            header("Location: index.php");
            exit;
        }

        require 'view/register.php';
    }

    // LOGOUT
    public function logout(){
        session_destroy();
        header("Location: index.php");
    }
}