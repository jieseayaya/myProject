<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
if(isset($_POST["submit"])) {
    $targetDirectory = "uploads/";  // 設定上傳檔案的目錄
    $targetFile = $targetDirectory . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    
    // 檢查檔案是否已存在
    if (file_exists($targetFile)) {
        echo "檔案已經存在。";
        $uploadOk = 0;
    }
    
    // 檢查檔案大小
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        echo "檔案太大。";
        $uploadOk = 0;
    }
    
    // 允許特定檔案格式上傳，這裡是允許上傳圖片類型的範例
    $allowedFileTypes = array("jpg", "jpeg", "png", "gif");
    $fileExtension = strtolower(pathinfo($targetFile,PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedFileTypes)) {
        echo "只允許 JPG, JPEG, PNG 和 GIF 格式的檔案。";
        $uploadOk = 0;
    }
    
    // 檢查是否有錯誤發生
    if ($uploadOk == 0) {
        echo "檔案未上傳。";
    } else {
        // 檔案沒有錯誤，嘗試上傳
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
            echo "檔案 ". basename( $_FILES["fileToUpload"]["name"]). " 已經成功上傳。";
        } else {
            echo "上傳檔案時發生錯誤。";
        }
    }
}
?>

</body>
</html>