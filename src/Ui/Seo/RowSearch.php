<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Listing\ListState;

/** Search and sort over loaded rows, for the lists of the area «SEO» (their rows come from files). */
final class RowSearch
{
    private function __construct() {}

    /** `$text` holds the typed `$part`, upper and lower case alike; nothing typed = true. */
    public static function has(string $text, mixed $part): bool
    {
        $part = is_string($part) ? trim($part) : '';

        return $part === '' || str_contains(mb_strtolower($text), mb_strtolower($part));
    }

    /**
     * @template T
     * @param array<T>             $rows
     * @param callable(T): string  $value what the state's column sorts by
     * @param callable(T): string  $tie   unique per row, always ascending
     * @return list<T>
     */
    public static function sort(array $rows, ListState $state, callable $value, callable $tie): array
    {
        $down = $state->sortDirection($state->sort) === 'desc' ? -1 : 1;
        usort($rows, static fn($a, $b): int => $down * strcmp($value($a), $value($b)) ?: strcmp($tie($a), $tie($b)));

        return $rows;
    }
}
