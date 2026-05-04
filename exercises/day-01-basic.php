<?php

declare(strict_types=1);

// Day 1 practice: variables, echo, arrays, loops.

$name = 'PHP Intern';
$skills = ['Linux', 'Git', 'PHP', 'MySQL'];

echo "Hello, {$name}!" . PHP_EOL;

foreach ($skills as $skill) {
    echo "- {$skill}" . PHP_EOL;
}
