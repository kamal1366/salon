<?php





$conn = new mysqli("localhost", "root", "", "js_first");

if ($conn->connect_error) {
  die("Connection failed");
}


$action=$_GET['action'];
$id=$_GET['id'];
$status=$_GET['status'];


if($action=='update'){


$sql="UPDATE reserv SET status='$status' WHERE id='$id'";

if ($conn->query($sql)) {
  echo json_encode(['status'=>'ok','message'=>'به روز رسانی شد']);
} else {
  echo "ERROR";
}

$conn->close();


}else{
  $sql="DELETE FROM reserv WHERE id='$id'";
  if ($conn->query($sql)) {
  echo json_encode(['status'=>'ok','message'=>'یک ردیف حذف شد']);
} else {
  echo "ERROR";
}

$conn->close();

}














?>