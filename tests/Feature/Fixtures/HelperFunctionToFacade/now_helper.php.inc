<?php

namespace App\Tests\Rector\Fixtures;

function nowHelper()
{
    $time = now();
    $local = now('Europe/London');
    $tomorrow = now()->addDay();
}

?>
-----
<?php

namespace App\Tests\Rector\Fixtures;

function nowHelper()
{
    $time = \Illuminate\Support\Carbon::now();
    $local = \Illuminate\Support\Carbon::now('Europe/London');
    $tomorrow = \Illuminate\Support\Carbon::now()->addDay();
}

?>
