<?php

declare(strict_types=1);

final class Connection
{
    private string $host;
    private int $port;
    private string $database;
    private string $username;
    private string $password;
    private string $charset;

    public function __construct(
        string $host,
        int $port,
        string $database,
        string $username,
        string $password,
        string $charset = 'utf8mb4'
    ) {
        $this->host = $host;
        $this->port = $port;
        $this->database = $database;
        $this->username = $username;
        $this->password = $password;
        $this->charset = $charset;
    }

    public function createPdo(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $this->host,
            $this->port,
            $this->database,
            $this->charset
        );

        $options = array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        );

        // Bases en la nube (TiDB, Aiven, etc.) exigen conexión cifrada (TLS).
        // Se activa con DB_SSL=true; DB_SSL_CA permite indicar otro certificado.
        if (filter_var(EnvLoader::get('DB_SSL'), FILTER_VALIDATE_BOOLEAN)) {
            $options[PDO::MYSQL_ATTR_SSL_CA] = EnvLoader::get('DB_SSL_CA', '/etc/ssl/certs/ca-certificates.crt');
        }

        $pdo = new PDO($dsn, $this->username, $this->password, $options);

        return $pdo;
    }
}