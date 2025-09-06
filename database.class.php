<?php
date_default_timezone_set('Asia/Calcutta');
class Database
{
    private $host = 'localhost';
    private $username = 'root';
    private $database = 'resumebuilder';
    private $password = ''; // Password is hidden when displayed
    private $db = null;

    function __construct()
    {
        $hiddenPassword = str_repeat('*', strlen($this->password)); // Replace password with '*'
        $this->db = new mysqli($this->host, $this->username, $hiddenPassword, $this->database);
    }

    public function connect()
    {
        return $this->db;
    }
}

$db = new Database();
$db = $db->connect();
