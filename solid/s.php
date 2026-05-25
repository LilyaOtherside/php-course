<?php

//class Employee
//{
//    public function __construct(
//        protected string $name,
//    )
//    {
//    }
//
//    public function getName(): string
//    {
//        return $this->name;
//    }
//
//    public function printTimeSheetReport(): string
//    {
//        $result = '';
//        $workDays = [
//            'monday' => '9:00 AM',
//            'tuesday' => '9:00 AM',
//            'wednesday' => '10:00 AM',
//            'thursday' => '10:00 AM',
//            'friday' => 'day off',
//            'saturday' => 'day off',
//            'sunday' => 'day off',
//        ];
//
//        $result .= 'Employee: ' . $this->getName() . '<br>';
//        $result .= 'Work Days: <br>';
//
//        foreach ($workDays as $day => $status) {
//            $result .= $day . ' : ' . $status . '<br>';
//        }
//
//        return $result;
//    }
//}
//
//$employee = new Employee('Denys');
//echo $employee->printTimeSheetReport();
class Employee
{
    public function __construct(
        protected string $name,
    )
    {
    }

    public function getName(): string
    {
        return $this->name;
    }
}

class TimeSheetReport
{
    public function __construct(protected Employee $employee)
    {
    }

    public function print(): string
    {
        $result = '';
        $workDays = [
            'monday' => '9:00 AM',
            'tuesday' => '9:00 AM',
            'wednesday' => '10:00 AM',
            'thursday' => '10:00 AM',
            'friday' => 'day off',
            'saturday' => 'day off',
            'sunday' => 'day off',
        ];

        $result .= 'Employee: ' . $this->employee->getName() . '<br>';
        $result .= 'Work Days: <br>';

        foreach ($workDays as $day => $status) {
            $result .= $day . ' : ' . $status . '<br>';
        }

        return $result;
    }
}

$employee = new Employee('Denys');
$timeSheetReport = new TimeSheetReport($employee);
echo $timeSheetReport->print();
