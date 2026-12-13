<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FilterPaginationService
{
    public function paginate(
        Builder $query,
        Request $request,
        array $filters
    ): array {
        foreach ($filters as $field => $type) {
            $value = $request->query($field);

            if ($value === null || $value === '') {
                continue;
            }

            if (!is_scalar($value)) {
                throw ValidationException::withMessages([
                    $field => 'Invalid filter value',
                ]);
            }

            if ($type === 'integer') {
                if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                    throw ValidationException::withMessages([
                        $field => 'Must be an integer',
                    ]);
                }
            }

            if ($type === 'decimal' && !is_numeric($value)) {
                throw ValidationException::withMessages([
                    $field => 'Must be a number',
                ]);
            }

            if ($type === 'string') {
                $query->where($field, 'LIKE', '%' . $value . '%');

            } elseif ($type === 'date') {
                $normalized = str_replace('T', ' ', $value);

                $date = \DateTimeImmutable::createFromFormat(
                    '!Y-m-d H:i:s',
                    $normalized
                );

                if (!$date || $date->format('Y-m-d H:i:s') !== $normalized) {
                    throw ValidationException::withMessages([
                        $field => 'Must have format YYYY-MM-DD HH:MM:SS',
                    ]);
                }

                $query->where(
                    $field,
                    $date->format('Y-m-d H:i:s')
                );

            } else {
                $query->where($field, $value);
            }
        }

        $request->validate([
            'page' => 'sometimes|required|integer',
            'itemsPerPage' => 'sometimes|required|integer',
        ]);

        $page = max(1, (int) $request->query('page', 1));

        $itemsPerPage = max(
            1,
            min(100, (int) $request->query('itemsPerPage', 10))
        );

        if ($page > intdiv(PHP_INT_MAX, $itemsPerPage)) {
            throw ValidationException::withMessages([
                'page' => 'Page is too large',
            ]);
        }

        $paginator = $query->orderBy('id', 'ASC')
            ->paginate($itemsPerPage, ['*'], 'page', $page);

        return [
            'data' => $paginator->items(),
            'pagination' => [
                'page' => $paginator->currentPage(),
                'itemsPerPage' => $paginator->perPage(),
                'totalItems' => $paginator->total(),
                'totalPages' => (int) ceil(
                    $paginator->total() / $itemsPerPage
                ),
            ],
        ];
    }
}