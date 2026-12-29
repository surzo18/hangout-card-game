<?php

namespace App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @template TModel of Model
 */
interface IReadonlyModelRepository
{
    /**
     * Get raw query builder.
     *
     * @return Builder<TModel>
     */
    public function getQuery(): Builder;

    /**
     * Get all records.
     *
     * @return Collection
     */
    public function all(): Collection;

    /**
     * Find by ID.
     *
     * @param int|string $id
     * @return TModel|null
     */
    public function find(int|string $id): ?Model;

    /**
     * Get key-value pairs.
     *
     * @param string $column
     * @param string|null $key
     * @return iterable
     */
    public function pluck(string $column, ?string $key = null): iterable;

    /**
     * Count records.
     *
     * @return int
     */
    public function count(): int;

    /**
     * Get all by conditions.
     *
     * @param array<string, mixed> $conditions
     * @return Collection
     */
    public function where(array $conditions): Collection;

    /**
     * Find first by column.
     *
     * @param string $column
     * @param mixed $value
     * @return Model|null
     */
    public function firstWhere(string $column, mixed $value): ?Model;

    /**
     * Alias for firstWhere.
     *
     * @param string $column
     * @param mixed $value
     * @return Model|null
     */
    public function findBy(string $column, mixed $value): ?Model;

    /**
     * Paginate records.
     *
     * @param int $perPage
     * @return LengthAwarePaginator<TModel>
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    /**
     * Check if exists.
     *
     * @param string $column
     * @param mixed $value
     * @return bool
     */
    public function existsBy(string $column, mixed $value): bool;

    /**
     * Load relations.
     *
     * @param array|string $relations
     * @return Builder<TModel>
     */
    public function with(array|string $relations): Builder;

    /**
     * Apply filters.
     *
     * @param array<string, mixed> $filters
     * @return Builder<TModel>
     */
    public function applyFilters(array $filters): Builder;
}
