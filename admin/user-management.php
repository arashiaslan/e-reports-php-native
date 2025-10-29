<?php
require '../configs/connect.php';

// Fitur Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';

if (!empty($search)) {
    $safe_search = $conn->real_escape_string($search);
    $where = "WHERE nama LIKE '%$safe_search%'";
}

$result = $conn->query("SELECT * FROM users $where");
$users = $result->fetch_all(MYSQLI_ASSOC);

?>

<?php include('../includes/head-dashboard.php'); ?>
<?php include('../includes/sidebar.php'); ?>
    </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            
<div class="page-heading">
    <h3>Users</h3>
</div> 
<div class="page-content"> 
    <section class="row">
        <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            <!-- Form Search -->
                            <form method="GET" class="mb-3 d-flex" style="max-width:400px;">
                                <input type="text" name="search" class="form-control me-2" placeholder="Cari nama, judul, atau isi..." value="<?= htmlspecialchars($search); ?>">
                                <button type="submit" class="btn btn-primary">Cari</button>
                            </form>
                            <!-- Table with outer spacing -->
                            <div class="table-responsive">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th>NAMA</th>
                                            <th>EMAIL</th>
                                            <th>ROLE</th>
                                            <th>AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user) : ?>
                                        <tr>
                                            <td class="text-bold-500"><?= $user['nama'] ?></td>
                                            <td><?= $user['email'] ?></td>
                                            <td class="text-bold-500"><?= $user['role'] ?></td>
                                            <td class="text-bold-500">
                                                <a href="user-delete.php?id=<?= $user['id']; ?>" class="btn btn-danger">DELETE</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
</div>

<?php include('../includes/footer.php'); ?>