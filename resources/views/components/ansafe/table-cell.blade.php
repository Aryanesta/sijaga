@props([
    'value' => '',
    'truncate' => true,
])

<td
    {{ $attributes->class([
        'ansafe-table-td',
        'truncate max-w-0' => $truncate,
    ]) }}
    @if ($truncate && $value !== '')
        title="{{ $value }}"
    @endif
>{{ $value }}</td>
