<?php

require '/home/webpolka/weblegko-ui/weblegko-ui/vendor/autoload.php';
$cases = [
    ['w-full min-w-56 max-w-md rounded-lg border border-border bg-background p-2', 'max-w-[40rem]'],
    ['w-full min-w-56 max-w-md rounded-lg border border-border bg-background p-2', 'max-w-sm'],
    ['w-full min-w-56 max-w-md rounded-lg border border-border bg-background p-2', 'w-full'],
    ['w-full min-w-56 max-w-md rounded-lg border border-border bg-background p-2', 'min-w-0'],
];
foreach ($cases as $c) {
    echo \Weblegko\UI\Support\ClassNames::merge($c[0], $c[1]) . "\n";
}
