<?php
require_once 'application/config/config.php';
require_once 'application/core/database.php';
require_once 'application/helpers/queries/representation.php';
$spectacles = prochainSpectacle(3);
echo $blade->run("index", compact("spectacles"));

?>