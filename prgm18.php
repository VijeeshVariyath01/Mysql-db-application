<?php
$conn = mysqli_connect("localhost","root","","librarydb");

if(!$conn){
    die("Connection failed");
}

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["save"])){
    $id = $_POST["bookid"];
    $title = $_POST["title"];
    $authors = $_POST["authors"];
    $edition = $_POST["edition"];
    $publisher = $_POST["publisher"];

    $sql = "INSERT INTO books VALUES ('$id','$title','$authors','$edition','$publisher')";
    mysqli_query($conn,$sql);
}

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["search"])){
    $s = $_POST["search_author"];
    $sql2 = "SELECT * FROM books WHERE authors LIKE '%$s%'";
    $result = mysqli_query($conn,$sql2);
}
?>

<html>
<body>

<h2>Add Book Details</h2>

<form method="post" action="">
    Book ID:<br>
    <input type="text" name="bookid"><br><br>

    Title:<br>
    <input type="text" name="title"><br><br>

    Authors:<br>
    <input type="text" name="authors"><br><br>

    Edition:<br>
    <input type="text" name="edition"><br><br>

    Publisher:<br>
    <input type="text" name="publisher"><br><br>

    <input type="submit" name="save" value="Save">
</form>

<hr>

<h2>Search Book by Author</h2>

<form method="post" action="">
    Author Name:<br>
    <input type="text" name="search_author"><br><br>

    <input type="submit" name="search" value="Search">
</form>

<?php
if(isset($result)){
    if(mysqli_num_rows($result)>0){
        echo "<table border='1' cellpadding='5'>
                <tr>
                    <th>Book ID</th>
                    <th>Title</th>
                    <th>Authors</th>
                    <th>Edition</th>
                    <th>Publisher</th>
                </tr>";
        while($row=mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$row['bookid']."</td>
                    <td>".$row['title']."</td>
                    <td>".$row['authors']."</td>
                    <td>".$row['edition']."</td>
                    <td>".$row['publisher']."</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No books found.";
    }
}
?>

</body>
</html>
