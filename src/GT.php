<?php

declare(strict_types=1);

class GT
{
    private readonly PDO $pdo;

    /**
     * @param array{
     *     host: string,
     *     dbname: string,
     *     user: string,
     *     password: string,
     *     port?: string
     * } $options
     */
    public function __construct(array $options)
    {
        $port = $options['port'] ?? '5432';
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $options['host'],
            $port,
            $options['dbname'],
        );
        $this->pdo = new PDO($dsn, $options['user'], $options['password'], [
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
            CREATE INDEX IF NOT EXISTS entities_entity_type_id_idx ON entities (entity_type_id);'
        );
    }

    /**
     * @param list<GTEntity> $entities
     */
    public function syncIndexes(array $entities, bool $reset = false): void
    {
        foreach ($entities as $entity) {
            foreach ($entity->getIndexes() as $index) {
                if ($reset) {
                    $this->pdo->exec(sprintf(
                        'DROP INDEX IF EXISTS %s',
                        $index['index_name'],
                    ));
                }
                $this->pdo->exec(sprintf(
                    'CREATE INDEX IF NOT EXISTS %s ON entities (%s)',
                    $index['index_name'],
                    $index['property'],
                ));
            }
        }
        $stmt = $this->pdo->query(
            "SELECT indexname, indexdef
             FROM pg_indexes
             WHERE schemaname = 'public' AND tablename = 'entities'
             ORDER BY indexname"
        );
        var_dump($stmt->fetchAll(PDO::FETCH_ASSOC));
        die();  
    }
}
