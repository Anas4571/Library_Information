<?php
ob_start();
if(isset($_POST['update'])){
$query = "DELETE FROM categories WHERE cat_id = $_GET[cid]";
$result = mysqli_query($connection, $query);
header("Location: manage_cat.php");
exit();
}
ob_flush();
?>
<script type="text/javascript">
    alert("Category deleted...");
    window.location.herf = "manage_cat.php";
</script>