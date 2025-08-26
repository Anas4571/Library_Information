<?php
ob_start();
if(isset($_GET['bn'])){
    require_once "connect.php";
$query = "DELETE FROM books WHERE book_no = $_GET[bn]";
$result = mysqli_query($connection, $query);
header("Location: manage_book.php");
exit();
}
ob_flush();
?>
<script type="text/javascript">
    alert("Book deleted...");
    window.location.herf = "manage_book.php";
</script>