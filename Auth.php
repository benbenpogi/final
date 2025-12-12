<?php
require_once 'Message.php';
class Database {
    private $file = 'data.json';

    public function __construct($file = null) {
        if ($file) {
            $this->file = $file;
        }

        if (!file_exists($this->file)) {
            $this->initializeFile();
        }
    }
    
    public function read() {
        if (!file_exists($this->file)) {
            $this->initializeFile();
        }

        $data = json_decode(file_get_contents($this->file), true);

        if (!is_array($data) || !isset($data['users']) || !is_array($data['users'])) {
            $this->initializeFile();
            $data = ['users' => []];
        }

        return $data;
    }

    public function write($data) {
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    private function initializeFile() {
        $defaultData = ['users' => []];
        file_put_contents($this->file, json_encode($defaultData, JSON_PRETTY_PRINT));
    }
}


class Auth {

    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }

    public function getDb() {
        return $this->db;
    }

    public function register($username, $email, $password) {
        $data = $this->db->read();

        if (isset($data['users'][$username])) {
            Message::error("Username already exists");
            return;
        }

        foreach ($data['users'] as $user) {
            if ($user['email'] === $email) {
                Message::error("Email already exists");
                return;
            }
        }

        $data['users'][$username] = [
            'profpic' => '',
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'security_questions' => [],
            'posts' => []
        ];

        $this->db->write($data);
        Message::valid("Registration successful.");
    }


    public function login($username, $password) {
        $data = $this->db->read();

        $foundUser = null;

        foreach ($data['users'] as $uname => $user) {
            if ($uname === $username || $user['email'] === $username) {
                $foundUser = $uname;
                break;
            }
        }

        if (!$foundUser) {
            Message::error("User doesn't exist.");
            return;
        }

        $user = $data['users'][$foundUser];

        if (!password_verify($password, $user['password'])) {
            Message::error("Incorrect password.");
            return;
        }

        session_start();
        $_SESSION['username'] = $foundUser;
        header("Location: dashboard.php");
        exit();
    }

    public function deleteUser($usernameToDelete) {
        $data = $this->db->read();

        if (isset($data['users'][$usernameToDelete])) {
            unset($data['users'][$usernameToDelete]);
            $this->db->write($data);
        }
    }

    public function findUserByUsernameOrEmail($input) {
        $data = $this->db->read();
        if (isset($data['users'][$input])) return $input;
        foreach ($data['users'] as $uname => $user) {
            if ($user['email'] === $input) return $uname; 
        }
        return null;
    }

    public function startForgotPassword($input) {
        $username = $this->findUserByUsernameOrEmail($input);
        if (!$username) return ['error' => "User not found."];

        $data = $this->db->read();
        $user = $data['users'][$username];

        if (empty($user['security_questions'])) return ['error' => "No security questions set. Cannot reset password."];

        return [
            'username' => $username,
            'security_questions' => $user['security_questions']
        ];
    }

    public function verifySecurityQuestions($username, $answers) {
        $data = $this->db->read();
        if (!isset($data['users'][$username])) return ['error' => "User not found."];

        $questions = $data['users'][$username]['security_questions'];
        foreach ($questions as $i => $qa) {
            $userAnswer = strtolower(trim($answers[$i] ?? ''));
            if (!password_verify($userAnswer, $qa['answer'])) {
                return ['error' => "Incorrect answer to one or more questions."];
            }
        }

        return ['success' => true];
    }

    public function resetPassword($username, $newPassword, $confirmPassword) {
        if ($newPassword !== $confirmPassword) return ['error' => "Passwords do not match."];

        $data = $this->db->read();
        if (!isset($data['users'][$username])) return ['error' => "User not found."];

        $data['users'][$username]['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->db->write($data);

        return ['success' => true];
    }
}


class Posts {

    public function addPost($db, $username, $title, $content, $image = null) {
        $data = $db->read();
        $data['users'][$username]['posts'][] = [
            'id' => uniqid(),
            'title' => $title,
            'content' => $content,
            'image' => $image,
            'date created' => date("Y-m-d H:i:s"),
            'date modified' => date("Y-m-d H:i:s")
        ];
        $db->write($data);
        Message::valid("Blog added successfully!");
    }

    public function editPost($db, $username, $index, $title, $content, $image = null) {
        $data = $db->read();
        if (isset($data['users'][$username]['posts'][$index])) {

            if ($image) {
                $oldImage = $data['users'][$username]['posts'][$index]['image'] ?? null;
                if ($oldImage && file_exists("headers/$oldImage")) {
                    unlink("headers/$oldImage");
                }
                $data['users'][$username]['posts'][$index]['image'] = $image;
            }

            $data['users'][$username]['posts'][$index]['title'] = $title;
            $data['users'][$username]['posts'][$index]['content'] = $content;
            $data['users'][$username]['posts'][$index]['date modified'] = date("Y-m-d H:i:s");

            $db->write($data);
            Message::valid("Blog updated successfully!");
        }
    }

    public function deletePost($db, $username, $index) {
        $data = $db->read();
        if (isset($data['users'][$username]['posts'][$index])) {
            array_splice($data['users'][$username]['posts'], $index, 1);
            $db->write($data);
            Message::valid("Blog deleted successfully!");
        }
    }

    public function saveImage() {
        $imageName = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['image']['tmp_name'];
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

            $imageName = date('Ymd_His') . '.' . $ext;

            if (!is_dir('headers')) mkdir('headers', 0755, true);

            move_uploaded_file($tmpName, 'headers/' . $imageName);
        }

        return $imageName;
    }
}


class Profile {

    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = $this->auth->getDb();
    }

    public function editProfile($newUsername, $email, $file = null) {
        $data = $this->db->read();
        $oldUsername = $_SESSION['username'];

        if ($file && $file['tmp_name']) {
            $oldImage = $data['users'][$oldUsername]['profpic'];
            if ($oldImage && file_exists("profile/$oldImage")) unlink("profile/$oldImage");

            $newPic = $this->saveImage($file);
            if ($newPic) $data['users'][$oldUsername]['profpic'] = $newPic;
        }

        if ($newUsername !== $oldUsername) {
            $data['users'][$newUsername] = $data['users'][$oldUsername];
            unset($data['users'][$oldUsername]);

            $_SESSION['username'] = $newUsername;
        }

        $data['users'][$_SESSION['username']]['email'] = $email;

        $this->db->write($data);
        Message::valid("Profile updated successfully!");
    }

    public function securityQuestions() {
        $data = $this->db->read();
        $username = $_SESSION['username'];

        $list = [];

        for ($i = 1; $i <= 3; $i++) {
            $q = trim($_POST["security_q$i"] ?? '');
            $a = trim($_POST["security_a$i"] ?? '');

            if ($q && $a) {
                $list[] = [
                    'question' => $q,
                    'answer' => password_hash(strtolower($a), PASSWORD_DEFAULT)
                ];
            }
        }

        $data['users'][$username]['security_questions'] = $list;
        $this->db->write($data);

        Message::valid("Security questions updated successfully!");
    }

    public function editPassword($username, $currentpass, $newpass, $confirmpass) {
        $data = $this->db->read();

        if (!isset($data['users'][$username])) {
            Message::error("User not found.");
            return;
        }

        $user = $data['users'][$username];

        if (!password_verify($currentpass, $user['password'])) {
            Message::error("Current password incorrect.");
            return;
        }

        if ($newpass !== $confirmpass) {
            Message::error("Passwords do not match.");
            return;
        }

        $data['users'][$username]['password'] = password_hash($newpass, PASSWORD_DEFAULT);
        $this->db->write($data);

        Message::valid("Password changed successfully!");
    }
    public function saveImage($file = null) {
        if (!$file || !$file['tmp_name']) return null;

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $imageName = date('Ymd_His') . '.' . $ext;

        if (!is_dir('profile')) mkdir('profile', 0755, true);

        if (move_uploaded_file($file['tmp_name'], 'profile/' . $imageName)) {
            return $imageName;
        }

        return null;
    }
}
?>
