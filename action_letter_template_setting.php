<?php
session_start();
include 'DB.php';
$db = new DBHelper();
if (isset($_REQUEST['action_type']) && $_REQUEST['action_type'] == 'edit') {
    if (!in_array($_SESSION['role_session'] ?? null, array(1, 3)) || !$db->getLetterTemplateDefaults($_POST['letterType'] ?? '')) {
        header("Location:index3.php?sp=letter_template_setting&msg=fail");
        exit;
    }
    $userData = array(
        'intakeMonth' => trim($_POST['intakeMonth']),
        'programYear' => trim($_POST['programYear']),
        'openingDate' => $_POST['openingDate'],
        'phone' => trim($_POST['phone']),
        'feeHeading' => trim($_POST['feeHeading']),
        'fees' => trim($_POST['fees']),
        'createdBy' => $_SESSION['user_session']
    );
    if ($db->saveLetterTemplate($_POST['letterType'], $userData))
        header("Location:index3.php?sp=letter_template_setting&msg=succ");
    else
        header("Location:index3.php?sp=letter_template_setting&msg=fail");
}
