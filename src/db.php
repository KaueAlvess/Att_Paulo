<?php
class DB {
    private $pdo;
    public function __construct($path) {
        $dir = dirname($path);
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $init = !file_exists($path);
        $this->pdo = new PDO('sqlite:' . $path);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        if ($init) $this->init();
    }
    private function init() {
        $this->pdo->exec('CREATE TABLE pessoas (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, age INTEGER NOT NULL)');
    }
    public function pdo() {
        return $this->pdo;
    }
}
