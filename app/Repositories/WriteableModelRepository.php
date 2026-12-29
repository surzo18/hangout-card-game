<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

/**
 * @template TModel of Model
 * @extends ReadonlyModelRepository<TModel>
 */
abstract class WriteableModelRepository extends ReadonlyModelRepository implements IWriteableModelRepository
{
    /**
     * Create a new model record.
     *
     * @param array $attributes
     * @return TModel
     */
    public function create(array $attributes): Model
    {
        /** @var Model */
        return $this->model->create($attributes);
    }

    /**
     * Create multiple model instances one by one (with events).
     *
     * @param array<array<string, mixed>> $records
     * @return TModel
     */
    public function createMany(array $records): iterable
    {
        $models = [];

        foreach ($records as $attributes) {
            /** @var Model $model */
            $model = $this->model->create($attributes);
            $models[] = $model;
        }

        return $models;
    }

    /**
     * First or create a model by attributes.
     *
     * @param array $attributes
     * @param array $values
     * @return Model
     */
    public function firstOrCreate(array $attributes, array $values = []): Model
    {
        /** @var Model */
        return $this->query()->firstOrCreate($attributes, $values);
    }

    /**
     * Update a model instance.
     *
     * @param Model $model
     * @param array $attributes
     * @return bool
     */
    public function update(Model $model, array $attributes): bool
    {
        return $model->update($attributes);
    }

    /**
     * Update a model by its ID.
     *
     * @param int|string $id
     * @param array $attributes
     * @return bool
     */
    public function updateById(int|string $id, array $attributes): bool
    {
        return $this->query()->whereKey($id)->update($attributes) > 0;
    }

    /**
     * Bulk update records by key.
     *
     * @param array<array<string, mixed>> $records
     * @param string $key
     * @param array $columnsToUpdate
     * @return void
     */
    public function bulkUpdate(array $records, string $key = 'id', array $columnsToUpdate = []): void
    {
        $this->model->upsert($records, [$key], $columnsToUpdate);
    }

    /**
     * Delete a model instance.
     *
     * @param Model $model
     * @return bool
     */
    public function delete(Model $model): bool
    {
        return $model->delete();
    }

    /**
     * Delete a model by its ID.
     *
     * @param int|string $id
     * @return bool
     */
    public function deleteById(int|string $id): bool
    {
        return $this->query()->whereKey($id)->delete() > 0;
    }

    /**
     * Delete multiple records by their keys.
     *
     * @param array<int|string> $ids
     * @return int Number of records deleted.
     */
    public function bulkDelete(array $ids): int
    {
        return $this->query()->whereIn($this->model->getKeyName(), $ids)->delete();
    }

    /**
     * Insert multiple records at once (no events).
     *
     * @param array<array<string, mixed>> $records
     * @return bool
     */
    public function bulkInsert(array $records): bool
    {
        return $this->model->insert($records);
    }
}
