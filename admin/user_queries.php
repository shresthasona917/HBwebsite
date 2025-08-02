<?php
require('inc/essential.php');
require('inc/db_config.php');
adminLogin();

if (isset($_GET['seen'])) {
    $frm_data = filteration($_GET);

    if ($frm_data['seen'] == 'all') {
        $q = "UPDATE `user_queries` SET `seen`=?";
        $values = [1];
        if (update($q, $values, 'i')) {
            alert('success', 'Marked all as read!');
        } else {
            alert('error', 'Operation Failed');
        }

    } else {
        $q = "UPDATE `user_queries` SET `seen`=? WHERE `sr_no`=?";
        $values = [1, $frm_data['seen']];
        if (update($q, $values, 'ii')) {
            alert('success', 'Marked as read');
        } else {
            alert('error', 'Operation Failed');
        }
    }
}


if (isset($_GET['del'])) {
    $frm_data = filteration($_GET);

    if ($frm_data['del'] == 'all') {
        $q = "DELETE FROM `user_queries`";
        if (mysqli_query($conn, $q)) {
            alert('success', 'All data deleted!');
        } else {
            alert('error', 'Operation Failed');
        }
    } else {
        $q = "DELETE FROM `user_queries` WHERE `sr_no`=?";
        $values = [$frm_data['del']];
        if (delete($q, $values, 'i')) {
            alert('success', 'Data deleted!');
        } else {
            alert('error', 'Operation Failed');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - User Queries</title>
    <?php require('inc/links.php'); ?>
</head>

<body class="bg-light">

    <?php require('inc/header.php'); ?>

    <div class="container-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                <h3 class="mb-4">USER QUERIES</h3>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">

                        <div class="d-flex justify-content-end gap-2 mb-4 flex-wrap">
                            <a href="?seen=all" class="btn btn-outline-success rounded-pill shadow-sm btn-sm">
                                <i class="bi bi-check-all"></i> Mark All Read
                            </a>
                            <a href="?del=all" class="btn btn-outline-danger rounded-pill shadow-sm btn-sm">
                                <i class="bi bi-trash"></i> Delete All
                            </a>
                        </div>

                        <div class="table-responsive-md shadow-sm rounded" style="max-height: 450px; overflow-y: auto;">
                            <table class="table table-hover table-bordered align-middle mb-0">
                                <thead class="sticky-top bg-dark text-white">
                                    <tr>
                                        <th scope="col" style="width: 5%;">S.N</th>
                                        <th scope="col" style="min-width: 100px;">Name</th>
                                        <th scope="col" style="min-width: 160px;">Email</th>
                                        <th scope="col" style="min-width: 130px;">Subject</th>
                                        <th scope="col" style="min-width: 230px;">Message</th>
                                        <th scope="col" style="min-width: 120px;">Date</th>
                                        <th scope="col" style="min-width: 110px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $q = "SELECT * FROM `user_queries` ORDER BY `sr_no` DESC";
                                    $data = mysqli_query($conn, $q);
                                    $i = 1;

                                    while ($row = mysqli_fetch_assoc($data)) {
                                        $seen = '<div class="d-grid gap-2">';

                                        if ($row['seen'] != 1) {
                                            $seen .= "<a href='?seen={$row['sr_no']}' class='btn btn-outline-success btn-sm'>
                                                        <i class='bi bi-check2-circle'></i> Mark as Read
                                                    </a>";
                                        }

                                        $seen .= "<a href='?del={$row['sr_no']}' class='btn btn-outline-danger btn-sm'>
                                                    <i class='bi bi-trash'></i> Delete
                                                </a>";

                                        $seen .= '</div>';

                                        echo <<<query
<tr>
    <td>$i</td>
    <td>$row[name]</td>
    <td>$row[email]</td>
    <td>$row[subject]</td>
    <td>$row[message]</td>
    <td>$row[date]</td>
    <td>{$seen}</td>
</tr>
query;
                                        $i++;
                                    }
                                    ?>

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <?php require('inc/scripts.php'); ?>

</body>

</html>