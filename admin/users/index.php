<?php

include '../auth.php';
include '../../includes/header.php';
include '../admin_navbar.php';
include '../../includes/db.php';


// SEARCH USERS

$search = trim($_GET['search'] ?? '');

if ($search !== '') {

    $sql = "SELECT id, name, email, created_at
            FROM users
            WHERE name LIKE ? OR email LIKE ?
            ORDER BY id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    $search_value = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $search_value,
        $search_value
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $result = mysqli_query(
        $conn,
        "SELECT id, name, email, created_at
         FROM users
         ORDER BY id DESC"
    );

}

?>

<section class="section-padding">

    <div class="container">

        <!-- Heading -->

        <div class="mb-4">

            <h1 class="fw-bold">Manage Users</h1>

            <p class="text-muted">
                View and manage registered users.
            </p>

        </div>


        <!-- Search -->

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <form method="GET" class="row g-2">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by name or email..."
                            value="<?php echo htmlspecialchars($search); ?>"
                        >

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-dark w-100">
                            Search
                        </button>

                    </div>

                </form>

            </div>

        </div>


        <!-- Users Table -->

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Registered On</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                                <?php while ($user = mysqli_fetch_assoc($result)) { ?>

                                    <tr>

                                        <td>
                                            <?php echo (int) $user['id']; ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($user['name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($user['email']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($user['created_at']); ?>
                                        </td>

                                        <td>
                                      <a
    href="view.php?id=<?php echo (int) $user['id']; ?>"
    class="btn btn-sm btn-outline-primary"
>
    View
</a>

<a
    href="edit.php?id=<?php echo (int) $user['id']; ?>"
    class="btn btn-sm btn-outline-success"
>
    Edit
</a>

<form
    method="POST"
    action="delete.php"
    class="d-inline"
    onsubmit="return confirm('Are you sure you want to delete this user?');"
>
    <input
        type="hidden"
        name="id"
        value="<?php echo (int) $user['id']; ?>"
    >

    <button type="submit" class="btn btn-sm btn-outline-danger">
        Delete
    </button>
</form>
                                            
                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>

                                    <td colspan="5" class="text-center text-muted py-4">
                                        No users found.
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</section>

<?php include '../../includes/footer.php'; ?>