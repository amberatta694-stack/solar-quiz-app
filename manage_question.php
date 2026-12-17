<?php
session_start();
require "database/db.php";

$activeTab = "add";  

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $message = "";
    $type = "";
    $tab = "add";

    /* ---------- ADD ---------- */
    if ($_POST["action"] === "add") {
        $tab = "add";

        $question = trim($_POST["question"]);
        $options = [
            1 => trim($_POST["option1"]),
            2 => trim($_POST["option2"]),
            3 => trim($_POST["option3"]),
        ];
        $correct = (int) $_POST["correct"];

        if ($question === "" || in_array("", $options, true) || !isset($options[$correct])) {
            $message = " please fill all fields";
            $type = "danger";
        } else {
            $correct_text = $options[$correct];   

            try {
                $stmt = $conn->prepare(
                    "INSERT INTO quiz (question, option1, option2, option3, correct_option)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("sssss", $question, $options[1], $options[2], $options[3], $correct_text);
                $stmt->execute();
                $stmt->close();

                $message = "Sawal save ho gaya!";
                $type = "success";
            } catch (mysqli_sql_exception $e) {
                $message = "Error: " . $e->getMessage();
                $type = "danger";
            }
        }
    }

    /* ---------- DELETE ---------- */
    if ($_POST["action"] === "delete") {
        $tab = "delete";

        $id = (int) $_POST["id"];

        try {
            $stmt = $conn->prepare("DELETE FROM quiz WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {

                // IDs ko dobara 1,2,3... bana do
                $conn->query("SET @count = 0");
                $conn->query("UPDATE quiz SET id = (@count := @count + 1) ORDER BY id");
                $conn->query("ALTER TABLE quiz AUTO_INCREMENT = 1");

                $message = "Question with this ID $id has been deleted.";
                $type = "success";
            } else {
                $message = " Question with this ID $id not found";
                $type = "warning";
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $message = "Error: " . $e->getMessage();
            $type = "danger";
        }
    }

    // Message session mein rakh kar page dobara kholna (refresh par dobara add nahi hoga)
    $_SESSION["flash"] = ["message" => $message, "type" => $type, "tab" => $tab];
    header("Location: manage_question.php");
    exit;
}

// Popup ka message (sirf ek baar dikhta hai)
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

if ($flash) {
    $activeTab = $flash["tab"];
}

// Table dikhane ke liye saare sawal
$result = $conn->query("SELECT id, question, correct_option FROM quiz ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>

    <!-- Google Font: Orbitron -->
   

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assert/css/style.css?v=<?= filemtime('assert/css/style.css') ?>">
</head>
<body class="manage-page bg-black text-white">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Logout button -->
            <div class="d-flex justify-content-end mb-3">
                <a href="logout.php" class="btn btn-logout btn-sm text-uppercase px-3">Logout</a>
            </div>

            <h2 class="fw-bold mb-4 text-center manage-title">Manage Quiz Questions</h2>

            <!-- Add / Delete buttons -->
            <ul class="nav nav-pills nav-fill mb-4" id="actionTabs">
                <li class="nav-item">
                    <button class="nav-link <?php echo $activeTab === 'add' ? 'active' : ''; ?>"
                            data-bs-toggle="pill" data-bs-target="#addBox" type="button">
                        Add
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link <?php echo $activeTab === 'delete' ? 'active' : ''; ?>"
                            data-bs-toggle="pill" data-bs-target="#deleteBox" type="button">
                        Delete
                    </button>
                </li>
            </ul>

            <div class="tab-content">

                <!-- ADD form -->
                <div class="tab-pane fade <?php echo $activeTab === 'add' ? 'show active' : ''; ?>" id="addBox">
                    <form method="post">
                        <input type="hidden" name="action" value="add">

                        <div class="mb-3">
                            <label class="form-label">Question</label>
                            <textarea name="question" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Option 1</label>
                            <input type="text" name="option1" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Option 2</label>
                            <input type="text" name="option2" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Option 3</label>
                            <input type="text" name="option3" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Correct Option</label>
                            <select name="correct" class="form-select" required>
                                <option value="">-- correct option  --</option>
                                <option value="1">Option 1</option>
                                <option value="2">Option 2</option>
                                <option value="3">Option 3</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Submit</button>
                    </form>
                </div>

                <!-- DELETE form -->
                <div class="tab-pane fade <?php echo $activeTab === 'delete' ? 'show active' : ''; ?>" id="deleteBox">
                    <form method="post" onsubmit="return confirm('do you want to delete this question ?');">
                        <input type="hidden" name="action" value="delete">

                        <div class="mb-4">
                            <label class="form-label">Question ID</label>
                            <input type="number" name="id" min="1" class="form-control" placeholder="" required>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Delete</button>
                    </form>
                </div>

            </div>

            
            <h4 class="mt-5 mb-3">All Questions</h4>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Question</th>
                            <th>Correct Answer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["question"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["correct_option"]); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center">there is no question in database.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php if ($flash): ?>
<!-- Popup message -->
<div class="modal fade" id="msgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered msg-<?php echo $flash['type']; ?>">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <?php
                    if ($flash['type'] === 'success') echo "Success";
                    elseif ($flash['type'] === 'warning') echo "Warning";
                    else echo "Error";
                    ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">OK</button>
            </div>

        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if ($flash): ?>
<script>
    // Page khulte hi popup dikhana
    new bootstrap.Modal(document.getElementById("msgModal")).show();
</script>
<?php endif; ?>

</body>
</html>