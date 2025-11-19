<?php
class ImageUploader {
    private $db;
    private $uploadDir = './image/'; // Directory to save uploaded images

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function uploadImage($file) {
        $filename = $file["name"];
        $tempname = $file["tmp_name"];
        $folder = $this->uploadDir . $filename;

        // Validate file upload
        if (empty($filename)) {
            return "Please choose a file to upload.";
        }

        if ($file["error"] !== UPLOAD_ERR_OK) {
            return "Error uploading file.";
        }

        // Insert image data into database
        $sql = "INSERT INTO image (filename) VALUES (?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $filename);
        $stmt->execute();
        $stmt->close();

        // Move the uploaded file to the directory
        if (move_uploaded_file($tempname, $folder)) {
            return "Image uploaded successfully!";
        } else {
            return "Failed to upload image!";
        }
    }

    public function getImages() {
        $query = "SELECT * FROM image";
        $result = $this->db->query($query);
        $images = [];
        while ($data = $result->fetch_assoc()) {
            $images[] = $data;
        }
        return $images;
    }
}
