<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html"); // Redirects the visitor
    exit;
}

header("Cache-Control: no-store"); // tells the browser not to store the response in its cache


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUDS</title>
    <link rel="stylesheet" href="crud.css">
</head>

<body>
    <!-- the project div -->
    <div class="crud">
        <div class="head">
            <h2>CRUDS</h2>
            <p>ALLAM'S PRODUCT MANAGEMENT SYSTEM</p>
            <form action="logout.php" method="POST">
                <button type="submit">Logout</button>
            </form>

            <p>
                Welcome,
                <?php echo htmlspecialchars($_SESSION['username']); ?>
            </p>

        </div>

        <div class="inputs">
            <input placeholder="title" type="text" id="title">
            <div class="price">
                <input type="number" id="price" placeholder="price">
                <input type="number" id="taxes" placeholder="taxes">
                <input type="number" id="ads" placeholder="ads">
                <input type="number" id="discount" placeholder="discount">
                <small id="total"></small>
            </div>
            <input type="number" id="count" placeholder="count">
            <input type="text" id="category" placeholder="category">
            <button id="create">create</button>
        </div>
        <div class="outputs">
            <div class="searchBlock">
                <input oninput="searchData(this.value)" type="text" id="search" placeholder="search">
                <div class="btnSearch">
                    <button onclick="getSearchMood(this.id)" id="searchTitle">search by title</button>
                    <button onclick="getSearchMood(this.id)" id="searchCategory">search by category
                </div>
            </div>


            <div id="deleteAll"> </div>
            <table>
                <tr>
                    <th>id</th>
                    <th>title</th>
                    <th>price</th>
                    <th>taxes</th>
                    <th>ads</th>
                    <th>discount</th>
                    <th>total </th>
                    <th>category</th>
                    <th>update</th>
                    <th>delete</th>



                </tr>


                <tbody id="tbody">

                </tbody>


            </table>
        </div>

    </div>
    <script src="crud.js"> </script>
</body>

</html>