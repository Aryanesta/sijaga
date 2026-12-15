<?php

namespace App\Support\Hospital;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class PatientListPagination
{
    public static function perPage(): int
    {
        return max(1, (int) config('hospital.active_patient_list_per_page', 8));
    }

    /**
     * @param  Builder<Model>  $query
     */
    public static function paginate(Builder $query, int $page, ?string $search = null): LengthAwarePaginator
    {
        $term = trim($search ?? '');

        if ($term !== '') {
            $like = '%'.$term.'%';
            $query->where(function (Builder $inner) use ($like): void {
                $inner->where('name', 'like', $like)
                    ->orWhere('medical_record_no', 'like', $like)
                    ->orWhere('room_bed', 'like', $like)
                    ->orWhere('diagnosis', 'like', $like)
                    ->orWhere('procedure_type', 'like', $like);
            });
        }

        return $query->paginate(self::perPage(), ['*'], 'page', max(1, $page));
    }

    /**
     * @return array{current_page: int, last_page: int, per_page: int, total: int}
     */
    public static function meta(LengthAwarePaginator $paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $data
     * @return array{data: list<array<string, mixed>>, meta: array{current_page: int, last_page: int, per_page: int, total: int}}
     */
    public static function envelope(array $data, LengthAwarePaginator $paginator): array
    {
        return [
            'data' => $data,
            'meta' => self::meta($paginator),
        ];
    }
}
