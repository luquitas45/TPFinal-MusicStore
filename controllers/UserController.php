<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../config/DataBase.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class UserController {

    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }


    public function showLogin() {
        require_once __DIR__ . '/../views/public/login.php';
    }

    public function showRegister() {
        require_once __DIR__ . '/../views/public/register.php';
    }

    public function profile() {
        $this->checkAuth();
        require_once __DIR__ . '/../views/client/profile.php';
    }


    public function login() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = $_POST["email"] ?? null;
            $pass  = $_POST["password"] ?? null;

            $user = $this->userModel->getByEmail($email);

            if ($user && password_verify($pass, $user->getPass())) {
                $db = Database::getInstance()->getConnection();
                $user->loadRoles($db);

                $_SESSION["user"] = [
                    "id" => $user->getId(),
                    "name" => $user->getNombre(),
                    "email" => $user->getMail(),
                    "roles" => $user->getRoles()
                ];
                
                header("Location: /TPFinal-MusicStore/index.php"); 
                exit;
            } else {
                $_SESSION["error"] = "Credenciales incorrectas.";
                header("Location: /TPFinal-MusicStore/views/public/login.php");
                exit;
            }
        }
    }


    public function register() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nombre = $_POST["username"] ?? null;
            $email  = $_POST["email"] ?? null;
            $pass   = $_POST["password"] ?? null;

            if ($this->userModel->getByEmail($email)) {
                $_SESSION["error"] = "El email ya está registrado.";
                header("Location: /TPFinal-MusicStore/views/public/register.php");
                exit;
            }

            $newUser = new User();
            $newUser->setNombre($nombre);
            $newUser->setMail($email);
            $newUser->setPass(password_hash($pass, PASSWORD_BCRYPT));

            $userId = $this->userModel->create($newUser);

            if ($userId) {
                $this->userModel->asignarRol($userId, 2); // 2 = Cliente
                $_SESSION["success"] = "Cuenta creada. Inicia sesión.";
                header("Location: /TPFinal-MusicStore/views/public/login.php");
                exit;
            } else {
                $_SESSION["error"] = "Error en la base de datos.";
                header("Location: /TPFinal-MusicStore/views/public/register.php");
                exit;
            }
        }
    }

    public function updateProfile() {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user']['id'];
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $pass = $_POST['password']; 

            $hashedPass = null;
            if (!empty($pass)) {
                $hashedPass = password_hash($pass, PASSWORD_BCRYPT);
            }

            if ($this->userModel->update($id, $nombre, $email, $hashedPass)) {
                $_SESSION['user']['name'] = $nombre;
                $_SESSION['user']['email'] = $email;
                header("Location: /TPFinal-MusicStore/index.php");
                exit;
            }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /TPFinal-MusicStore/views/public/login.php");
        exit;
    }



    private function checkAuth() {
        if (!isset($_SESSION['user'])) {
            header("Location: /TPFinal-MusicStore/views/public/login.php");
            exit;
        }
    }
}


if (isset($_GET['action'])) {
    $controller = new UserController();

    switch ($_GET['action']) {
        case 'login':         $controller->login();         break;
        case 'register':      $controller->register();      break;
        case 'logout':        $controller->logout();        break;
        case 'profile':       $controller->profile();       break;
        case 'updateProfile': $controller->updateProfile(); break;
        default:              $controller->showLogin();     break;
    }
}