<?php

$mysql_hostname = "localhost";
$mysql_username = "root";
$mysql_password = "";
$mysql_database = "db_splpj";

if (!function_exists("mysql_connect")) {
    function mysql_connect($hostname, $username, $password) {
        mysqli_report(MYSQLI_REPORT_OFF);
        $link = mysqli_connect($hostname, $username, $password);
        $GLOBALS["mysql_link"] = $link ?: null;
        return $GLOBALS["mysql_link"];
    }

    function mysql_select_db($database, $link = null) {
        $link = $link ?: ($GLOBALS["mysql_link"] ?? null);
        if ($link && mysqli_select_db($link, $database)) {
            return true;
        }
        return false;
    }

    function mysql_query($query, $link = null) {
        $link = $link ?: ($GLOBALS["mysql_link"] ?? null);
        return $link ? mysqli_query($link, $query) : false;
    }

    function mysql_fetch_array($result, $result_type = MYSQLI_BOTH) {
        return $result ? mysqli_fetch_array($result, $result_type) : false;
    }

    function mysql_fetch_assoc($result) {
        return $result ? mysqli_fetch_assoc($result) : false;
    }

    function mysql_num_rows($result) {
        return $result ? mysqli_num_rows($result) : false;
    }

    function mysql_real_escape_string($value, $link = null) {
        $link = $link ?: ($GLOBALS["mysql_link"] ?? null);
        return $link ? mysqli_real_escape_string($link, $value) : addslashes($value);
    }

    function mysql_error($link = null) {
        $link = $link ?: ($GLOBALS["mysql_link"] ?? null);
        return $link ? mysqli_error($link) : "";
    }
}

mysql_connect($mysql_hostname, $mysql_username, $mysql_password);
mysql_select_db($mysql_database);

?>