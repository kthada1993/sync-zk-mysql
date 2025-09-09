<?php
include 'model.php';
$getdataZk = new getDataZk();
$getdata = new getData();
$rowZk = $getdataZk->getIclockTransaction();

for ($i = 0; $i < count($rowZk); $i++) {
    $emp_code = $rowZk[$i]->emp_code;
    $checktime = explode('.', $rowZk[$i]->punch_time);
    $verify_type = $rowZk[$i]->verify_type;
    $checktime = $checktime[0];
    $c = $getdata->getAttendanceById($emp_code, $checktime);
    if ($c == 0) {
        $run = $getdata->sqlquery("INSERT INTO tbl_attendance (user_id,checktime,verify_code) VALUES ('$emp_code', '$checktime', '$verify_type')");
        if ($run) {
            echo $emp_code . ' - ' . $checktime . ' - ok<br>';
        }
    } else {
        echo $emp_code . ' - ' . $checktime . ' - Duplicate<br>';
    }
}
