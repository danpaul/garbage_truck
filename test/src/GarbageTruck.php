<?php

declare(strict_types=1);

class GarbageTruck
{
    private readonly PDO $pdo;

    public function __construct(
        string $host,
        string $dbname,
        string $user,
        string $password,
        string $port = '5432',
    ) {
        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $dbname);
        $this->pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    public function init(): void
    {
        $this->pdo->exec(
            'CREATE TABLE IF NOT EXISTS entity_types (
                id SMALLINT PRIMARY KEY,
                entity TEXT NOT NULL
            );
            CREATE TABLE IF NOT EXISTS entities (
                id BIGSERIAL PRIMARY KEY,
                entity_type_id SMALLINT NOT NULL REFERENCES entity_types(id),
                data JSONB,
                content JSONB
            );
            CREATE INDEX IF NOT EXISTS entities_entity_type_id_idx ON entities (entity_type_id);
            CREATE INDEX IF NOT EXISTS entities_data_gin_idx ON entities USING GIN (data);'
        );
    }
}
