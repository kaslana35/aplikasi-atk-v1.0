<?php
/*
 * Logika checkout Transaksi Jual (R-09 + R-10).
 * - R-09: GET_LOCK mengunci seluruh pembuatan nomor nota agar tidak bentrok saat konkuren.
 * - R-10: potongan stok dilakukan di dalam transaksi yang sama dengan syarat stok >= jumlah.
 */
function proses_checkout($config, $cart, $bayar){
    $total = 0;
    foreach($cart as $isi){
        $total += (float)$isi['total'];
    }
    $bayar = (float)$bayar;
    $hasil = array(
        'success' => false,
        'message' => '',
        'total' => $total,
        'bayar' => $bayar,
        'kembali' => $bayar - $total,
        'id_nota' => ''
    );

    if(count($cart) === 0){
        $hasil['message'] = 'Keranjang kosong.';
        return $hasil;
    }
    if($bayar <= 0 || $bayar < $total){
        $hasil['message'] = 'Uang Kurang ! Rp.'.($total - $bayar);
        return $hasil;
    }
    foreach($cart as $isi){
        if((int)$isi['jumlah'] <= 0){
            $hasil['message'] = 'Jumlah barang belum diisi.';
            return $hasil;
        }
    }

    $tgl = date('j F Y');
    $periode = date('m-Y');
    $date = date('Y-m-d');
    $nama_lock = 'toko_nota_'.$date;

    $lock = $config->prepare('SELECT GET_LOCK(?, 10)');
    $lock->execute(array($nama_lock));
    if((int)$lock->fetchColumn() !== 1){
        $hasil['message'] = 'Transaksi sedang sibuk, silakan coba lagi.';
        return $hasil;
    }

    try{
        $config->beginTransaction();

        $row = $config->prepare('SELECT max(id_nota) AS last FROM nota WHERE tanggal_input LIKE ?');
        $row->execute(array($tgl.'%'));
        $last = $row->fetchColumn();
        $nextNoUrut = (int)substr((string)$last, 13, 4) + 1;
        $id_nota = 'TAA'.$date.sprintf('%04d', $nextNoUrut);

        $row = $config->prepare('INSERT INTO nota (id_nota,id_member,total,tanggal_input,periode) VALUES(?,?,?,?,?)');
        if(!$row->execute(array($id_nota, $cart[0]['id_member'], 0, $tgl, $periode))){
            throw new Exception('Gagal menyimpan nota');
        }

        $stok = $config->prepare('UPDATE barang SET stok = stok - ? WHERE id_barang = ? AND stok >= ?');
        $detail = $config->prepare('INSERT INTO detail_nota (id_barang,id_nota,jumlah,total) VALUES(?,?,?,?)');
        foreach($cart as $isi){
            $jumlah = (int)$isi['jumlah'];
            if(!$stok->execute(array($jumlah, $isi['id_barang'], $jumlah))){
                throw new Exception('Gagal memotong stok');
            }
            if($stok->rowCount() !== 1){
                throw new Exception('Stok '.$isi['nama_barang'].' tidak cukup');
            }
            if(!$detail->execute(array($isi['id_barang'], $id_nota, $jumlah, $isi['total']))){
                throw new Exception('Gagal menyimpan detail nota');
            }
        }

        $config->commit();
        $hasil['success'] = true;
        $hasil['message'] = 'Belanjaan Berhasil Di Bayar !';
        $hasil['id_nota'] = $id_nota;
    }catch(Exception $e){
        if($config->inTransaction()){
            $config->rollBack();
        }
        $pesan = $e->getMessage();
        error_log($pesan);
        $hasil['message'] = (strpos($pesan, 'Stok ') === 0)
            ? $pesan
            : 'Transaksi gagal, silakan coba lagi.';
    }

    $release = $config->prepare('SELECT RELEASE_LOCK(?)');
    $release->execute(array($nama_lock));

    return $hasil;
}
