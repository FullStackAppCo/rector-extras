<?php

namespace App\Tests\Rector\Fixtures;

function skippedStringFunctions(string $title, array $parts)
{
    // Arguments beyond what Str accepts (e.g. by-reference $count) are left alone.
    $replaced = str_replace('a', 'b', $title, $count);
    $words = str_word_count($title, 1);

    // Named and unpacked arguments are left alone.
    $lower = strtolower(string: $title);
    $short = substr(...$parts);

    // First-class callables are left alone.
    $callable = strtoupper(...);

    // Functions without a matching Str signature are left alone.
    $padded = str_pad($title, 10);
    $pieces = explode(' ', $title);
}
