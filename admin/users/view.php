<?php

include '../auth.php';
include '../../includes/header.php';
include '../admin_navbar.php';
include '../../includes/db.php';


// GET USER ID

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid user ID.");
}


// FETCH USER

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, email, created_at FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}

?>

<section class="section-padding">

    <div class="container">

        <h1 class="fw-bold mb-2">User Details</h1>

        <p class="text-muted mb-4">
            View registered user information.
        </p>

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <h4 class="fw-bold mb-4">
                    <?php echo htmlspecialchars($user['name']); ?>
                </h4>

                <p>
                    <strong>User ID:</strong>
                    <?php echo (int) $user['id']; ?>
                </p>

                <p>
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($user['name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($user['email']); ?>
                </p>

                <p>
                    <strong>Registered On:</strong>
                    <?php echo htmlspecialchars($user['created_at']); ?>
                </p>

                <a href="index.php" class="btn btn-dark mt-3">
                    Back to Users
                </a>

            </div>

        </div>

    </div>

</section>

<?php include '../../includes/footer.php'; ?>