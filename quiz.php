<?php
session_start();
require "database/db.php";


$result = $conn->query("SELECT * FROM quiz");
$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}
$total = count($questions);

function correct_number($row) {
    $c = trim($row['correct_option']);
    if ($c == '1' || $c == '2' || $c == '3') {
        return (int)$c;
    }
    for ($n = 1; $n <= 3; $n++) {
        if (strcasecmp($c, trim($row['option' . $n])) == 0 || strcasecmp($c, 'option' . $n) == 0) {
            return $n;
        }
    }
    return 0;
}


$q = isset($_GET['q']) ? (int)$_GET['q'] : 0;


if ($q == 0) {
    $_SESSION['score'] = 0;
}


if (isset($_POST['answer']) && isset($questions[$q])) {
    if ($_POST['answer'] == correct_number($questions[$q])) {
        $_SESSION['score'] = $_SESSION['score'] + 1;   
    }
    $q = $q + 1;  
}


if (!isset($_SESSION['score'])) {
    $_SESSION['score'] = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>

    <!-- Google Font: Orbitron -->
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assert/css/style.css?v=<?= filemtime('assert/css/style.css') ?>">
</head>
<body class="quiz-page bg-black text-light">
<div class="container py-5">
<div class="row justify-content-center">
<div class="col-lg-8">

<?php if ($total == 0) { ?>

    
    <h4 class="quiz-sub">No question in database </h4>

<?php } elseif (isset($questions[$q])) { ?>

    <!-- QUESTION -->
    <p class="quiz-count mb-2">Question <?php echo $q + 1; ?> / <?php echo $total; ?></p>

    <!-- progress bar -->
    <div class="progress mb-4">
        <div class="progress-bar" style="width: <?php echo ($q / $total) * 100; ?>%"></div>
    </div>

    <h3 class="quiz-question mb-4"><?php echo htmlspecialchars($questions[$q]['question']); ?></h3>

    <form method="post" action="quiz.php?q=<?php echo $q; ?>">
        <label class="quiz-option">
            <input type="radio" name="answer" value="1" required>
            <span><?php echo htmlspecialchars($questions[$q]['option1']); ?></span>
        </label>
        <label class="quiz-option">
            <input type="radio" name="answer" value="2" required>
            <span><?php echo htmlspecialchars($questions[$q]['option2']); ?></span>
        </label>
        <label class="quiz-option mb-4">
            <input type="radio" name="answer" value="3" required>
            <span><?php echo htmlspecialchars($questions[$q]['option3']); ?></span>
        </label>
        <button type="submit" class="btn btn-primary text-uppercase px-4">Next</button>
    </form>

<?php } else { ?>

   
    <h2 class="quiz-title">Result</h2>
    <h3 class="quiz-score">Score: <?php echo $_SESSION['score']; ?> / <?php echo $total; ?></h3>
    <hr>
    <h5 class="quiz-sub mb-3">Answer:</h5>

    <?php foreach ($questions as $i => $row) {
        $c = correct_number($row);
        if ($c > 0) {
            $correct_text = $row['option' . $c];
        } else {
            $correct_text = "(correct option is not save: " . $row['correct_option'] . ")";
        }
    ?>
        <p class="quiz-result-item">
            <?php echo $i + 1; ?>. <?php echo htmlspecialchars($row['question']); ?><br>
            <b class="quiz-correct"><?php echo htmlspecialchars($correct_text); ?></b>
        </p>
    <?php } ?>

    <a href="quiz.php" class="btn btn-primary text-uppercase px-4">Attempt again</a>

<?php } ?>

    <br><br>
    <a href="logout.php" class="btn btn-danger text-uppercase px-4">Logout</a>

</div>
</div>
</div>
</body>
</html>