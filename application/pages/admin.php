<?php
require_once 'application/helpers/permission.php';
require_once 'application/helpers/queries/representation.php';
estAdminOuRedirection('index.php');
$representations = listeRepresentations();
echo $blade->run("admin",["representations" => $representations]);
?>