<?php

namespace App\Repositories;

use Illuminate\Support\Str;
use ReflectionMethod;

abstract class Filterable
{
    public $query_filter;
    public $added_filters = [];
    public $associatedTables = [];
    protected $model;

    public function paginateByFilters(
        $filters,
        $with = [],
        $page_size = 0,
        $search = [],
        $order_by_fields = [],
        $columns = ["*"],
        $with_count = [],
        $except = []
    ) {
        $query = $this->paginateByFiltersAsQuery($filters, $with, $search, $order_by_fields, $columns, $except);

        foreach ($with_count as $relation => $callback) {
            if (is_numeric($relation)) {
                $query->withCount($callback);
            } else {
                if (is_callable($callback)) {
                    $query->withCount([$relation => $callback]);
                } else {
                    $query->withCount($relation);
                }
            }
        }

        if ($page_size != 0) {
            return $query->distinct()->paginate($page_size);
        }

        return $query->distinct()->get();
    }

    public function paginateByFiltersAsQuery($filters, $with = [], $search = [], $order_by_fields = [], $columns = ["*"], $except = [])
    {
        $query = $this->applyFilters($filters)->query_filter;

        $query->addSelect($columns);

        foreach ($search as $key => $value) {
            if (is_array($value)) {
                $query->where($key, $value["condition"], $value["value"]);
                continue;
            }

            $query->where($key, $value);
        }

        if (!empty($except)) {
            foreach ($except as $key => $value) {
                $query->whereNotIn($key, $value);
            }
        }

        $query->with($with);

        foreach ($order_by_fields as $field_name => $direction) {
            $query->orderBy($field_name, $direction);
        }

        $this->query_filter = null;
        $this->associatedTables = [];

        return $query;
    }


    public function applyFilters($filters): Filterable
    {
        if (empty($this->query_filter))
            $this->query_filter = $this->model->newQuery();

        if ($filters == null)
            return $this;

        foreach ($filters as $key => $value) {
            $this->execFilter($key, $value);
        }

        foreach ($this->added_filters as $key => $value) {
            $this->execFilter($key, $value);
        }

        $this->added_filters = [];

        return $this;
    }

    public function addLeftJoin($right_table, $left_col, $condition, $right_col, $join_table_alias = null): Filterable
    {
        $table_name = $right_table;

        if ($join_table_alias != null) {
            $table_name = $join_table_alias;
            $right_table .= " As " . $table_name;
        }

        if (array_key_exists($table_name, $this->associatedTables))
            return $this;

        $this->query_filter->leftJoin($right_table, $left_col, $condition, $right_col);

        $this->associatedTables[$table_name] = true;

        return $this;
    }

    public function addSubLeftJoin($right_table, $closure_func, $join_table_alias = null): Filterable
    {
        $table_name = $right_table;

        if ($join_table_alias != null) {
            $table_name = $join_table_alias;
            $right_table .= " As " . $table_name;
        }

        if (array_key_exists($table_name, $this->associatedTables))
            return $this;

        $this->query_filter->leftJoin($right_table, $closure_func);

        $this->associatedTables[$table_name] = true;

        return $this;
    }

    public function addSubQueryLeftJoin($sub_table, $join_table_alias, $closure_func): Filterable
    {
        $table_name = $join_table_alias;

        if (array_key_exists($table_name, $this->associatedTables))
            return $this;

        $this->query_filter->leftJoinSub($sub_table, $table_name, $closure_func);

        $this->associatedTables[$table_name] = true;

        return $this;
    }

    public function addSubJoin($right_table, $closure_func, $join_table_alias = null): Filterable
    {
        $table_name = $right_table;

        if ($join_table_alias != null) {
            $table_name = $join_table_alias;
            $right_table .= " As " . $table_name;
        }

        if (array_key_exists($table_name, $this->associatedTables))
            return $this;

        $this->query_filter->join($right_table, $closure_func);

        $this->associatedTables[$table_name] = true;

        return $this;
    }

    public function addJoin($right_table, $left_col, $condition, $right_col, $join_table_alias = null): Filterable
    {
        $table_name = $right_table;

        if ($join_table_alias != null) {
            $table_name = $join_table_alias;
            $right_table .= " As " . $table_name;
        }

        if (array_key_exists($table_name, $this->associatedTables))
            return $this;

        $this->query_filter->join($right_table, $left_col, $condition, $right_col);

        $this->associatedTables[$table_name] = true;

        return $this;
    }

    /**
     * @param $key
     * @param $value
     */
    private function execFilter($key, $value)
    {
        $methodName = Str::camel('filterBy' . ucfirst($key));
        //        Log::info($methodName);
        //        Log::info($value);

        if (!method_exists($this, $methodName)) {
            return;
        }

        $reflectionMethod = new ReflectionMethod($this, $methodName);
        $parameters = $reflectionMethod->getParameters();

        if (count($parameters) === 0) {
            $this->{$methodName}();
            return;
        }

        $parameter = $parameters[0];
        if (is_null($value) || (empty($value) && $value !== 0)) {
            if ($parameter->isDefaultValueAvailable()) {
                $this->{$methodName}();
            }
        } else {
            $this->{$methodName}($value);
        }

        return;
    }

    public function filterByOrderByRandom()
    {
        $this->query_filter->inRandomOrder();
    }
}
