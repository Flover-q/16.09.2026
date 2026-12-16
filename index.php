<?php
declare(strict_types=1);

// Класс Студент
class Student
{
    private string $name;
    private string $group;

    public function __construct(string $name, string $group)
    {
        $this->name = $name;
        $this->group = $group;
    }

    public function getName(): string { return $this->name; }
    public function getGroup(): string { return $this->group; }

    public function getDisplayName(): string
    {
        return $this->name . ' (' . $this->group . ')';
    }
}

// Класс Дисциплина
class Subject
{
    private string $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    public function getTitle(): string { return $this->title; }
}

// Класс Оценка (с валидацией 2–5 и инкапсуляцией)
class Grade
{
    private Student $student;
    private Subject $subject;
    private int $value;

    public function __construct(Student $student, Subject $subject, int $value)
    {
        $this->student = $student;
        $this->subject = $subject;
        $this->setValue($value);
    }

    public function setValue(int $value): void
    {
        if ($value < 2 || $value > 5) {
            throw new InvalidArgumentException('Некорректная оценка: допустимо от 2 до 5');
        }
        $this->value = $value;
    }

    public function getValue(): int { return $this->value; }
    public function getStudent(): Student { return $this->student; }
    public function getSubject(): Subject { return $this->subject; }

    public function getDescription(): string
    {
        return $this->student->getDisplayName()
            . ' — ' . $this->subject->getTitle()
            . ': ' . $this->value;
    }
}

// Статический помощник для среднего балла (слайд 13)
class GradeHelper
{
    public static function average(array $grades): float
    {
        if (empty($grades)) return 0.0;
        $sum = 0;
        foreach ($grades as $g) {
            $sum += $g->getValue();
        }
        return round($sum / count($grades), 2);
    }
}

// Создаём объекты
$student1 = new Student('Иванов Иван', 'ИСП-25');
$student2 = new Student('Петрова Анна', 'ИСП-25');
$student3 = new Student('Сидоров Алексей', 'ИСП-24');

$math    = new Subject('Математика');
$php     = new Subject('PHP');
$db      = new Subject('Базы данных');

$grades = [];

try {
    $grades[] = new Grade($student1, $math, 5);
    $grades[] = new Grade($student1, $php, 4);
    $grades[] = new Grade($student2, $math, 5);
    $grades[] = new Grade($student2, $db, 3);
    $grades[] = new Grade($student3, $php, 4);
    $grades[] = new Grade($student3, $db, 2);
} catch (InvalidArgumentException $e) {
    $error = $e->getMessage();
}

$average = GradeHelper::average($grades);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>ООП в PHP — электронный журнал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Электронный журнал</h1>
        <p class="subtitle">Объектно-ориентированный подход в PHP</p>

        <?php if (!empty($error)): ?>
            <p class="msg error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <h2>
            Оценки студентов
            <span class="count"><?= count($grades) ?></span>
        </h2>

        <ol>
            <?php foreach ($grades as $grade): ?>
                <li>
                    <span class="text">
                        <?= htmlspecialchars($grade->getDescription(), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <span class="badge grade-<?= (int)$grade->getValue() ?>">
                        <?= (int)$grade->getValue() ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ol>

        <div class="summary">
            <span>Средний балл группы:</span>
            <strong><?= htmlspecialchars((string)$average, ENT_QUOTES, 'UTF-8') ?></strong>
        </div>

        <h2>Проверка валидации</h2>
        <p class="hint">
            Попытка создать оценку 6 приведёт к исключению:
            <code>InvalidArgumentException</code>
        </p>
    </div>
</body>
</html>