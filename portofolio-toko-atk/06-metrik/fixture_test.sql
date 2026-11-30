CREATE TABLE member (
  id_member INT PRIMARY KEY,
  nm_member VARCHAR(100),
  gambar VARCHAR(255)
);
CREATE TABLE login (
  id_login INT PRIMARY KEY AUTO_INCREMENT,
  user VARCHAR(100),
  pass VARCHAR(255),
  id_member INT
);
CREATE TABLE kategori (
  id_kategori INT PRIMARY KEY,
  nama_kategori VARCHAR(100)
);
CREATE TABLE barang (
  id_barang VARCHAR(50) PRIMARY KEY,
  id_kategori INT,
  nama_barang VARCHAR(100),
  harga_jual DOUBLE,
  stok INT
);
CREATE TABLE penjualan (
  id_penjualan INT PRIMARY KEY AUTO_INCREMENT,
  id_barang VARCHAR(50),
  id_member INT,
  jumlah VARCHAR(50),
  total DOUBLE
);
CREATE TABLE nota (
  id_nota VARCHAR(225) PRIMARY KEY,
  id_member INT,
  total DOUBLE,
  tanggal_input VARCHAR(100),
  periode VARCHAR(50)
);
CREATE TABLE detail_nota (
  id INT PRIMARY KEY AUTO_INCREMENT,
  id_barang VARCHAR(50),
  id_nota VARCHAR(225),
  jumlah INT,
  total DOUBLE
);
CREATE TABLE toko (
  id_toko INT PRIMARY KEY,
  nama_toko VARCHAR(100),
  alamat_toko VARCHAR(100),
  tlp VARCHAR(50),
  nama_pemilik VARCHAR(100)
);

INSERT INTO member VALUES (1, 'Ijay', 'default.jpg');
INSERT INTO login (user, pass, id_member) VALUES ('admin', '21232f297a57a5a743894a0e4a801fc3', 1);
INSERT INTO kategori VALUES (1, 'Pulpen'), (8, 'Buku');
INSERT INTO barang VALUES ('BR001', 1, 'Pulpen Hitam', 4000, 5), ('BR002', 8, 'Buku Tulis', 2000, 1);
INSERT INTO penjualan (id_barang, id_member, jumlah, total) VALUES ('BR001', 1, '2', 8000);
INSERT INTO nota VALUES ('TAA2020-11-050001', 1, 8000, '5 November 2020', '11-2020');
INSERT INTO detail_nota (id_barang, id_nota, jumlah, total) VALUES ('BR001', 'TAA2020-11-050001', 2, 8000);
INSERT INTO nota VALUES ('TAA2026-12-010001', 1, 99999, '1 December 2026', '12-2026');
INSERT INTO detail_nota (id_barang, id_nota, jumlah, total) VALUES ('BR001', 'TAA2026-12-010001', 2, 8000);
INSERT INTO toko VALUES (1, 'Toko ATK AMAN', 'Jl. Garuda', '0852', 'Ijay');

CREATE TRIGGER ubahStok AFTER INSERT ON detail_nota FOR EACH ROW
  UPDATE nota SET total = total + NEW.total WHERE id_nota = NEW.id_nota;
