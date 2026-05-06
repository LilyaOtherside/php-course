<?php
//
//$variable = function ($match) {
//    return strtoupper($match[1]);
//};

echo preg_replace_callback('~-([a-z])~', function (string $match): string {
    return strtoupper($match[1]);
}, 'hello-world');

echo preg_replace_callback(
    '~-([a-z])~',
    fn(string $match): string => strtoupper($match[1]),
    'hello-world'
);

