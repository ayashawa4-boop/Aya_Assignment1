<?php
// الجزء الأول: مصفوفة الطلاب والدالة
$students = [
    ["name" => "أحمد علي", "grade" => 95, "age" => 20],
    ["name" => "سارة حسن", "grade" => 85, "age" => 21],
    ["name" => "محمد محمود", "grade" => 75, "age" => 22],
    ["name" => "ليان خالد", "grade" => 65, "age" => 20],
    ["name" => "خالد وليد", "grade" => 55, "age" => 23],
];

function calculateStatus($grade) {
    if ($grade >= 90) return "ممتاز";
    if ($grade >= 80) return "جيد جداً";
    if ($grade >= 70) return "جيد";
    if ($grade >= 60) return "مقبول";
    return "راسب";

}

$grades = array_column($students, 'grade');
$maxGrade = max($grades);
$minGrade = min($grades);
$avgGrade = array_sum($grades) / count($grades);
$passedCount = 0;
foreach ($grades as $g) { if ($g >= 60) $passedCount++; }
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تكليف البرمجة - الطلاب</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f9f9f9; }
        table { width: 60%; border-collapse: 

collapse; margin: 20px auto; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #007bff; color: white; }
        .stats { width: 60%; margin: 20px auto; background: #d4edda; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>

    <h2>جدول بيانات الطلاب</h2>
    
    <table>
        <tr>
            <th>اسم الطالب</th>
            <th>الدرجة</th>

            <th>العمر</th>
            <th>الحالة</th>
        </tr>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['grade']; ?></td>
            <td><?php echo $student['age']; ?></td>
            <td><?php echo calculateStatus($student['grade']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="stats">
        <h3>إحصائيات الفصل:</h3>
        <p>أعلى درجة في الكلاس: <b><?php echo 

$maxGrade; ?></b></p>
        <p>أقل درجة في الكلاس: <b><?php echo $minGrade; ?></b></p>
        <p>متوسط درجات الطلاب: <b><?php echo $avgGrade; ?></b></p>
        <p>عدد الطلاب الناجحين: <b><?php echo $passedCount; ?></b></p>
    </div>

</body>
</html>
