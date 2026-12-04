<?php

namespace Source\Repositories\Base;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct()
    {
        $this->model = $this->model();
    }

    abstract protected function model(): Model;

    protected function newQuery(): Builder
    {
        return $this->model->newQuery();
    }

    protected function applyConditions(array $conditions): Builder
    {
        $query = $this->newQuery();
        foreach ($conditions as $field => $value) {
            $query->where($field, $value);
        }
        return $query;
    }

    public function findById(int $id) { return $this->newQuery()->find($id); }
    public function getAll() { return $this->newQuery()->get(); }
    public function findWhere(array $conditions) { return $this->applyConditions($conditions)->get(); }
    public function findWhereFirst(array $conditions) { return $this->applyConditions($conditions)->first(); }
    public function create(array $data) { return $this->newQuery()->create($data); }
    public function insert(array $data) { return $this->newQuery()->insert($data); }

    public function update(Model $model, array $data)
    {
        $model->update($data);
        return $model->refresh();
    }

    public function updateById(int $id, array $data)
    {
        $model = $this->findById($id);
        return $model ? $this->update($model, $data) : null;
    }

    // delete/deleteById/destroy go through the Eloquent Model, so SoftDeletes and events are respected.
    public function delete(Model $model) { return $model->delete(); }

    public function deleteById(int $id): bool
    {
        $model = $this->findById($id);
        return $model ? (bool) $model->delete() : false;
    }

    public function destroy(array $ids): int
    {
        $removed = 0;
        foreach ($this->newQuery()->whereIn('id', $ids)->get() as $model) {
            $removed += $model->delete() ? 1 : 0;
        }
        return $removed;
    }
    public function count(array $conditions = []) { return $this->applyConditions($conditions)->count(); }
    public function exists(array $conditions) { return $this->applyConditions($conditions)->exists(); }
    public function paginate(int $perPage = 15, array $conditions = []) { return $this->applyConditions($conditions)->paginate($perPage); }
}
