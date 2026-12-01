<?php

include '../auth.php';
include '../../includes/db.php';

$message = "";
$message_type = "";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid user ID.");
}


// FETCH USER

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, email FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}


// UPDATE USER

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $email === '') {

        $message = "All fields are required.";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE users SET name = ?, email = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($update, "ssi", $name, $email, $id);

        if (mysqli_stmt_execute($update)) {

            header("Location: index.php?updated=1");
            exit;

        } else {

            if (mysqli_errno($conn) == 1062) {
                $message = "This email address is already registered.";
            } else {
                $message = "Unable to update user. Please try again.";
            }

            $message_type = "danger";
        }
    }

    $user['name'] = $name;
    $user['email'] = $email;
}

include '../../includes/header.php';
include '../admin_navbar.php';

?>

<section class="section-padding">

    <div class="container">

        <h1 class="fw-bold mb-2">Edit User</h1>

        <p class="text-muted mb-4">
            Update registered user information.
        </p>

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <?php if ($message !== '') { ?>

                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>

                <?php } ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            User Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?php echo htmlspecialchars($user['name']); ?>"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?php echo htmlspecialchars($user['email']); ?>"
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-dark">
                        Update User
                    </button>

                    <a href="index.php" class="btn btn-outline-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

</section>

<?php include '../../includes/footer.php'; ?>
