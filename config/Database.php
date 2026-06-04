<?php

class Database{
    private string $host = 'localhost';
    private string $db_name = 'pasteleria';
    private string $username = 'root';
    private string $password = '';
    private ?PDO $conn = null;
}