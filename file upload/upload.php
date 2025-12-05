<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Uploading File</h3>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'])?>" method="POST" enctype="multipart/form-data">

    <input type="file" name="upload_file"><br><br>
    <input type="submit" name="Submit">

    </form>
</body>
</html>

<?php 

if($_SERVER['REQUEST_METHOD']=="POST"){

        if(isset($_FILES['upload_file'])){
       
            //uploading a file...
            $files=$_FILES['upload_file'];

            if($files['error'] === UPLOAD_ERR_OK){
                
                $maxsize= 5*1024*1024; //5mb

                if($files['size']>$maxsize){
                    echo "Sorry the file must be less than 5 MB";
                }
                else{
                    $text = strtolower(pathinfo($files['name'], PATHINFO_EXTENSION));
                    $allowedExtension = ['jpg','png','jpeg'];

                    //checking the valid extension...
                    if(in_array($text,$allowedExtension)){


                        //Chcking MIME

                        $mime = mime_content_type($files['tmp_name']);
                        $allowedMime = ['image/jpeg','image/png'];

                        if(in_array($mime,$allowedMime)){


                            //saving the file in destination.
                            $tmp = $files['tmp_name'];

                            $destination = "uploads/". $files['name'];


                            if(move_uploaded_file($tmp,$destination)){
                                echo "You have successfully uploaded a file in $destination<br>";
                                echo "<a href='$destination' download>Download File</a><br>";

                            }
                            else{
                                echo "Failed to upload!";
                            }
                        }
                        else{
                            die("Invalid image format !!!");
                        }

                    }
                    else{

                        echo "Only JPG and PNG files are allowed.";
                    }
                }
            }
            else{
                die("Uploading Error...");
            }

        }
}
?>