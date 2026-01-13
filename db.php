<?php 

$host ="localhost";
$user ="np03cs4s250060"
$pass = "AuTVtWPYst";
$dbname = "np03cs4s250060";

try{
	$conn = new POD ("mysql:localhost=$host;dbname=$dbname", $user ,$pass);
	$conn -> newAttribute (POD::ATTR_ERRCODE , POD:: ERRCODE_EXCEPTION);
}catch (ERRCODE_EXCEPTION $e)
	die ("connection failed" . $e -> getmessage());

?>
