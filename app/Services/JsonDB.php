<?php

namespace App\Services;

use Illuminate\Support\Str;

class JsonDB
{
    protected array $collections = [
        'users',
        'categories',
        'suppliers',
        'products',
        'orders',
        'order_items',
        'carts',
        'notifications',
        'messages',
        'wishlists',
        'personal_access_tokens',
    ];

    public function __construct()
    {
        $this->ensureDataDir();
        $this->ensureCollections();
    }

    protected function ensureDataDir(): void
    {
        $dir = storage_path('data');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    protected function ensureCollections(): void
    {
        foreach ($this->collections as $collection) {
            $file = $this->getFile($collection);
            if (!file_exists($file)) {
                file_put_contents($file, json_encode([]));
            }
        }
    }

    protected function getFile(string $collection): string
    {
        return storage_path('data/' . $collection . '.json');
    }

    public function read(string $collection): array
    {
        $file = $this->getFile($collection);
        $content = file_get_contents($file);
        return json_decode($content, true) ?? [];
    }

    public function write(string $collection, array $data): void
    {
        $file = $this->getFile($collection);
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function insert(string $collection, array $data): int|string
    {
        $data = $this->read($collection);
        $id = Str::uuid()->toString();
        $data[$id] = array_merge(['id' => $id, 'created_at' => now()->toISOString(), 'updated_at' => now()->toISOString()], $data);
        $this->write($collection, $data);
        return $id;
    }

    public function find(string $collection, string $id): ?array
    {
        $data = $this->read($collection);
        return $data[$id] ?? null;
    }

    public function where(string $collection, string $field, $value): array
    {
        $data = $this->read($collection);
        return array_filter($data, fn($item) => ($item[$field] ?? null) === $value);
    }

    public function firstWhere(string $collection, string $field, $value): ?array
    {
        $results = $this->where($collection, $field, $value);
        return !empty($results) ? reset($results) : null;
    }

    public function update(string $collection, string $id, array $data): bool
    {
        $all = $this->read($collection);
        if (!isset($all[$id])) {
            return false;
        }
        $all[$id] = array_merge($all[$id], $data, ['updated_at' => now()->toISOString()]);
        $this->write($collection, $all);
        return true;
    }

    public function delete(string $collection, string $id): bool
    {
        $all = $this->read($collection);
        if (!isset($all[$id])) {
            return false;
        }
        unset($all[$id]);
        $this->write($collection, $all);
        return true;
    }

    public function all(string $collection): array
    {
        return $this->read($collection);
    }

    public function count(string $collection): int
    {
        return count($this->read($collection));
    }

    public function truncate(string $collection): void
    {
        $this->write($collection, []);
    }

    public function seed(string $collection, array $data): void
    {
        $existing = $this->read($collection);
        if (empty($existing)) {
            $indexed = [];
            foreach ($data as $item) {
                $id = $item['id'] ?? Str::uuid()->toString();
                $indexed[$id] = array_merge(['id' => $id, 'created_at' => now()->toISOString(), 'updated_at' => now()->toISOString()], $item);
            }
            $this->write($collection, $indexed);
        }
    }
}
