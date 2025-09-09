<?php
require_once 'db.php';

class getDataZk extends queryZk
{
    function getIclockTransaction()
    {
        $sql = "SELECT emp_code ,punch_time,verify_type,terminal_alias from iclock_transaction ORDER BY emp_code";
        $row = $this->select($sql);
        return $row;
    }

    function getIclockTransactionById($id, $time)
    {
        $sql = "SELECT count(emp_code) as c from iclock_transaction WHERE emp_code='$id' and punch_time='$time'";
        $row = $this->select($sql);
        return $row;
    }
}

class getData extends query
{

    function getAttendanceById($id, $time)
    {
        $checktime = explode('.', $time);
        $checktime = $checktime[0];
        $sql = "SELECT count(id) as c from tbl_attendance WHERE user_id='$id' and checktime='$checktime'";
        $row = $this->select($sql);
        return $row[0]->c;
    }
}
