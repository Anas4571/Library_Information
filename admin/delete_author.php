<?php
ob_start();
if(isset($_POST['update'])){
$query = "DELETE FROM authors WHERE author_id = $_GET[aid]";
$result = mysqli_query($connection, $query);
header("Location: manage_author.php");
exit();
}
ob_flush();
?>
<script type="text/javascript">
    alert("Author deleted...");
    window.location.herf = "manage_author.php";
</script>