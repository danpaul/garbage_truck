<?php

declare(strict_types=1);

class GTEntity
{

    private string $namespace;
    private string $separator;

    /**
     * @param array{separator?: string} $options
     */
    public function __construct(array $options = [])
    {
        $this->separator = $options['separator'] ?? '_';

        $reflection = new ReflectionClass($this);
        $this->namespace = strtolower($reflection->getName()) . $this->separator;
    }

    /**
     * @return list<array{property: string, index_name: string, type: string}>
     */
    public function getIndexes(): array
    {
        $indexes = [];
        $reflection = new ReflectionClass($this);
        foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            if ($property->getDeclaringClass()->getName() !== $reflection->getName()) {
                continue;
            }
            $type = $property->getType()?->__toString() ?? '';
            if (str_starts_with($type, '?')) {
                $type = substr($type, 1);
            }
            $name = $property->getName();
            $entity = strtolower($reflection->getShortName());
            $indexes[] = [
                'property' => $this->jsonIndexExpression($name, $type),
                'index_name' => "entities_{$entity}_{$name}_{$type}_idx",
                'type' => $type,
            ];
        }

        return $indexes;
    }

    private function jsonIndexExpression(string $propertyName, string $type): string
    {
        $path = "data->>'{$this->namespace}{$propertyName}'";
        $cast = match ($type) {
            'int' => '::integer',
            'float' => '::double precision',
            'bool' => '::boolean',
            default => '',
        };

        return $cast === '' ? "({$path})" : "(({$path}){$cast})";
    }

}