<?php
session_start();

class Database {
    public $dbSettings;
    public $host;
    public $db;
    public $user;
    public $passwd;
    public $charset;

    public function __construct($iniFileName) {
        $this->dbSettings = parse_ini_file($iniFileName);
        $this->host = $this->dbSettings['HOST'];
        $this->db = $this->dbSettings['DB'];
        $this->user = $this->dbSettings['USER'];
        $this->passwd = $this->dbSettings['PASSWD'];
        $this->charset = $this->dbSettings['CHARSET'];
    }

    public function connect() {
        return new PDO(
            "mysql:host=$this->host;dbname=$this->db;charset=$this->charset",
            $this->user,
            $this->passwd,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
}

function redir($path) {
    header('Location: ' . $path);
    exit;
}

$db = new Database('Server.ini');
$pdo = $db->connect();

if (isset($_SESSION['USER'])) {
    $USER = $_SESSION['USER'];
} else {
    $USER = NULL;
}

function isAdmin() {
    global $USER;
    return $USER && (int)$USER['ID_Access_rights'] === 1;
}

?>