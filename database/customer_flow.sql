CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pesanan VARCHAR(30) NOT NULL,
    user_id INT NULL,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(30) NOT NULL,
    alamat TEXT NOT NULL,
    latitude DECIMAL(10,7) NOT NULL,
    longitude DECIMAL(10,7) NOT NULL,
    jarak_km DECIMAL(8,2) NOT NULL,
    subtotal INT NOT NULL,
    total INT NOT NULL,
    metode_pembayaran VARCHAR(30) NOT NULL DEFAULT 'QRIS Dinamis',
    status ENUM('Diproses','Diantar','Selesai','Dibatalkan') NOT NULL DEFAULT 'Diproses',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    produk_id INT NOT NULL,
    nama_produk VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    qty INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS testimoni (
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
    FOREIGN KEY (order_id) REFERENCES pesanan(id) ON DELETE CASCADE
);
