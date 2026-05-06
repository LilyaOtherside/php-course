<?php

//$userData = [
//    'name' => 'Denys',
//    'age' => 32,
//    'is_student' => false
//];

//if ($userData['age'] < 25 && $userData['is_student']) {
//    echo 'Young student';
//} elseif ($userData['age'] > 25 && $userData['is_student']) {
//    echo 'Old student';
//} elseif (!$userData['is_student'] && $userData['age'] < 25) {
//    echo 'Not student';
//} else {
//    echo 'Who are you?';
//}
//echo $userData['is_student'] && $userData['age'] < 25
//    ? 'It\'s your first university'
//    : 'It\'s your second university';
//if ($userData['name'] == 'John') {
//    echo 'Hello, John!';
//} elseif ($userData['name'] == 'Jane') {
//    echo 'Hello, Jane!';
//} else {
//    echo 'Hello, user!';
//}
//switch ($userData['name']) {
//    case 'John':
//    case 'Denys': {
//        echo 'Hello, John or Denys!';
//        echo '<br> Nice to see you here.';
//    } break;
//    case 'Jane':
//        echo 'Hello, Jane!';
//        break;
//    default:
//        echo 'Hello, user!';
//}
//
//switch (true) {
//    case $userData['name'] == 'Denys' && $userData['is_student']: {
//        echo 'Hello, John or Denys!';
//        echo '<br> Nice to see you here.';
//    } break;
//    case 'Jane':
//        echo 'Hello, Jane!';
//        break;
//    default:
//        echo 'Hello, user!';
//}
//
//$type = match ($_GET['type']) {
//    'admin' => 'ADMIN',
//    'student' => 'STUDENT',
//    default => 'VISITOR'
//};
//
//var_dump($type);

$students = [
    [
        'name' => 'John Doe',
        'score' => 5,
    ],
    [
        'name' => 'Jane Doe',
        'score' => 3,
    ],
    [
        'name' => 'Anna Doe',
        'score' => 2,
    ]
];
//$teacher = [
//    [
//        'name' => 'Teacher John',
//    ],
//    [
//        'name' => 'Teacher Jane',
//    ],
//    [
//        'name' => 'Teacher Anna',
//    ]
//];

//$students = [];

$count = count($students); // 3 // 0
$i = 0;

//while ($i < $count)
//{
//    echo '<h5>' . $students[$i]['name'] . '</h5>' . '<p>Mark is: '. $students[$i]['score'] .'</p>';
//    $i++;
//}

//do {
//    echo '<h5>' . $students[$i]['name'] . '</h5>' . '<p>Mark is: '. $students[$i]['score'] .'</p>';
//    $i++;
//} while ($i < $count);

//for (; $i < $count; $i++) {
//    echo '<h5>' . $students[$i]['name'] . '</h5>' . '<p>Mark is: '. $students[$i]['score'] .'</p>';
//}
//
//for (; $i < $count;) {
//    echo '<h5>' . $students[$i]['name'] . '</h5>' . '<p>Mark is: '. $students[$i]['score'] .'</p>';
//    $i++;
//}
//
//for ($i = 0; $i < $count; $i++) {
//    echo '<h5>' . $students[$i]['name'] . '</h5>' . '<p>Mark is: '. $students[$i]['score'] .'</p>';
//}
//for ($i = 0, $y = 0; $i < $count; $i++, $y++) {
//    echo '<h5>' . $students[$i]['name'] . '</h5>' . '<p>Mark is: '. $students[$i]['score'] .' <strong>'. $teacher[$y]['name'] .'</strong></p>';
//}
//foreach ($students as $key => $student) {
//    echo '<h5>' . $key . ' ' . $student['name'] . '</h5>' . '<p>Mark is: '. $student['score'] .'</p>';
//}
//foreach ($students as $studentData) {
//    foreach ($studentData as $key => $value) {
//        echo $key . ' => ' . $value . "<br>";
//    }
//}
