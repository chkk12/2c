<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

include "src/Myparam.inc.php";
include "src/model.php";
include "src/class/infoFacture.php";
include "src/class/Client.php";
include "src/class/Facture.php";


$id = $_GET['id_facture'];

$info = getinfoFactures($id); 

$client = $info[0]->getClient();

require "template/page2.php";
