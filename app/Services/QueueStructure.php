<?php

namespace App\Services;

use InvalidArgumentException;

class QueueStructure
{
    private array $items = [];

    public function __construct(array $items = [])
    {
        $this->items = array_values($items);
    }

    public static function create(): self
    {
        return new self();
    }

    public function enqueue(string $value): void
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException('El valor no puede estar vacio.');
        }

        $this->items[] = $value;
    }

    public function dequeue(): ?string
    {
        if ($this->isEmpty()) {
            return null;
        }

        return array_shift($this->items);
    }

    public function search(string $term): array
    {
        $term = mb_strtolower(trim($term));

        if ($term === '') {
            return [];
        }

        return array_values(array_filter(
            $this->toDetailedArray(),
            fn (array $item): bool => str_contains(mb_strtolower($item['value']), $term)
        ));
    }

    public function clear(): void
    {
        $this->items = [];
    }

    public function front(): ?string
    {
        return $this->items[0] ?? null;
    }

    public function back(): ?string
    {
        if ($this->isEmpty()) {
            return null;
        }

        return $this->items[array_key_last($this->items)];
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function toArray(): array
    {
        return $this->items;
    }

    public function toDetailedArray(): array
    {
        return array_map(
            fn (string $value, int $index): array => [
                'position' => $index + 1,
                'value' => $value,
                'is_front' => $index === 0,
                'is_back' => $index === array_key_last($this->items),
            ],
            $this->items,
            array_keys($this->items)
        );
    }
}
