<div class="card mt-3">
            <div class="card-header bg-dark text-white">
                DATA ANGGOTA
            </div>
            <table class="table table-bordered table-striped">
                <tr>
                      <th>No</th>
                      <th>Nama Anggota</th>
                      <th>Judul Buku</th>
                      <th>Tgl Pinjam</th>
                      <th>Tgl Kembali</th>
                      <th>Status</th>
                      <th>Aksi</th>
                    </tr>
                  <tbody>
                    <?php
                      $no = 1;
                      $qPeminjaman = mysqli_query($koneksi, "SELECT p.*, a.nm_anggota, b.judul_buku 
                                                             FROM peminjaman p
                                                             JOIN anggota a ON p.id_anggota = a.id_anggota
                                                             JOIN buku b ON p.id_buku = b.id_buku
                                                             ORDER BY p.id_pinjam DESC");
                      while($p = mysqli_fetch_array($qPeminjaman)):
                    ?>
                    
                    <tr>
                      <td><?=$no++?></td>
                      <td><?=$p['nm_anggota']?></td>
                      <td><?=$p['judul_buku']?></td>
                      <td><?=$p['tgl_pinjam']?></td>
                      <td><?=$p['tgl_kembali']?></td>
                      <td>
                        <?php if($p['status'] == 'Dipinjam'): ?>
                          <span class="badge bg-warning">Dipinjam</span>
                        <?php else: ?>
                          <span class="badge bg-success">Dikembalikan</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if($p['status'] == 'Dipinjam'): ?>
                          <a href="peminjaman.php?kembali=<?=$p['id_pinjam']?>&buku=<?=$p['id_buku']?>" class="btn btn-sm btn-info" onclick="return confirm('Proses pengembalian buku?')">Set Dikembalikan</a>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <?php endwhile; ?>
            </table>
        </div>
    </div>

    <script type="text/javascript" src="js/bootstrap.min.js"></script>

    <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-success text-white">Data Transaksi Peminjaman</div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama Anggota</th>
                      <th>Judul Buku</th>
                      <th>Tgl Pinjam</th>
                      <th>Tgl Kembali</th>
                      <th>Status</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $no = 1;
                      $qPeminjaman = mysqli_query($koneksi, "SELECT p.*, a.nm_anggota, b.judul_buku 
                                                             FROM peminjaman p
                                                             JOIN anggota a ON p.id_anggota = a.id_anggota
                                                             JOIN buku b ON p.id_buku = b.id_buku
                                                             ORDER BY p.id_pinjam DESC");
                      while($p = mysqli_fetch_array($qPeminjaman)):
                    ?>
                    
                    <tr>
                      <td><?=$no++?></td>
                      <td><?=$p['nm_anggota']?></td>
                      <td><?=$p['judul_buku']?></td>
                      <td><?=$p['tgl_pinjam']?></td>
                      <td><?=$p['tgl_kembali']?></td>
                      <td>
                        <?php if($p['status'] == 'Dipinjam'): ?>
                          <span class="badge bg-warning">Dipinjam</span>
                        <?php else: ?>
                          <span class="badge bg-success">Dikembalikan</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if($p['status'] == 'Dipinjam'): ?>
                          <a href="peminjaman.php?kembali=<?=$p['id_pinjam']?>&buku=<?=$p['id_buku']?>" class="btn btn-sm btn-info" onclick="return confirm('Proses pengembalian buku?')">Set Dikembalikan</a>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div><div class="row">
        <div class="col-12">
