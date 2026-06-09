<?php

namespace App\Repositories;

use App\Exceptions\ApplicationException;
use Illuminate\Container\Container as Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

abstract class BaseRepository extends Filterable
{

    /**
     * @var Model
     */
    protected $model;

    protected $relationMethods;

    /**
     * @var Application
     */
    protected $app;

    /**
     * @param Application $app
     *
     * @throws \Exception
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->makeModel();
    }


    /**
     * Configure the Model
     *
     * @return string
     */
    abstract public function model();

    /**
     * Make Model instance
     *
     * @return Model
     * @throws \Exception
     *
     */
    public function makeModel()
    {
        $model = $this->app->make($this->model());

        if (!$model instanceof Model) {
            throw new \Exception("Class {$this->model()} must be an instance of Illuminate\\Database\\Eloquent\\Model");
        }

        return $this->model = $model;
    }

    /**
     * Paginate records for scaffold.
     *
     * @param int $per_page
     * @param array $columns
     */
    public function paginate($per_page, $columns = ['*'], $order_by_fields = [])
    {
        $query = $this->allQuery();

        if (!empty($order_by_fields)) {
            foreach ($order_by_fields as $field => $direction) {
                $query->orderBy($field, $direction);
            }
        }

        if ($per_page == -1) {
            return $query->get();
        }

        return $query->paginate($per_page, $columns);
    }

    /**
     * Build a query for retrieving all records.
     *
     * @param array $search
     * @param int|null $skip
     * @param int|null $limit
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function allQuery($search = [], $skip = null, $limit = null)
    {
        $query = $this->model->newQuery();

        if (count($search)) {
            foreach ($search as $key => $value) {
                $query->where($key, $value);
            }
        }

        if (!is_null($skip)) {
            $query->skip($skip);
        }

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query;
    }

    /**
     * Retrieve all records with given filter criteria
     *
     * @param array $search
     * @param int|null $skip
     * @param int|null $limit
     * @param array $columns
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function all($search = [], $skip = null, $limit = null, $columns = ['*'], $except = [], $order_by_fields = [])
    {
        $query = $this->allQuery($search, $skip, $limit);

        if (!empty($except)) {
            foreach ($except as $key => $value) {
                $query->whereNotIn($key, $value);
            }
        }

        if (!empty($order_by_fields)) {
            foreach ($order_by_fields as $field => $direction) {
                $query->orderBy($field, $direction);
            }
        }

        return $query->get($columns);
    }

    public function getIn($ids, $search = [], $with = [], $columns = ["*"], $order_by_fields = [])
    {
        $query = $this->model->newQuery()->whereIn("id", $ids);

        if (!empty($search))
            $query->where($search);

        if (!empty($order_by_fields)) {
            foreach ($order_by_fields as $field => $direction) {
                $query->orderBy($field, $direction);
            }
        }

        if (!empty($with))
            $query->with($with);

        return $query->get($columns);
    }

    public function getInKey($key, $ids, $search = [], $with = [], $columns = ["*"], $order_by_fields = [])
    {
        $query = $this->model->newQuery()->whereIn($key, $ids);

        if (!empty($search))
            $query->where($search);

        if (!empty($order_by_fields)) {
            foreach ($order_by_fields as $field => $direction) {
                $query->orderBy($field, $direction);
            }
        }

        if (!empty($with))
            $query->with($with);

        return $query->get($columns);
    }

    public function allGroupBy($search = [], $sumField = "", $columns = ['*'])
    {
        $query = $this->allQuery($search);

        $query->groupBy($columns)->selectRaw("sum($sumField) as $sumField")->addSelect($columns);

        return $query->toSql();

        return $query->get($columns);
    }

    public function search($like_search = [], $search = [], $per_page = 10, $order_by_fields = [], $with = [])
    {
        $query = $this->allQuery($search);

        if (!empty($like_search))
            foreach ($like_search as $key => $value)
                $query->where($key, "ilike", '%' . $value . '%');

        if (!empty($order_by_fields)) {
            foreach ($order_by_fields as $field => $direction) {
                $query->orderBy($field, $direction);
            }
        }

        $query->with($with);

        if ($per_page == 0) {
            return $query->get();
        }
        return $query->paginate($per_page);
    }

    public function orSearchLike($like_search = [], $search = [], $per_page = 10, $order_by_fields = [], $with = [])
    {
        $query = $this->allQuery($search);

        if (!empty($like_search))
            foreach ($like_search as $key => $value) {
                $allValue = explode(" ", $value);
                // $count = count($allValue);
                $query->where($key, "ilike", '%' . $value . '%');
                foreach ($allValue as $va) {
                    $query->orWhere($key, "ilike", '%' . $va . '%');
                }
            }

        if (!empty($order_by_fields)) {
            foreach ($order_by_fields as $field => $direction) {
                $query->orderBy($field, $direction);
            }
        }

        $query->with($with);

        if ($per_page == 0) {
            return $query->get();
        }
        return $query->paginate($per_page);
    }

    public function allQueryWith($search = [], $with = [], $withCount = [], $nullatt = [], $skip = null, $limit = null, $columns = ['*'])
    {
        $query = $this->allQuery($search, $skip, $limit);

        if (count($nullatt)) {
            foreach ($nullatt as $key => $value) {
                $query->whereNull($key);
            }
        }
        $query->with($with);
        $query->withCount($withCount);
        return $query;
    }

    public function allWith($search = [], $with = [], $nullatt = [], $skip = null, $limit = null, $columns = ['*'], $order_by_fields = [], $with_count = [], $except = [], $without_scopes = [])
    {
        $query = $this->allQuery($search, $skip, $limit);

        if (!empty($without_scopes)) {
            $query->withoutGlobalScopes($without_scopes);
        }

        if (count($nullatt)) {
            foreach ($nullatt as $key => $value) {
                $query->whereNull($key);
            }
        }

        if (!empty($except)) {
            foreach ($except as $key => $value) {
                $query->whereNotIn($key, $value);
            }
            // $query->whereNotIn('id', $except);
        }

        if (!empty($order_by_fields)) {
            foreach ($order_by_fields as $field => $direction) {
                $query->orderBy($field, $direction);
            }
        }

        $query->with($with);
        $query->withCount($with_count);
        return $query->get($columns);
    }

    public function allWithPagination($page_size = 0, $search = [], $with = [], $nullatt = [], $skip = null, $limit = null, $order_by_fields = ["id" => "desc"], $notnullatt = [])
    {
        $query = $this->allQuery($search, $skip, $limit);

        if (count($nullatt)) {
            foreach ($nullatt as $key => $value) {
                $query->whereNull($key);
            }
        }

        if (count($notnullatt)) {
            foreach ($notnullatt as $key => $value) {
                $query->whereNotNull($key);
            }
        }

        $query->with($with);

        foreach ($order_by_fields as $column => $direction) {
            $query->orderBy($column, $direction);
        }

        if ($page_size != 0) {
            return $query->paginate($page_size);
        }

        return $query->get();
    }

    public function getFirst($search = [], $skip = null, $limit = null, $columns = ['*'], $with = [], $with_count = [])
    {
        $query = $this->allQuery($search, $skip, $limit);

        $query->select($columns);

        $query->with($with);
        $query->withCount($with_count);
        return $query->first();
    }

    public function firstOrCreate($search = [], $searchLike = [], $attributes = [])
    {
        $query = $this->allQuery()->where($search);

        if (!empty($searchLike)) {
            foreach ($searchLike as $key => $value) {
                $query->where($key, "ilike", $value);
            }
        }

        $model = $query->first();

        if (is_null($model)) {
            $model = $this->model->newQuery()->create(array_merge($search, $searchLike, $attributes));
        }

        return $model;
    }

    public function updateOrCreate($search = [], $searchLike = [], $attributes = [])
    {
        $query = $this->allQuery()->where($search);

        if (!empty($searchLike)) {
            foreach ($searchLike as $key => $value) {
                $query->where($key, "ilike", "%$value%");
            }
        }

        $model = $query->first();

        if (is_null($model)) {
            $model = $this->model->newQuery()->create(array_merge($search, $searchLike, $attributes));
        } else {
            $model->fill(array_merge($search, $searchLike, $attributes));
            $model->save();
        }

        return $model;
    }

    public function checkExisting($search, $withoutGlobalScopes = false)
    {
        $query = $this->model->newQuery();

        if ($withoutGlobalScopes)
            $query->withoutGlobalScopes();

        return $query->where($search)->exists();
    }

    /**
     * Character set options for code generation.
     */
    const CHARSET_NUMERIC = 'numeric';
    const CHARSET_ALPHA = 'alpha';
    const CHARSET_ALPHANUMERIC = 'alphanumeric';

    /**
     * Generate a unique code with configurable length and character set.
     *
     * @param string $column_name  Column to check uniqueness against.
     * @param array  $search       Additional conditions for uniqueness check.
     * @param bool   $unique_code  Whether to enforce uniqueness.
     * @param int    $length       Total length of the generated code.
     * @param array  $used_codes   Array of codes already used (in-memory deduplication).
     * @param string $charset      Character set: 'numeric', 'alpha', or 'alphanumeric'.
     * @param int    $maxAttempts  Maximum generation attempts before throwing.
     */
    public function generateUniqueCode(
        string $column_name = "code",
        array $search = [],
        bool $unique_code = true,
        int $length = 16,
        array $used_codes = [],
        string $charset = self::CHARSET_NUMERIC,
        int $maxAttempts = 10
    ): string {
        $characters = match ($charset) {
            self::CHARSET_ALPHA        => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
            self::CHARSET_ALPHANUMERIC => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',
            default                    => '0123456789',
        };

        $prefix = substr(now()->timestamp, -4);
        $charactersLength = strlen($characters);
        $code = $prefix;

        while (strlen($code) < $length) {
            $code .= $characters[random_int(0, $charactersLength - 1)];
        }

        if ($unique_code && (in_array($code, $used_codes) || $this->checkExisting(array_merge([$column_name => $code], $search)))) {
            if ($maxAttempts <= 1) {
                throw new \RuntimeException("Failed to generate a unique code after maximum attempts.");
            }

            return $this->generateUniqueCode($column_name, $search, $unique_code, $length, $used_codes, $charset, $maxAttempts - 1);
        }

        return $code;
    }

    public function countByFilters($filters)
    {
        $query = $this->applyFilters($filters)->query_filter;
        return $query->count();
    }

    public function allCount($search = [], $skip = null, $limit = null)
    {
        $query = $this->allQuery($search, $skip, $limit);

        return $query->count();
    }

    /**
     * Count records matching the given search criteria.
     *
     * @param array $search
     * @return int
     */
    public function count($search = [])
    {
        return $this->allQuery($search)->count();
    }

    public function firstOrFail($search, $columns = ["*"])
    {
        return $this->model->newQuery()->where($search)->firstOrFail($columns);
    }

    public function whereNotIn($ids = [], $search = [], $skip = null, $limit = null, $columns = ['*'])
    {
        $query = $this->allQuery($search, $skip, $limit);
        $query = $query->whereNotIn('id', $ids);
        return $query->get($columns);
    }

    /**
     * Create model record
     *
     * @param array $input
     *
     * @return Model
     */
    public function create($input)
    {
        $model = $this->model->newInstance($input);

        $model->save();

        return $model;
    }

    public function createManyModels($models)
    {
        $this->model->newQuery()->insert($models);
    }

    /**
     * Find model record for given id
     *
     * @param int $id
     * @param array $columns
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|Model|null
     */
    public function find($id, $columns = ['*'], $lock_for_update = false, $withOutGlobalScopes = false)
    {
        $query = $this->model->newQuery();

        if ($withOutGlobalScopes)
            $query->withOutGlobalScopes();

        if ($lock_for_update)
            $query->lockForUpdate();

        return $query->find($id, $columns);
    }

    public function findOrFail($id, $columns = ['*'], $with = [])
    {
        $query = $this->model->newQuery();
        $query->with($with);

        return $query->findOrFail($id, $columns);
    }

    public function findWith($id, $with, $columns = ["*"], $lock_for_update = false, $withOutGlobalScopes = false, $withCount = [])
    {
        $query = $this->model->newQuery();

        if ($withOutGlobalScopes)
            $query->withOutGlobalScopes();

        if ($lock_for_update)
            $query->lockForUpdate();

        return $query->with($with)->withCount($withCount)->find($id, $columns);
    }


    /**
     * Update model record for given id
     *
     * @param array $input
     * @param int $id
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|Model
     */
    public function update($input, $id, $search = [])
    {
        $query = $this->model->newQuery();

        if ($id != null)
            $query->where(["id" => $id]);

        if (!empty($search))
            $query->where($search);


        $model = $query->firstOrFail();
        $model->fill($input);

        $model->save();

        return $model;
    }

    public function updateBulk($input = [], $search = [])
    {
        $query = $this->model->newQuery();

        $query->where($search);

        $model = $query->update($input);

        return $model;
    }

    public function updateBulkWhereIn($input, $key, $ids = [], $search = [], $globalScopes = [])
    {
        $query = $this->model->newQuery();

        if (!empty($globalScopes))
            $query->withoutGlobalScopes($globalScopes);

        $query->whereIn($key, $ids);

        if (!empty($search))
            $query->where($search);

        $model = $query->update($input);

        return $model;
    }

    /**
     * @param int $id
     *
     * @return bool|mixed|null
     * @throws \Exception
     *
     */
    public function delete($id, $with = [], $search = [])
    {
        DB::beginTransaction();

        $query = $this->model->newQuery()->where("id", $id);

        if (!empty($search))
            $query->where($search);

        $model = $query->first();

        if (!$model) {
            throw new ApplicationException("cant delete cause model doesnt found", 400);
            return $model;
        }

        foreach ($with as $key => $value) {
            $model->$value()->delete();
        }

        if (method_exists($model, "trashed") && $model->trashed() && $this->deleteAble($model)) {
            $this->deleteRelatedItems($id);
            $model->delete();
            DB::commit();
            return true;
        }

        if (!method_exists($model, "trashed") && $this->deleteAble($model)) {
            $this->deleteRelatedItems($id);
            $model->delete();
            DB::commit();
            return true;
        }

        $model->delete();

        DB::commit();

        return true;
    }

    public function deleteMany($ids)
    {
        $this->model->newQuery()->whereIn("id", $ids)->delete();
    }

    /**
     * @param $conditions array
     * @return bool|mixed|null
     * @throws \Exception
     *
     */
    public function deleteByCondition($conditions, $force_delete = false)
    {
        $query = $this->model->newQuery()->where($conditions);

        if ($force_delete)
            return $query->forceDelete();

        return $query->delete();
    }

    public function deleteByConditionWithRelation($conditions, $relations = [], $force_delete = false)
    {
        $query = $this->model->newQuery()->where($conditions);

        $items = $query->get();

        foreach ($items as $item) {
            foreach ($relations as $relation) {
                if ($item->$relation()) {
                    $item->$relation()->delete();
                }
            }

            if ($force_delete) {
                $item->forceDelete();
            } else {
                $item->delete();
            }
        }

        return true;
    }

    public function deleteAble($model)
    {
        return true;
    }

    public function deleteRelatedItems($model_id)
    {
        return true;
    }

    public function deleteWhereIn($ids, string $key, bool $force_delete = false)
    {
        $query = $this->model->newQuery()->whereIn($key, $ids);

        if ($force_delete)
            $query->forceDelete();

        $query->delete();
    }
}
