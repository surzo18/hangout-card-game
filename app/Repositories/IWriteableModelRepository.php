<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

/**
 * @template TModel of Model
 * @extends IReadonlyModelRepository<TModel>
 */
interface IWriteableModelRepository extends IReadonlyModelRepository
{
    /**
     * Create a new model record.
     *
     * @param array<string, mixed> $attributes
     * @return TModel
     */
    public function create(array $attributes): Model;

    /**
     * Create multiple model instances (with events).
     *
     * @param array<array<string, mixed>> $records
     * @return Model
     */
    public function createMany(array $records): iterable;

    /**
     * First or create a model by attributes.
     *
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $values
     * @return Model
     */
    public function firstOrCreate(array $attributes, array $values = []): Model;

    /**
     * Update a model instance.
     *
     * @param Model $model
     * @param array<string, mixed> $attributes
     * @return bool
     */
    public function update(Model $model, array $attributes): bool;

    /**
     * Update a model by its ID.
     *
     * @param int|string $id
     * @param array<string, mixed> $attributes
     * @return bool
     */
    public function updateById(int|string $id, array $attributes): bool;

    /**
     * Bulk update records by key.
     *
     * @param array<array<string, mixed>> $records
     * @param string $key
     * @param array<string> $columnsToUpdate
     */
    public function bulkUpdate(array $records, string $key = 'id', array $columnsToUpdate = []): void;

    /**
     * Delete a model instance.
     *
     * @param Model $model
     * @return bool
     */
    public function delete(Model $model): bool;

    /**
     * Delete a model by ID.
     *
     * @param int|string $id
     * @return bool
     */
    public function deleteById(int|string $id): bool;

    /**
     * Delete multiple records by IDs.
     *
     * @param array<int|string> $ids
     * @return int
     */
    public function bulkDelete(array $ids): int;

    /**
     * Insert multiple records at once (no events).
     *
     * @param array<array<string, mixed>> $records
     * @return bool
     */
    public function bulkInsert(array $records): bool;
}
