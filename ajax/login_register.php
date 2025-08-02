<?php
require('../admin/inc/db_config.php');
require('../admin/inc/essential.php');
require("../inc/sendgrid/sendgrid-php.php");

function send_mail($uemail, $name, $token)
{
    $email = new \SendGrid\Mail\Mail();
    $email->setFrom("shresthasona040@gmail.com", "Sona Shrestha");
    $email->setSubject("Account verification link");
    $email->addTo($uemail, $name);

    $email->addContent(
        "text/html",
        "
        Click the link to confirm your email: <br>
        <a href='" . SITE_URL . "email_confirm.php?email=" . urlencode($uemail) . "&token=" . urlencode($token) . "'>
            CLICK ME
        </a>
        "
    );

    $sendgrid = new \SendGrid(SENDGRID_API_KEY);

    try {
        $sendgrid->send($email);
        return 1;
    } catch (Exception $e) {
        return 0;
    }
}

if (isset($_POST['register'])) {
    $data = filteration($_POST);

    if ($data['pass'] != $data['cpass']) {
        echo 'pass_mismatch';
        exit;
    }

    $u_exist = select(
        "SELECT * FROM `user_cred` WHERE `email` = ? AND `phonenum` = ? LIMIT 1",
        [$data['email'], $data['phonenum']], "ss"
    );

    if (mysqli_num_rows($u_exist) != 0) {
        $u_exist_fetch = mysqli_fetch_assoc($u_exist);
        echo ($u_exist_fetch['email'] == $data['email']) ? 'email_already' : 'phone_already';
        exit;
    }

    $img = uploadUserImage($_FILES['profile']);

    if ($img == 'inv_img') {
        echo 'inv_img';
        exit;
    } elseif ($img == 'upd_filed') {
        echo 'upd_filed';
        exit;
    }

    // Generate token and send confirmation link
    $token = bin2hex(random_bytes(16));
    if (!send_mail($data['email'], $data['name'], $token)) {
        echo 'mail_failed';
        exit;
    }

    $enc_pass = password_hash($data['pass'], PASSWORD_BCRYPT);

    $query = "INSERT INTO `user_cred`(`name`, `email`, `address`, `phonenum`, `pincode`, `dob`, 
    `profile`, `password`, `is_verified`, `token`) VALUES (?,?,?,?,?,?,?,?,?,?)";

    $values = [
        $data['name'],
        $data['email'],
        $data['address'],
        $data['phonenum'],
        $data['pincode'],
        $data['dob'],
        $img,
        $enc_pass,
        0,         // is_verified = false initially
        $token
    ];

    if (insert($query, $values, 'ssssssssss')) {
        echo 1;
    } else {
        echo 'ins_failed';
    }
}
?>
