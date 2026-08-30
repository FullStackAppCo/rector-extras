<?php

namespace App\Tests\Rector\Fixtures;

function stringFunctions(string $title, string $status)
{
    $slug = str_replace(' ', '-', strtolower($title));
    $shout = strtoupper($title);
    $isDraft = str_starts_with($status, 'draft');
    $isFinal = str_ends_with($status, 'final');
    $hasTag = str_contains($title, '#');
    $first = ucfirst($title);
    $lower = lcfirst($title);
    $words = ucwords($title, '-');
    $length = strlen($title);
    $short = substr($title, 0, 10);
    $clean = trim(ltrim(rtrim($title, '/'), '/'));
    $wrapped = wordwrap($title, 20, "\n", true);
    $reversed = strrev($title);
    $dashes = str_repeat('-', 10);
    $count = substr_count($title, 'a');
    $offset = strpos($title, 'a');
    $replaced = substr_replace($title, 'x', 0, 1);
    $wordCount = str_word_count($title);
    $mbLength = mb_strlen($title, 'UTF-8');
    $mbLower = mb_strtolower($title);
    $mbUpper = mb_strtoupper($title);
    $mbShort = mb_substr($title, 0, 10, 'UTF-8');
    $mbOffset = mb_strpos($title, 'a', 0, 'UTF-8');
}

?>
-----
<?php

namespace App\Tests\Rector\Fixtures;

function stringFunctions(string $title, string $status)
{
    $slug = \Illuminate\Support\Str::replace(' ', '-', \Illuminate\Support\Str::lower($title));
    $shout = \Illuminate\Support\Str::upper($title);
    $isDraft = \Illuminate\Support\Str::startsWith($status, 'draft');
    $isFinal = \Illuminate\Support\Str::endsWith($status, 'final');
    $hasTag = \Illuminate\Support\Str::contains($title, '#');
    $first = \Illuminate\Support\Str::ucfirst($title);
    $lower = \Illuminate\Support\Str::lcfirst($title);
    $words = \Illuminate\Support\Str::ucwords($title, '-');
    $length = \Illuminate\Support\Str::length($title);
    $short = \Illuminate\Support\Str::substr($title, 0, 10);
    $clean = \Illuminate\Support\Str::trim(\Illuminate\Support\Str::ltrim(\Illuminate\Support\Str::rtrim($title, '/'), '/'));
    $wrapped = \Illuminate\Support\Str::wordWrap($title, 20, "\n", true);
    $reversed = \Illuminate\Support\Str::reverse($title);
    $dashes = \Illuminate\Support\Str::repeat('-', 10);
    $count = \Illuminate\Support\Str::substrCount($title, 'a');
    $offset = \Illuminate\Support\Str::position($title, 'a');
    $replaced = \Illuminate\Support\Str::substrReplace($title, 'x', 0, 1);
    $wordCount = \Illuminate\Support\Str::wordCount($title);
    $mbLength = \Illuminate\Support\Str::length($title, 'UTF-8');
    $mbLower = \Illuminate\Support\Str::lower($title);
    $mbUpper = \Illuminate\Support\Str::upper($title);
    $mbShort = \Illuminate\Support\Str::substr($title, 0, 10, 'UTF-8');
    $mbOffset = \Illuminate\Support\Str::position($title, 'a', 0, 'UTF-8');
}

?>
