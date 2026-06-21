<?php
    require_once(__DIR__ . '/../auth/auth.php'); 

    function prepareStatement(){
        require_once("./dbconnection/dbconnection.php");
        try{
            $stmt = $dbConnection->prepare(
            "
                SELECT *
                FROM `files`
            "
            );
            return $stmt;
        }catch(Exception $ex){
            die($ex->getMessage());
        }
    }

    function executeStatement(){
        $stmt = prepareStatement();
        $stmt->bindColumn("id", $id);
        $stmt->bindColumn("title", $title);
        $stmt->bindColumn("description", $description);
        $stmt->bindColumn("path", $path);
        $stmt->bindColumn("year", $year);
        $stmt->bindColumn("module", $module);

        $stmt->execute();

        while($result = $stmt->fetch()){
            echo '
                <div class="card">
                    <!-- Klikbare content voor PDF -->
                    <a href="/files/' . $path . '" 
                    target="_blank" class="card-content-link">
                        <h3>' . $title . '</h3>
                        <p>' . $description . '</p>
                    </a>

                    <!-- Buttons onderin de card -->
                    <div class="card-buttons-grid">

                        <!-- Download knop -->
                        <a href="/files/' . $path . '" 
                        class="download-button" download>⬇ Download</a>
                    </div>
                </div>
            ';
        }
    }
?>

<div class="top">
    <h1>Bestandsoverzicht</h1>
</div>
<div class="content">
    <?php
        executeStatement();
    ?>
</div>