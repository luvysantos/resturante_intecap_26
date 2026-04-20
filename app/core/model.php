<?php

require_once __DIR__ . '/DB.php';

class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }
}