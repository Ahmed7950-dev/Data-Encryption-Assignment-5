<?php
require "db.php";

header("Content-Security-Policy: default-src 'self'; script-src 'self'; object-src 'none'; base-uri 'self'");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $comment = $_POST["comment"] ?? "";

    $comment = trim($comment);

    if ($comment !== "") {
        $stmt = $conn->prepare("INSERT INTO comments (comment_text) VALUES (?)");
        $stmt->bind_param("s", $comment);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT id, comment_text FROM comments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Comments</title>
</head>
<body>

<h2>Add Comment</h2>
<form method="POST" action="">

    <textarea name="comment" rows="4" cols="50" placeholder="Write comment..."></textarea><br><br>


    
    <button type="submit">Add</button>
</form>

<hr>

<h2>All Comments</h2>





<?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div style="margin-bottom:10px;">
            <strong>ID:</strong> <?php echo (int)$row["id"]; ?><br>

            <strong>Comment:</strong>
            <?php            echo htmlspecialchars($row["comment_text"], ENT_QUOTES, "UTF-8");
            ?>
        </div>




        <hr>
    <?php endwhile; ?>
<?php else: ?>
    <p>No comments yet.</p>
<?php endif; ?>

</body>
</html>
