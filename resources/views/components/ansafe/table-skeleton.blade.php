@props([
    'columns' => [],
    'rows' => 5,
])

<tbody {{ $attributes }}>
    @for ($r = 0; $r < $rows; $r++)
        <tr class="ansafe-table-skeleton-row">
            @foreach ($columns as $column)
                <td class="ansafe-table-td {{ $column['cellClass'] ?? $column['headerClass'] ?? '' }}">
                    <div class="ansafe-skeleton-block" aria-hidden="true"></div>
                </td>
            @endforeach
        </tr>
    @endfor
</tbody>
