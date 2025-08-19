<?php
include("database.php");

// Danh sách bảng theo môn
$tables = [
    'math' => 'question_math',
    'physics' => 'question_physics',
    'chemistry' => 'question_chemistry',
    'english' => 'question_english'
];

// Nếu chưa chọn môn → hiển thị giao diện chọn môn
if (!isset($_GET['subject'])) {
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách đề thi</title>
<style>
/* CSS giao diện danh sách đề thi */
body {
    font-family: Arial, sans-serif;
    background: #f5f7ff;
    margin: 0;
    padding: 0;
}
.exams-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 2rem auto 1.5rem;
    max-width: 1200px;
    padding: 0 1rem;
}
.exams-header h2 { margin: 0; }
.exams-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}
.exam-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
}
.exam-card:hover { transform: translateY(-5px); }
.exam-header {
    background-color: #4a6baf;
    color: #fff;
    padding: 1rem;
}
.exam-body { padding: 1.5rem; }
.exam-info {
    display: flex;
    justify-content: space-between;
    margin: 0.5rem 0;
}
.exam-footer {
    padding: 1rem;
    background-color: #f9f9f9;
    text-align: right;
}
.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s;
}
.btn-primary { background-color: #ff6b6b; color: #fff; }
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
</style>
</head>
<body>

<div class="exams-header">
    <h2>Danh sách đề thi</h2>
    <select id="subject-filter" onchange="filterExams()">
        <option value="all">Tất cả môn</option>
        <option value="math">Toán học</option>
        <option value="physics">Vật lý</option>
        <option value="chemistry">Hóa học</option>
        <option value="english">Tiếng Anh</option>
    </select>
</div>

<div class="exams-grid" id="exam-list">
    <div class="exam-card" data-subject="math">
        <div class="exam-header"><h3>Toán học - Giữa kỳ 1</h3></div>
        <div class="exam-body">
            <div class="exam-info"><span>Số câu:</span><span>40 câu</span></div>
            <div class="exam-info"><span>Thời gian:</span><span>60 phút</span></div>
            <div class="exam-info"><span>Độ khó:</span><span>Trung bình</span></div>
        </div>
        <div class="exam-footer"><button class="btn btn-primary" onclick="startExam('math')">Bắt đầu thi</button></div>
    </div>

    <div class="exam-card" data-subject="chemistry">
        <div class="exam-header"><h3>Hóa Học - Kiểm Tra</h3></div>
        <div class="exam-body">
            <div class="exam-info"><span>Số câu:</span><span>40 câu</span></div>
            <div class="exam-info"><span>Thời gian:</span><span>60 phút</span></div>
            <div class="exam-info"><span>Độ khó:</span><span>Trung bình</span></div>
        </div>
        <div class="exam-footer"><button class="btn btn-primary" onclick="startExam('chemistry')">Bắt đầu thi</button></div>
    </div>

    <div class="exam-card" data-subject="physics">
        <div class="exam-header"><h3>Vật lý - Chương 1</h3></div>
        <div class="exam-body">
            <div class="exam-info"><span>Số câu:</span><span>30 câu</span></div>
            <div class="exam-info"><span>Thời gian:</span><span>45 phút</span></div>
            <div class="exam-info"><span>Độ khó:</span><span>Khó</span></div>
        </div>
        <div class="exam-footer"><button class="btn btn-primary" onclick="startExam('physics')">Bắt đầu thi</button></div>
    </div>

    <div class="exam-card" data-subject="english">
        <div class="exam-header"><h3>Tiếng Anh - Bài kiểm tra 1</h3></div>
        <div class="exam-body">
            <div class="exam-info"><span>Số câu:</span><span>50 câu</span></div>
            <div class="exam-info"><span>Thời gian:</span><span>75 phút</span></div>
            <div class="exam-info"><span>Độ khó:</span><span>Dễ</span></div>
        </div>
        <div class="exam-footer"><button class="btn btn-primary" onclick="startExam('english')">Bắt đầu thi</button></div>
    </div>
</div>

<script>
function startExam(subject) {
    window.location.href = "?subject=" + subject;
}
function filterExams() {
    let filter = document.getElementById('subject-filter').value;
    document.querySelectorAll('.exam-card').forEach(exam => {
        exam.style.display = (filter === 'all' || exam.dataset.subject === filter) ? '' : 'none';
    });
}
</script>
</body>
</html>
<?php
exit;
}

// ==========================
// Nếu đã chọn môn → xử lý làm bài
// ==========================
$subject = $_GET['subject'];
if (!isset($tables[$subject])) {
    die("Môn không hợp lệ");
}

$table = $tables[$subject];
$sql = "SELECT * FROM `$table`";
$result = $conn->query($sql);
$stt = 1;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài kiểm tra trắc nghiệm</title>
    <style>
/* CSS giống code bạn đưa ở trên */
</style>
</head>
<body class="subject-<?php echo htmlspecialchars($subject); ?>">
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Bài kiểm tra trắc nghiệm</title>
<style>
body {
    font-family: Arial, sans-serif;
    line-height: 1.5;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 800px;
    margin: 30px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #333;
}

.question {
    margin-bottom: 20px;
    padding: 15px;
    background: #fefefe;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.question b {
    display: block;
    font-size: 16px;
    color: #0056b3;
    margin-bottom: 8px;
}

.option {
    display: block;
    margin: 5px 0;
    padding: 5px;
    cursor: pointer;
}

.option input[type="radio"] {
    margin-right: 8px;
    transform: scale(1.1);
}

button {
    display: block;
    margin: 20px auto;
    padding: 10px 20px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}
button:hover {
    background: #218838;
}
.result {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    color: #d9534f;
}
</style>
</head>
<body>

<div class="exam-container">
    <h2 class="exam-title">Bài kiểm tra trắc nghiệm</h2>
    <form method="post" action="result.php?subject=<?php echo $subject; ?>">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="question">';
                echo "<b>Câu {$stt}: " . htmlspecialchars($row['QUESTION']) . "</b>";
                echo '<div class="options">';
                echo '<div class="option"><span>A</span><input type="radio" name="answer['.$stt.']" value="A"> ' . htmlspecialchars($row['OPTION_A']) . '</div>';
                echo '<div class="option"><span>B</span><input type="radio" name="answer['.$stt.']" value="B"> ' . htmlspecialchars($row['OPTION_B']) . '</div>';
                echo '<div class="option"><span>C</span><input type="radio" name="answer['.$stt.']" value="C"> ' . htmlspecialchars($row['OPTION_C']) . '</div>';
                echo '<div class="option"><span>D</span><input type="radio" name="answer['.$stt.']" value="D"> ' . htmlspecialchars($row['OPTION_D']) . '</div>';
                echo '</div>';
                echo '<input type="hidden" name="correct['.$stt.']" value="'.$row['CORRECT_OPTION'].'">';
                echo '</div>';
                $stt++;
            }
            echo '<div class="submit-container"><button class="btn btn-primary" type="submit">Nộp bài</button></div>';
        } else {
            echo "Không có câu hỏi nào.";
        }
        ?>
    </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $answers = $_POST['answer'] ?? [];
    $corrects = $_POST['correct'] ?? [];
    $score = 0;
    $total = count($corrects);

    foreach ($corrects as $key => $correct) {
        if (isset($answers[$key]) && $answers[$key] === $correct) {
            $score++;
        }
    }

    echo '<div class="result-container">';
    echo '<h3>Kết quả</h3>';
    echo '<div class="result-score">'.$score.'/'.$total.'</div>';
    echo '<p>Bạn đã trả lời đúng '.round(($score/$total)*100).'%</p>';
    echo '<a href="?">Quay lại chọn môn</a>';
    echo '</div>';
}
$conn->close();
?>
</body>
</html>
