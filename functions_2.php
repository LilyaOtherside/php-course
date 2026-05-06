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
function getAverageStudentsScore(array &$data): void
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
    $data = $result;
}
getAverageStudentsScore($students);

var_dump($students);
