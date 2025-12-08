<?php

require_once 'AppController.php';
require_once __DIR__.'/../repository/UserRepository.php';

class SecurityController extends AppController{

    private $userRepository;

    public function __construct(){
        $this->userRepository = new UserRepository();
    }


    public function login(){

          if (!$this->isPost()) {
            return $this->render('login');
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        var_dump($email, $password);

                if (empty($email) || empty($password)) {
            return $this->render('login', ['messages' => 'Fill all fields']);
        }

        $userRow = $this->userRepository->getUserByEmail($email);

        if (!$userRow) {
            return $this->render('login', ['messages' => 'User not found']);
        }

        if (!password_verify($password, $userRow['password'])) {
            return $this->render('login', ['messages' => 'Wrong password']);
        }

        //todo create user session

        return $this->render("dashboard", ['cards' => []]);
        // $url = "http://$_SERVER[HTTP_HOST]";
        // header("Location: {$url}/dashboard");
        
        //TODO get data from login form
        // check if users is in database
        // render dashboard after sucesfull auth


  

        return $this->render("login", ["message" => "Błędne hasło!"]);
    }

    public function register(){

        if (!$this->isPost()) {
            return $this->render('register');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';
        $firstName = $_POST['firstName'] ?? '';
        $lastName = $_POST['lastName'] ?? '';

        if ($password !== $password2){
            return $this->render("register", ['messages' => 'Hasla sie nie zgadzaja']);
        }
        //TODO check if user exists
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $this->userRepository->createUser(
            $email, $hashedPassword, $firstName, $lastName
        );
    
        return $this->render("login", ['messages' => 'Udalo sie zarejestrowac, zaloguj sie.']);
    }
}