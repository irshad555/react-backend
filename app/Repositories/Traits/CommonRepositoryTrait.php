<?php

namespace App\Repositories\Traits;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * Common helpers for repository classes that use the DB query builder.
 *
 * This trait is intended for use with \Illuminate\Database\Query\Builder (DB::table(...)).
 */
trait CommonRepositoryTrait
{
    /**
     * Apply status filter to query.
     *
     * @param QueryBuilder $query
     * @param string $table Table alias or name (e.g. 'blogs')
     * @param string|null $status 'active'|'inactive'|null
     * @return void
     */
    protected function applyStatusFilter($query, string $table, ?string $status): void
    {
        if (empty($status)) {
            return;
        }

        if ($status === 'active' || $status === 'inactive') {
            // Use whereIn with a subquery selecting matching status ids
            $query->whereIn("{$table}.status_id", function ($q) use ($status) {
                $q->select('id')
                  ->from('statuses')
                  ->where('type', $status);
            });
        }
    }

    /**
     * Apply search filter to query (DB query builder).
     *
     * @param QueryBuilder $query
     * @param array $searchFields Fully-qualified column names (e.g. ['blogs.title', 'blogs.short_description'])
     * @param string|null $searchTerm
     * @return void
     */
    protected function applySearchFilter($query, array $searchFields, ?string $searchTerm): void
    {
        if (empty($searchTerm) || empty($searchFields)) {
            return;
        }

        $query->where(function ($q) use ($searchFields, $searchTerm) {
            foreach ($searchFields as $index => $field) {
                // first condition should be where, subsequent ones orWhere
                if ($index === 0) {
                    $q->where($field, 'like', '%' . $searchTerm . '%');
                } else {
                    $q->orWhere($field, 'like', '%' . $searchTerm . '%');
                }
            }
        });
    }

    /**
     * Apply date range filter to query.
     *
     * @param QueryBuilder $query
     * @param string $dateField Fully-qualified date column (e.g. 'blogs.publish_date')
     * @param string|null $startDate Format accepted by DB (Y-m-d or full datetime)
     * @param string|null $endDate
     * @return void
     */
    protected function applyDateRangeFilter($query, string $dateField, ?string $startDate = null, ?string $endDate = null): void
    {
        if (!empty($startDate)) {
            $query->where($dateField, '>=', $startDate);
        }

        if (!empty($endDate)) {
            $query->where($dateField, '<=', $endDate);
        }
    }

    /**
     * Apply ordering to query.
     *
     * @param QueryBuilder $query
     * @param string $orderBy Fully-qualified column name
     * @param string $orderDirection 'asc'|'desc'
     * @return QueryBuilder
     */
    protected function applyOrdering($query, string $orderBy = 'created_at', string $orderDirection = 'desc')
    {
        return $query->orderBy($orderBy, $orderDirection);
    }

   /**
 * Return all results or paginated results for DB query builder.
 *
 * - When $all is true: returns a Collection of stdClass objects (default) or arrays if $asObject = false
 * - When $all is false: returns LengthAwarePaginator where each item is stdClass objects (default) or arrays
 *
 * @param \Illuminate\Database\Query\Builder $query
 * @param int $limit
 * @param bool $all
 * @param bool $asObject If true (default), items are stdClass objects; if false, items are arrays
 * @return \Illuminate\Support\Collection|\Illuminate\Pagination\LengthAwarePaginator
 */
protected function allOrPaginate($query, $limit = 10, $all = false, $asObject = true)
{
    // normalize parameters
    $limit = max(1, (int) $limit);
    $all = $this->normalizeBool($all);
    $asObject = $this->normalizeBool($asObject);

    if ($all) {
        $items = $query->get(); // collection of stdClass already

        if ($asObject) {
            // return as-is (stdClass items)
            return $items;
        }

        // map to arrays
        return $items->map(fn($row) => (array) $row);
    }

    /** @var \Illuminate\Pagination\LengthAwarePaginator $paginator */
    $paginator = $query->paginate($limit);

    // Convert paginator's collection items to arrays or keep as objects
    $collection = $paginator->getCollection()->map(function ($row) use ($asObject) {
        return $asObject ? $row : (array) $row;
    });

    $paginator->setCollection($collection);

    return $paginator;
}

    /**
     * Helper to normalize boolean-ish values.
     *
     * @param mixed $value
     * @return bool
     */
    protected function normalizeBool($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (bool) $value;
        }

        if (is_string($value)) {
            $v = strtolower(trim($value));
            return in_array($v, ['1', 'true', 'yes', 'on'], true);
        }

        return false;
    }
}
