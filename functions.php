<?php

$students = [
    [
        'name' => 'Student 1',
        'marks' => [
            4, 1, 2, 5, 4, 3, 5
        ]
    ],
    [
        'name' => 'Student 2',
        'marks' => [
            4, 1, 2, 2, 4, 3, 5
        ]
    ],
    [
        'name' => 'Student 3',
        'marks' => [
            4, 1, 2, 5
        ]
    ],
    [
        'name' => 'Student 4',
        'marks' => [
            4, 1, 2, 5, 5, 5, 5
        ]
    ],
    [
        'name' => 'Student 5',
        'marks' => [
            4, 1, 2, 1, 1, 2, 3
        ]
    ]
];
function getAverageStudentsScore(array $data): array
{
    $result = [
        'students' => [],
        'avg' => 0
    ];

    foreach ($data as $student) {
        $summ = array_sum($student['marks']); // marks summ
        $avg = round($summ / count($student['marks']), 2);
        $result['students'][] = [
            'name' => $student['name'],
            'avg' => $avg
        ];
        $result['avg'] += $avg;
    }

    $result['avg'] = round($result['avg'] / count($data), 2);
    return $result;
}
$students = getAverageStudentsScore($students);

var_dump($students);

function test(array $test, int $a = 0) {}
function test2(array $test, int $a = 0, string ...$b) {}

function manyArgs(int $a = 0, ?int $b = null, int $c = 0) {}

function sumNumber(int ...$numbers): void
{
    var_dump(array_sum($numbers));
    var_dump($numbers);
}

//manyArgs(5, null, 10);
//manyArgs(a: 5, c: 10);
//sumNumber(2, 5, 1, 10, 10, 15, 25);
