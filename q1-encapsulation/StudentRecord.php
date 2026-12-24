<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 1: Encapsulation (Student Academic Record)
declare(strict_types=1);

class StudentRecord
{
    // Course code => score. Private, so scores can only be added with addScore()
    private array $scores = [];

    // The constructor creates and sets $studentId and $name (property promotion)
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        // Exactly 8 digits. The D means no line break is allowed at the end
        if (!preg_match('/^\d{8}$/D', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits');
        }
        $this->setName($name); // reuse the name check
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // 4 capital letters, a space and 3 digits, for example DCIT 201
        if (!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false; // already added
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    // Returns null if the course has not been added
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->getCourseCount() === 0) {
            return 0; // avoids dividing by zero
        }
        return round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        // match(true) returns the first line that is true, from top to bottom
        return match (true) {
            $score === null => 'N/A',
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
