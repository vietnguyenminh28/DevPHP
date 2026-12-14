<?php

declare(strict_types=1);

class Person
{
    public function __construct(
        public readonly string $ten,
        public readonly int $tuoi,
    ) {
        if ($tuoi < 0 || $tuoi > 120) {
            throw new InvalidArgumentException("Tuổi phải từ 0 đến 120, nhận được {$tuoi}.");
        }
    }

    public function introduce(): string
    {
        return "Xin chào, tôi là {$this->ten}, {$this->tuoi} tuổi.";
    }
}

class Student extends Person
{
    public function __construct(
        string $ten,
        int $tuoi,
        public readonly float $gpa,
    ) {
        parent::__construct($ten, $tuoi);
        if ($gpa < 0 || $gpa > 4) {
            throw new InvalidArgumentException("GPA phải từ 0 đến 4, nhận được {$gpa}.");
        }
    }

    public function hocLuc(): string
    {
        return match (true) {
            $this->gpa >= 3.6 => 'Xuất sắc',
            $this->gpa >= 3.2 => 'Giỏi',
            $this->gpa >= 2.5 => 'Khá',
            default => 'Trung bình',
        };
    }

    public function introduce(): string
    {
        $gpaText = number_format($this->gpa, 1, ',', '.');
        return parent::introduce() . " Tôi là sinh viên, GPA {$gpaText} ({$this->hocLuc()}).";
    }
}

class Teacher extends Person
{
    public function __construct(
        string $ten,
        int $tuoi,
        public readonly string $monDay,
    ) {
        parent::__construct($ten, $tuoi);
    }

    public function introduce(): string
    {
        return parent::introduce() . " Tôi là giảng viên môn {$this->monDay}.";
    }
}

$nguoi = new Person('Nguyễn Văn Minh', 28);
$sinhVien = new Student('Trần Thị Lan', 20, 3.4);
$giangVien = new Teacher('Lê Minh Quân', 40, 'PHP và OOP');

assert($sinhVien->hocLuc() === 'Giỏi', 'Student GPA 3,4 phải xếp loại Giỏi.');

/** @var list<Person> $danhSach */
$danhSach = [$nguoi, $sinhVien, $giangVien];

foreach ($danhSach as $doiTuong) {
    echo $doiTuong->introduce(), "\n";
}

// Kiểm tra validation
try {
    new Person('Lỗi tuổi', 150);
    assert(false, 'Tuổi > 120 phải ném InvalidArgumentException.');
} catch (InvalidArgumentException $e) {
    echo 'Kiểm tra tuổi hợp lệ: ', $e->getMessage(), "\n";
}

try {
    new Student('Lỗi GPA', 20, 4.5);
    assert(false, 'GPA > 4 phải ném InvalidArgumentException.');
} catch (InvalidArgumentException $e) {
    echo 'Kiểm tra GPA hợp lệ: ', $e->getMessage(), "\n";
}
