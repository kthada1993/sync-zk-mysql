<?php
date_default_timezone_set("Asia/Bangkok");

class database
{
    //local
    var $usrdb = '';
    var $pwddb = '';
    var $namedb = '';
    var $host = '127.0.0.1';

    function connectdb()
    {
        /*$con = mysql_connect($this->host, $this->usrdb, $this->pwddb);
		mysql_query("SET NAMES UTF8");
		$db = mysql_select_db($this->namedb, $con) or die("can't connect database");
		return;*/
        try {
            $con = new PDO(
                "mysql:host=$this->host;dbname=$this->namedb",
                "$this->usrdb",
                "$this->pwddb",
                array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
            );
            return $con;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
}


class query extends database
{
    function select($sql)
    {
        $pdo = $this->connectdb();
        $stmt = $pdo->query($sql);
        //$sql = mysql_query($sql);
        $data = array();
        while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $data[] = $row;
        }

        /*while ($row = mysql_fetch_object($sql)) {
			$data[] = $row;
		}*/
        return $data;
    }

    function sqlquery($sql)
    {
        try {
            $pdo = $this->connectdb();
            $stmt = $pdo->exec($sql);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}

class databaseZk
{
    //local
    var $usrdb = '';
    var $pwddb = '';
    var $namedb = '';
    var $host = '';

    function connectdb()
    {
        /*$con = mysql_connect($this->host, $this->usrdb, $this->pwddb);
		mysql_query("SET NAMES UTF8");
		$db = mysql_select_db($this->namedb, $con) or die("can't connect database");
		return;*/
        try {
            $con = new PDO(
                "mysql:host=$this->host;dbname=$this->namedb",
                "$this->usrdb",
                "$this->pwddb",
                array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
            );
            return $con;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
}


class queryZk extends databaseZk
{
    function select($sql)
    {
        $pdo = $this->connectdb();
        $stmt = $pdo->query($sql);
        //$sql = mysql_query($sql);
        $data = array();
        while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
            $data[] = $row;
        }

        /*while ($row = mysql_fetch_object($sql)) {
			$data[] = $row;
		}*/
        return $data;
    }

    function sqlquery($sql)
    {
        try {
            $pdo = $this->connectdb();
            $stmt = $pdo->exec($sql);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}





