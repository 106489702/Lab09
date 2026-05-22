<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="Author" content="William Luck">
    <title>Search Cars</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        input[type="text"] { padding: 8px; width: 250px; }
        input[type="submit"] { padding: 8px 16px; }
    </style>
</head>
<body>

<h2>Search for a Car</h2>

<form action="search_result.php" method="GET">
    <label for="model">Enter Model:</label><br><br>
    <input type="text" name="model" id="model" placeholder="e.g. Corolla">
    <input type="submit" value="Search">
</form>

</body>
</html>