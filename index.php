<?php

/*
 * asfknaskjfbaskjfb askfnasflaksjfasf kj
 * asfhkjsafhkjsafhsa
 * ashfkjhasfkjhsaf
 *
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    var_dump($_SERVER); // asfsaf asf as fas f
    # asfasf 124124 asf 124
}


/**
 * @param string|null $name
 * @return string
 */
function helloWorld(?string $name): string
{
    return "Hello " . $name ?? 'Test';
}

echo helloWorld('123');
