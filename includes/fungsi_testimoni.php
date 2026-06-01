<?php

if(!function_exists('pastikanTabelTestimoni')){
    function pastikanTabelTestimoni()
    {
        if(!function_exists('databaseTerhubung') || !databaseTerhubung()){
            return false;
        }

        global $conn;

        $sql = "CREATE TABLE IF NOT EXISTS testimoni (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            customer_name VARCHAR(100) NOT NULL,
            rating TINYINT NOT NULL,
            review_text TEXT NOT NULL,
            status_review ENUM('pending','approved','hidden') NOT NULL DEFAULT 'pending',
            is_featured TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_order_review (order_id),
            INDEX idx_status_rating (status_review, rating, created_at),
            CONSTRAINT fk_testimoni_pesanan
                FOREIGN KEY (order_id) REFERENCES pesanan(id)
                ON DELETE CASCADE
        )";

        return mysqli_query($conn, $sql);
    }
}

if(!function_exists('ambilTestimoniBeranda')){
    function ambilTestimoniBeranda($limit = 3)
    {
        if(!pastikanTabelTestimoni()){
            return false;
        }

        global $conn;
        $limit = (int) $limit;

        return mysqli_query($conn, "SELECT * FROM testimoni
            WHERE status_review='approved'
            ORDER BY (rating = 5) DESC, is_featured DESC, created_at DESC
            LIMIT $limit");
    }
}

if(!function_exists('pesananSudahDireview')){
    function pesananSudahDireview($orderId)
    {
        if(!pastikanTabelTestimoni()){
            return false;
        }

        global $conn;
        $orderId = (int) $orderId;
        $cek = mysqli_query($conn, "SELECT id FROM testimoni WHERE order_id='$orderId' LIMIT 1");

        return $cek && mysqli_num_rows($cek) > 0;
    }
}

?>
