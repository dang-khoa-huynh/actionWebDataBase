<?php
include("database.php");

// Danh sách bảng theo môn
$tables = [
    'math'      => 'question_math',
    'physics'   => 'question_physics',
    'chemistry' => 'question_chemistry',
    'english'   => 'question_english'
];

$subject = $_GET['subject'] ?? ''; // Lấy môn học từ URL (GET parameter), nếu không có thì để rỗng
if (!isset($tables[$subject])) { // Kiểm tra môn có tồn tại trong $tables không, nếu không thì dừng chương trình
    die("Môn không hợp lệ");
}

$table    = $tables[$subject]; // Lấy tên bảng tương ứng với môn đã chọn
$answers  = $_POST['answer']  ?? []; // đáp án người làm
$corrects = $_POST['correct'] ?? []; // đáp án đúng từ hidden input

$sql    = "SELECT * FROM `$table`"; // Truy vấn toàn bộ câu hỏi trong bảng của môn
$result = $conn->query($sql); // Thực thi câu SQL

$score = 0;
$stt   = 1;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả bài làm</title>
    <style>
       body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
    margin: 0;
    padding: 0;
}

    .container {
    max-width: 850px;
    margin: 30px auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    animation: fadeIn 0.5s ease-in-out;
}

    h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
    font-size: 28px;
    letter-spacing: 1px;
}

    .question {
    margin-bottom: 20px;
    padding: 15px;
    border-radius: 10px;
    background: #f9f9f9;
    border-left: 6px solid #007bff;
    transition: all 0.3s ease;
}
    .question:hover {
    background: #f1f5ff;
}

    .correct {
    display: inline-block;
    margin-top: 8px;
    color: #28a745;
    font-weight: bold;
    background: #e6f9ec;
    padding: 6px 10px;
    border-radius: 6px;
}

    .wrong {
    display: inline-block;
    margin-top: 8px;
    color: #dc3545;
    font-weight: bold;
    background: #fdeaea;
    padding: 6px 10px;
    border-radius: 6px;
}

    .right-answer {
    display: block;
    margin-top: 6px;
    color: #0056b3;
    font-weight: bold;
}

    .score {
    text-align: center;
    font-size: 22px;
    margin-top: 25px;
    font-weight: bold;
    color: #444;
    padding: 15px;
    background: #f1f1f1;
    border-radius: 10px;
}

    .back-link {
    text-align: center;
    margin-top: 20px;
}
    .back-link a {
    display: inline-block;
    padding: 10px 20px;
    text-decoration: none;
    background: #007bff;
    color: #fff;
    border-radius: 8px;
    font-weight: 500;
    transition: 0.3s;
}
    .back-link a:hover {
    background: #0056b3;
    transform: scale(1.05);
}

    @keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
    </style>
</head>
<body>
    <div class="container">
        <h2>Kết quả bài làm - <?php echo ucfirst($subject); ?></h2>

        <?php
        if ($result && $result->num_rows > 0) { // Kiểm tra có dữ liệu câu hỏi trong bảng không
            while ($row = $result->fetch_assoc()) { // Lặp qua từng câu hỏi
                $id       = $stt; // vì form dùng answer[1], answer[2]...
                $question = $row['QUESTION']; // Nội dung câu hỏi
                $correct  = $row['CORRECT_OPTION']; // Đáp án đúng trong DB
                $your     = $answers[$id] ?? null;  // Đáp án người dùng chọn (nếu có)

                echo "<div class='question'>";
                echo "<b>Câu $stt: " . htmlspecialchars($question) . "</b><br>";
                  // Nếu người dùng đã chọn đáp án
                if ($your) {
                    if ($your == $correct) {
                        echo "<span class='correct'>Bạn chọn: $your (ĐÚNG)</span>";
                        $score++; //tăng điểm
                    } else {
                        echo "<span class='wrong'>Bạn chọn: $your (SAI)</span><br>";
                        echo "<span class='right-answer'>Đáp án đúng: $correct</span>";
                    }
                } else {
                    echo "<span class='wrong'>Bạn chưa chọn</span><br>";
                    echo "<span class='right-answer'>Đáp án đúng: $correct</span>";
                }

                echo "</div>";
                $stt++;
            }
        }
        // Tính tổng số câu hỏi
        $total   = $result->num_rows;
        $percent = round(($score / $total) * 100); // Tính phần trăm đúng

        echo "<div class='score'>Bạn đúng $score / $total câu ($percent%)</div>";
        echo "<div class='back-link'><a href='index1.php'>Quay lại chọn môn</a></div>";

        $conn->close();
        ?>
    </div>
</body>
</html>
