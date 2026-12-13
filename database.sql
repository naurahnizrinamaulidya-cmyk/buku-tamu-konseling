CRATE DATABASE petcare;

USE petcare;

CREATE TABLE hewan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_hewan VARCHAR(100),
    jenis_hewan VARCHAR(100),
    umur INT,
    pemilik VARCHAR(100)
);