<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day 14</title>
</head>
<body>
    <?php
    // ✅ 🔸 File Create + Write
    file_put_contents("test.txt", "Hello Lutfor Rahman Hira");
    /*
    👉 file না থাকলে create করবে
    👉 থাকলে overwrite করবে
    */
    // ✅ 🔸 File Read
    echo file_get_contents("test.txt");
    echo "<br>";

    // ✅ 🔸 File Append (update)
    file_put_contents("test.txt", "\nNew Line", FILE_APPEND);
    // ✅ 🔸 File Read
    echo file_get_contents("test.txt");

    // ✅ 🔸 File Delete
    unlink("test.txt");

    // 📁 3. Folder (Directory) CRUD
    mkdir("myFolder");

    // ✅ 🔸 Read Folder (list files)
    $files = scandir("myFolder");
    print_r($files);

    // ✅ 🔸 Delete Folder
    rmdir("myFolder");
    

    ?>
</body>
</html>