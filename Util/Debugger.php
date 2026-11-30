<?php declare(strict_types=1);

namespace Loki\Debugger\Util;

class Debugger
{
    private const MAX_DEPTH = 5;

    /**
     * @var array<string, mixed>
     */
    private array $data = [];

    public function add(string $name, mixed $value): void
    {
        $this->data[$name] = $this->normalize($value, 0);
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    private function normalize(mixed $value, int $depth): mixed
    {
        if ($value === null || is_scalar($value)) {
            return $value;
        }

        if (is_object($value)) {
            return get_class($value);
        }

        if (false === is_array($value)) {
            return get_debug_type($value);
        }

        if ($depth >= self::MAX_DEPTH) {
            return 'array(' . count($value) . ')';
        }

        $normalized = [];
        foreach ($value as $key => $subValue) {
            $normalized[$key] = $this->normalize($subValue, $depth + 1);
        }

        return $normalized;
    }
}
