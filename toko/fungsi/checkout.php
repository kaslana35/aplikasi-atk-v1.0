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

    // Validasi input bayar: harus bilangan bulat dan tidak negatif
    if(!integer_valid($bayar)){
        return array(
            'success' => false,
            'message' => 'Nominal bayar tidak valid.',
            'total' => $total,
            'bayar' => 0,
            'kembali' => -$total,
            'id_nota' => ''
        );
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

        // R-10 lanjutan: gabungkan quantity per barang agar baris keranjang ganda tidak
        // mengecek stok secara terpisah (yang bisa lolos tapi gagal saat potongan berurutan).
        $agregat = array();
        foreach($cart as $isi){
            $id_barang = $isi['id_barang'];
            if(!isset($agregat[$id_barang])){
                $agregat[$id_barang] = array('nama' => $isi['nama_barang'], 'jumlah' => 0);
            }
            $agregat[$id_barang]['jumlah'] += (int)$isi['jumlah'];
        }

        $cek_stok = $config->prepare('SELECT stok FROM barang WHERE id_barang = ?');
        foreach($agregat as $id_barang => $item){
            $cek_stok->execute(array($id_barang));
            $tersedia = (int)$cek_stok->fetchColumn();
            if($tersedia < $item['jumlah']){
                throw new Exception('Stok '.$item['nama'].' tidak cukup (diminta '.$item['jumlah'].', tersedia '.$tersedia.')');
            }
        }

        $potong = $config->prepare('UPDATE barang SET stok = stok - ? WHERE id_barang = ? AND stok >= ?');
        foreach($agregat as $id_barang => $item){
            if(!$potong->execute(array($item['jumlah'], $id_barang, $item['jumlah']))){
                throw new Exception('Gagal memotong stok');
            }
            if($potong->rowCount() !== 1){
                throw new Exception('Stok '.$item['nama'].' tidak cukup (diminta '.$item['jumlah'].')');
            }
        }

        $detail = $config->prepare('INSERT INTO detail_nota (id_barang,id_nota,jumlah,total) VALUES(?,?,?,?)');
        foreach($cart as $isi){
            if(!$detail->execute(array($isi['id_barang'], $id_nota, $isi['jumlah'], $isi['total']))){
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
