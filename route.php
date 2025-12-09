<?php 
    $app_url  = "http://localhost/studentportal";

    $lib_url  = $app_url . "/lib";
    $comp_url = $app_url . "/comp";
    $page_url = $app_url . "/page";
    $api_url  = $app_url . "/api"; 

    $d_page_url = $app_url . "/admin/page";

    // Demo user profile pic
    $project_root = dirname($_SERVER['SCRIPT_NAME']);
    if ($project_root == DIRECTORY_SEPARATOR) {
        $project_root = '';
    }
?>