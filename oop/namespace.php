<?php
 namespace Html;
    class Table{
        public $title = "";
        public $rows = 0;
        public function info(){
            echo "<p> $this->title has $this->rows rows</p>";
        }
    }

    $table = new \html\Table();
    $table->title = "My table";
    $table->rows = 5;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Namespace</title>
</head>
<body>
    <?php
    $table->info();
    ?>
</body>
</html>