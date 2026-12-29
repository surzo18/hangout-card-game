<?php

namespace App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @template TModel of Model
 */
abstract class ReadonlyModelRepository implements IReadonlyModelRepository
{
    /**
     * @param Model $model
     */
    public function __construct(protected Model $model)
    {
    }

    /**
     * Get a new query builder instance.
     *
     * @return Builder<TModel>
     */
    protected function query(): Builder
    {
        return $this->model->newQuery();
    }

    /**
     * Expose raw query builder (e.g. for chaining externally).
     *
     * @return Builder<TModel>
     */
    public function getQuery(): Builder
    {
        return $this->query();
    }

    /**
     * Get all records.
     *
     * @return Collection<int, TModel>
     */
    public function all(): Collection
    {
        return $this->query()->get();
    }

    /**
     * Find a model by its ID.
     *
     * @param int|string $id
     * @return TModel|null
     */
    public function find(int|string $id): ?Model
    {
        /** @var TModel|null */
        return $this->query()->find($id);
    }

    /**
     * Get key-value pairs from the model.
     *
     * @param string $column
     * @param string|null $key
     * @return iterable
     */
    public function pluck(string $column, ?string $key = null): iterable
    {
        return $this->query()->pluck($column, $key);
    }

    /**
     * Count all records.
     *
     * @return int
     */
    public function count(): int
    {
        return $this->query()->count();
    }

    /**
     * Get all models matching multiple conditions.
     *
     * @param array<string, mixed> $conditions
     * @return Collection<int, TModel>
     */
    public function where(array $conditions): Collection
    {
        $query = $this->query();

        foreach ($conditions as $column => $value) {
            $query->where($column, $value);
        }

        return $query->get();
    }

    /**
     * Find the first model matching a column and value.
     *
     * @param string $column
     * @param mixed $value
     * @return Model|null
     */
    public function firstWhere(string $column, mixed $value): ?Model
    {
        /** @var Model|null */
        return $this->query()->where($column, $value)->first();
    }

    /**
     * Alias of firstWhere for semantic usage.
     *
     * @param string $column
     * @param mixed $value
     * @return Model|null
     */
    public function findBy(string $column, mixed $value): ?Model
    {
        return $this->firstWhere($column, $value);
    }

    /**
     * Paginate model records.
     *
     * @param int $perPage
     * @return LengthAwarePaginator<TModel>
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()->paginate($perPage);
    }

    /**
     * Check existence by column and value.
     *
     * @param string $column
     * @param mixed $value
     * @return bool
     */
    public function existsBy(string $column, mixed $value): bool
    {
        return $this->query()->where($column, $value)->exists();
    }

    /**
     * Eager load relations.
     *
     * @param array|string $relations
     * @return Builder<TModel>
     */
    public function with(array|string $relations): Builder
    {
        return $this->query()->with($relations);
    }

    /**
     * Apply dynamic filters to the query.
     *
     * @param array<string, mixed> $filters
     * @return Builder<TModel>
     */
    public function applyFilters(array $filters): Builder
    {
        $query = $this->query();

        foreach ($filters as $key => $value) {
            if (is_array($value)) {
                $query->whereIn($key, $value);
            } else {
                $query->where($key, $value);
            }
        }

        return $query;
    }
}
