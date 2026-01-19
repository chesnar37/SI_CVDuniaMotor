<?php
// --- PENGATURAN KONEKSI DATABASE ---
$servername = "localhost"; // Ganti jika perlu
$username = "root";      // Ganti dengan username database Anda
$password = "";          // Ganti dengan password database Anda
$dbname = "duniamotor";  // Nama database Anda

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Inisialisasi variabel
$service_data = null;
$pekerjaan_list = [];
$sukucadang_list = [];

// --- [PERUBAHAN 1] Mengambil dan memvalidasi ID Service dari URL ---
if (empty(trim($_GET['id_service']))) {
    die("Error: ID Service tidak valid atau tidak disediakan.");
}
$id_service = trim($_GET['id_service']);


// --- QUERY UTAMA UNTUK MENGAMBIL DATA SERVICE ---
$sql_main = "
    SELECT
        s.no_urut, s.tanggal_service, s.KM, s.kondisi_smh, s.keluhan_konsumen,
        s.analisis_serviceadvisor, s.saran_mekanik, s.pit_express, s.statuspart_bekas, s.konfirmasi,
        k.no_polisi, k.no_mesin, k.no_rangka, k.tipe, k.tahun, k.status_asaldealer,
        pml.nama_pemilik, pml.alamat_pemilik, pml.no_telppemilik, pml.email_pemilik, pml.sosmed,
        pmb.nama_pembawa, pmb.alamat_pembawa, pmb.no_telppembawa, pmb.hub_pembawadan_pemilik,
        mek.nama_pegawai AS nama_mekanik,
        sa.nama_pegawai AS nama_service_advisor
    FROM service AS s
    LEFT JOIN kendaraan AS k ON s.no_polisi = k.no_polisi
    LEFT JOIN pemilik AS pml ON k.id_pemilik = pml.id_pemilik
    LEFT JOIN pembawa AS pmb ON s.id_pembawa = pmb.id_pembawa
    LEFT JOIN pegawai AS mek ON s.mekanik = mek.id_pegawai
    LEFT JOIN pegawai AS sa ON s.serviceadvisor = sa.id_pegawai
    WHERE s.id_service = ?
";

$stmt_main = $conn->prepare($sql_main);
// --- [PERUBAHAN 2] Mengubah 'i' menjadi 's' ---
$stmt_main->bind_param("s", $id_service);
$stmt_main->execute();
$result_main = $stmt_main->get_result();

if ($result_main->num_rows > 0) {
    $service_data = $result_main->fetch_assoc();
} else {
    die("Data service dengan ID " . htmlspecialchars($id_service) . " tidak ditemukan.");
}
$stmt_main->close();

// --- QUERY UNTUK PEKERJAAN (JASA) ---
$sql_pekerjaan = "
    SELECT i.nama_item, ds.estimasi_biaya
    FROM detailservice ds
    JOIN item i ON ds.noserial = i.noserial
    WHERE ds.id_service = ? AND i.jenis = 'Jasa'
";
$stmt_pekerjaan = $conn->prepare($sql_pekerjaan);
// --- [PERUBAHAN 2] Mengubah 'i' menjadi 's' ---
$stmt_pekerjaan->bind_param("s", $id_service);
$stmt_pekerjaan->execute();
$pekerjaan_list = $stmt_pekerjaan->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_pekerjaan->close();

// --- QUERY UNTUK SUKU CADANG (PART) ---
$sql_sukucadang = "
    SELECT i.nama_item, ds.estimasi_biaya
    FROM detailservice ds
    JOIN item i ON ds.noserial = i.noserial
    WHERE ds.id_service = ? AND i.jenis = 'Part'
";
$stmt_sukucadang = $conn->prepare($sql_sukucadang);
// --- [PERUBAHAN 2] Mengubah 'i' menjadi 's' ---
$stmt_sukucadang->bind_param("s", $id_service);
$stmt_sukucadang->execute();
$sukucadang_list = $stmt_sukucadang->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_sukucadang->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Form Service Advisor - AHASS Dunia Motor</title>
<style>
  /* Reset & basics */
  *, *::before, *::after {
    box-sizing: border-box;
  }
  body {
    margin: 0;
    padding: 16px;
    font-family: 'Poppins', sans-serif;
    background: #fff;
    color: #000;
    font-size: 12px;
    line-height: 1.3;
  }
  h1, h2, h3, h4, h5, h6 {
    margin: 0;
    font-weight: 700;
  }

  /* Container max width for large desktop */
  .container {
    max-width: 1200px;
    margin: 0 auto;
  }

  /* Table style for form layout */
  table {
    border-collapse: collapse;
    width: 100%;
    table-layout: fixed;
    border: 1.5px solid #000;
  }
  .no-border {
    border: none !important;
  }

  /* Border for td and th */
  td, th {
    border: 1.5px solid #000;
    padding: 4px 6px;
    vertical-align: top;
    word-wrap: break-word;
  }
  
  /* Header and logos area */
  .header-table {
    border: none;
    margin-bottom: 8px;
  }
  .header-table td {
    border: none;
    padding: 4px;
    vertical-align: middle;
  }
  .header-left img,
  .header-right img {
    max-height: 50px;
    display: block;
  }
  .header-center {
    text-align: center;
    font-size: 14px;
    font-weight: 900;
    line-height: 1.4;
    padding: 4px;
  }
  .header-center p {
    margin: 2px 0;
  }
  .header-center .booking-service {
    font-size: 18px;
    margin-top: 4px;
  }

  /* Form title */
  .form-title {
    font-weight: 900;
    text-align: center;
    font-size: 14px;
    margin-bottom: 8px;
  }

  /* Smaller table inside bigger cells - nested */
  .nested-table {
    width: 100%;
    border-collapse: collapse;
  }
  .nested-table td, .nested-table th {
    border: 1px solid #000;
    padding: 2px 4px;
    font-size: 11px;
  }

  /* Section headings */
  .section-header {
    font-weight: 700;
    font-size: 12px;
    background: #fff;
    padding-left: 4px;
  }

  /* Smaller fonts and italic for footnotes */
  .footnote {
    font-size: 9px;
    font-style: italic;
    margin-top: 6px;
  }

  /* Col widths consistent with original form */
  .col-15p { width: 15%; }
  .col-20p { width: 20%; }
  .col-10p { width: 10%; }
  .col-8p { width: 8%; }
  .col-7p { width: 7%; }
  .col-5p { width: 5%; }
  .col-30p { width: 30%; }
  .col-40p { width: 40%; }

  /* Alignments for labels and data */
  .label {
    font-weight: 600;
    padding-right: 4px;
    white-space: nowrap;
  }
  .input-data {
    border-bottom: 1.2px dotted #000;
    min-height: 18px;
    font-family: monospace, monospace;
    letter-spacing: 1.2px;
    white-space: pre-wrap;
  }

  /* Checkbox container */
  .checkbox-container {
    position: relative;
    display: inline-block;
    width: 18px;
    height: 18px;
    border: 1.5px solid #000;
    margin: 0 4px 0 4px;
    vertical-align: middle;
    cursor: pointer;
  }
  .checkbox-container.checked::after {
    content: '\2713';
    position: absolute;
    top: 0;
    left: 3px;
    font-size: 16px;
    color: #000;
  }

  /* For hand written like input example: just styled spans with monospace */

  /* Section: Kondisi Awal SMH fuel gauge */
  .fuel-gauge-container {
    border: 1.5px solid #000;
    display: flex;
    width: 100%;
    height: 60px;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    position: relative;
  }
  .fuel-gauge-icons {
    display: flex;
    justify-content: space-between;
    width: 90%;
    font-size: 14px;
    font-weight: 700;
  }
  .fuel-gauge-text {
    font-weight: 700;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
  }
  .fuel-gauge-needle {
    position: absolute;
    bottom: 10px;
    left: calc(50% - 3px);
    width: 6px;
    height: 10px;
    background: #000;
    clip-path: polygon(50% 0, 100% 100%, 0 100%);
  }
  .fuel-meter-line {
    border-top: 1.5px solid #000;
    width: 90%;
    margin-top: 4px;
  }
  .fuel-meter-icons {
    display: flex;
    justify-content: space-between;
    margin-top: 2px;
    font-weight: 700;
  }
  .fuel-meter-icons span {
    font-size: 11px;
    letter-spacing: 2px;
  }

  /* Handwritten style for sample input text */
  .handwritten {
    font-family: 'Lucida Handwriting', cursive, monospace;
    letter-spacing: 1.5px;
    font-size: 12px;
    line-height: 1.2;
  }

  /* Service pekerjaan lines */
  .pekerjaan-list {
    list-style-type: decimal;
    padding-left: 18px;
    margin: 0;
    font-size: 11px;
  }
  .pekerjaan-list li {
    margin-bottom: 4px;
  }
  .pekerjaan-list li .marked-circle {
    display: inline-block;
    border: 1.5px solid #000;
    border-radius: 50%;
    width: 14px;
    height: 14px;
    line-height: 14px;
    text-align: center;
    font-size: 11px;
    margin-left: 4px;
    vertical-align: middle;
    font-weight: 700;
  }

  /* Table for sparepart suggestions */
  .sparepart-table {
    border-collapse: collapse;
    width: 100%;
  }
  .sparepart-table th, .sparepart-table td {
    border: 1.5px solid #000;
    padding: 4px 6px;
    font-size: 11px;
    vertical-align: middle;
  }
  .sparepart-table .col-km, .sparepart-table .col-spare {
    width: 40%;
  }
  .sparepart-table .col-ganti {
    width: 20%;
    text-align: center;
  }

  /* Signature boxes */
  .signature-box {
    border: 1.5px solid #000;
    width: 100%;
    height: 50px;
    position: relative;
    margin: 2px 0;
  }
  .signature-label {
    font-size: 9px;
    font-weight: 700;
    position: absolute;
    top: -12px;
    left: 2px;
    background: #fff;
    padding: 0 3px;
    color: #000;
  }

  /* Final signature line and label container */
  .mechanic-signature {
    border: 1.5px solid #000;
    height: 60px;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    vertical-align: middle;
    position: relative;
  }
  .mechanic-name {
    font-family: 'Lucida Handwriting', cursive, monospace;
    margin-top: 8px;
    font-size: 14px;
  }

  /* Section headers span full width */
  .full-width-header {
    font-weight: 700;
    border: 1.5px solid #000;
    padding: 6px 8px;
    font-size: 13px;
  }

  /* Small footer text */
  .footer-text {
    font-size: 9px;
    margin-top: 8px;
    font-style: italic;
  }

  /* Layout spacing */
  .mb-10 { margin-bottom: 10px; }
  .mb-16 { margin-bottom: 16px; }

  /* Responsive layout */
  @media (max-width: 767px) {
    body {
      font-size: 10px;
      padding: 8px;
    }
    .header-left img,
    .header-right img {
      max-height: 40px;
    }
  }
</style>
</head>
<body>
  <div class="container" role="main" aria-label="Form Service Advisor AHASS Dunia Motor">

    <table class="header-table" aria-hidden="true">
      <tr>
        <td class="header-left" style="width: 80px;">
          <img
            src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/c27439d8-7f50-41cf-b3e6-d7e38a9d8c2e.png"
            alt="Logo Honda berwarna hitam putih"
            width="80" height="50"
            onerror="this.style.display='none'"
          />
        </td>
        <td class="header-center" style="width: calc(100% - 160px);">
          <p><strong>AHASS 17010 - DUNIA MOTOR</strong></p>
          <p>Alamat : Jl. Raya Jati Kubang Perum Sinar Kompas Utama</p>
          <p>Tambun - Bekasi Telp : 021 8952 1895</p>
          <p class="booking-service"><strong>BOOKING SERVICE : 0899 8084 198</strong></p>
        </td>
        <td class="header-right" style="width: 80px; text-align: right;">
          <img
            src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/ae9f6620-a032-4f30-bafb-882faf3a203f.png"
            alt="Logo AHASS Jaminan Kualitas Servis berwarna hitam putih"
            width="80" height="50"
            onerror="this.style.display='none'"
          />
        </td>
      </tr>
    </table>

    <h1 class="form-title" aria-label="Judul Form Service Advisor">FORM SERVICE ADVISOR</h1>

    <table aria-label="Form Service Advisor data motor dan pembawa">
      <tr>
        <td class="col-30p" style="padding:4px;">
          <table class="nested-table" aria-label="Data Motor">
            <tr><th colspan="3" class="section-header">Data Motor</th></tr>
            <tr>
              <td class="label col-20p">No. Urut</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['no_urut'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">Tanggal Servis</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars(date('d-m-Y', strtotime($service_data['tanggal_service'] ?? ''))) ?></td>
            </tr>
            <tr>
              <td class="label">No. Mesin</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['no_mesin'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">No. Rangka</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['no_rangka'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">No. Polisi</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['no_polisi'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">Type</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['tipe'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">Tahun</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['tahun'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">KM</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['KM'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">*E-mail</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['email_pemilik'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">*Sosmed</td>
              <td colspan="2" class="input-data handwritten"><?= htmlspecialchars($service_data['sosmed'] ?? '') ?></td>
            </tr>
          </table>
        </td>

        <td class="col-40p" style="padding:4px;">
          <table class="nested-table" aria-label="Data Pembawa">
            <tr><th colspan="4" class="section-header">Data Pembawa</th></tr>
            <tr>
              <td class="label col-15p">Nama</td>
              <td class="input-data handwritten" colspan="3"><?= htmlspecialchars($service_data['nama_pembawa'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">Alamat</td>
              <td class="input-data handwritten" colspan="3"><?= htmlspecialchars($service_data['alamat_pembawa'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">Kel / Kec</td>
              <td class="input-data handwritten" colspan="3"></td>
            </tr>
            <tr>
              <td class="label">No. Telp/Hp</td>
              <td class="input-data handwritten" colspan="3"><?= htmlspecialchars($service_data['no_telppembawa'] ?? '') ?></td>
            </tr>
            <tr><th colspan="4" class="section-header">Data Pemilik</th></tr>
            <tr>
              <td class="label">Nama</td>
              <td class="input-data handwritten" colspan="3"><?= htmlspecialchars($service_data['nama_pemilik'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">Alamat</td>
              <td class="input-data handwritten" colspan="3"><?= htmlspecialchars($service_data['alamat_pemilik'] ?? '') ?></td>
            </tr>
            <tr>
              <td class="label">Kel / Kec</td>
              <td class="input-data handwritten" colspan="3"></td>
            </tr>
            <tr>
              <td class="label">No. Telp/Hp</td>
              <td class="input-data handwritten" colspan="3"><?= htmlspecialchars($service_data['no_telppemilik'] ?? '') ?></td>
            </tr>
          </table>
        </td>

        <td class="col-30p" style="padding:4px;">
          <table class="nested-table" aria-label="Pilihan Service">
            <tr>
              <th colspan="4" class="section-header" style="font-size:13px;">Dari Dealer Sendiri</th>
            </tr>
            <tr>
              <td colspan="3" style="font-size:11px;">Ya</td>
              <td aria-label="Checkbox Ya" class="checkbox-container <?= ($service_data['status_asaldealer'] ?? '') == 'Ya' ? 'checked' : '' ?>"></td>
            </tr>
            <tr>
              <td colspan="3" style="font-size:11px;">Tidak</td>
              <td aria-label="Checkbox Tidak" class="checkbox-container <?= ($service_data['status_asaldealer'] ?? '') == 'Tidak' ? 'checked' : '' ?>"></td>
            </tr>
            <tr>
              <th colspan="4" class="section-header" style="font-size:13px;">Hubungan Pembawa &amp; Pemilik</th>
            </tr>
            <tr>
              <td colspan="4" style="font-size:11px; min-height: 40px;"><?= htmlspecialchars($service_data['hub_pembawadan_pemilik'] ?? '') ?></td>
            </tr>
            <tr>
              <th colspan="4" class="section-header" style="font-size:13px;">Always Honda</th>
            </tr>
            <tr>
              <td colspan="3" style="font-size:11px;">Ya</td>
              <td aria-label="Checkbox Ya 2" class="checkbox-container"></td>
            </tr>
            <tr>
              <td colspan="3" style="font-size:11px;">Tidak</td>
              <td aria-label="Checkbox Tidak 2" class="checkbox-container"></td>
            </tr>
            <tr>
              <th colspan="4" class="section-header" style="font-size:13px;">Alasan Ke AHASS</th>
            </tr>
            <tr>
              <td colspan="4" style="font-size:11px; line-height: 1.2;">
                <?= htmlspecialchars($service_data['alasan_keahas'] ?? '') ?>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td class="col-30p" style="padding:4px; vertical-align: top;">
          <table class="nested-table" aria-label="Kondisi Awal SMH">
            <tr>
              <th colspan="2" class="section-header">Kondisi Awal SMH</th>
            </tr>
            <tr>
              <td rowspan="3" style="padding:8px; width: 40%;">
                <div class="fuel-gauge-container" aria-label="Tampilan indikator bahan bakar">
                  <div class="fuel-gauge-icons">
                    <span>E</span>
                    <span>F</span>
                  </div>
                  <div class="fuel-gauge-text">Fuel</div>
                  <div class="fuel-gauge-needle"></div>
                  <div class="fuel-meter-line"></div>
                  <div class="fuel-meter-icons">
                    <span>|</span><span>|</span><span>|</span><span>|</span><span>|</span><span>|</span><span>|</span><span>|</span>
                  </div>
                </div>
                <div class="footnote">Catatan Lain :</div>
              </td>
              <td style="padding:4px; vertical-align: top; font-size:11px;"><?= htmlspecialchars($service_data['kondisi_smh'] ?? '') ?></td>
            </tr>
          </table>
        </td>
        <td class="col-40p" style="padding:4px; vertical-align: top;">
            <table class="nested-table pekerjaan-table" aria-label="Pekerjaan">
                <tr>
                    <th colspan="2" class="section-header">Pekerjaan</th>
                </tr>
                <?php for ($i = 0; $i < 6; $i++): ?>
                    <tr>
                        <td style="font-size:11px;"><?= htmlspecialchars($pekerjaan_list[$i]['nama_item'] ?? '') ?></td>
                        <td class="input-data" style="width:45%; border:none; font-family: monospace; text-align:right;">
                            <?= isset($pekerjaan_list[$i]['estimasi_biaya']) ? 'Rp ' . number_format($pekerjaan_list[$i]['estimasi_biaya'], 0, ',', '.') : '' ?>
                        </td>
                    </tr>
                <?php endfor; ?>
            </table>
        </td>

        <td class="col-30p" style="padding:4px; vertical-align: top;">
          <table class="nested-table" aria-label="Estimasi Biaya">
            <tr><th colspan="2" class="section-header">Estimasi Biaya</th></tr>
             <?php 
                $total_estimasi = 0;
                for ($i = 0; $i < 6; $i++): 
                $biaya_pekerjaan = $pekerjaan_list[$i]['estimasi_biaya'] ?? 0;
                $total_estimasi += $biaya_pekerjaan;
            ?>
                <tr>
                    <td style="font-size:11px; font-family: monospace;">
                        <?= $biaya_pekerjaan > 0 ? 'Rp ' . number_format($biaya_pekerjaan, 0, ',', '.') : '&nbsp;' ?>
                    </td>
                    <td></td>
                </tr>
            <?php endfor; ?>
          </table>
        </td>
      </tr>

      <tr>
            <td class="col-30p" style="padding:4px;">
                <table class="nested-table">
                    <tr><th class="section-header" colspan="2">Suku Cadang</th></tr>
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <tr>
                            <td style="width:10%;"><?= $i + 1 ?>.</td>
                            <td style="border-bottom:1.2px dotted #000;"><?= htmlspecialchars($sukucadang_list[$i]['nama_item'] ?? '') ?></td>
                        </tr>
                    <?php endfor; ?>
                </table>
            </td>
            <td class="col-40p" style="padding:4px;">
                <table class="nested-table">
                    <tr><th class="section-header" colspan="2">Estimasi Harga</th></tr>
                    <?php 
                        for ($i = 0; $i < 5; $i++): 
                        $biaya_suku_cadang = $sukucadang_list[$i]['estimasi_biaya'] ?? 0;
                        $total_estimasi += $biaya_suku_cadang;
                    ?>
                        <tr>
                            <td style="width:20px;">Rp</td>
                            <td style="border-bottom:1.2px dotted #000; text-align:right;">
                                <?= $biaya_suku_cadang > 0 ? number_format($biaya_suku_cadang, 0, ',', '.') : '' ?>
                            </td>
                        </tr>
                    <?php endfor; ?>
                </table>
            </td>
        <td class="col-30p" style="padding:4px;">
          <table class="nested-table sparepart-table" aria-label="Saran Ganti Sparepart">
             <tr><th colspan="3" class="section-header" style="font-size:13px;">PIT Express : 
                Ya <span class="checkbox-container <?= ($service_data['pit_express'] ?? '') == 'Ya' ? 'checked' : '' ?>"></span> 
                Tidak <span class="checkbox-container <?= ($service_data['pit_express'] ?? '') == 'Tidak' ? 'checked' : '' ?>"></span></th>
            </tr>
            <tr><td style="width:18%;">Ganti (KM)</td><td style="width:40%;">Sparepart</td><td style="width:40%;">Saran Ganti Spartpart Periode</td></tr>
            <tr><td class="col-ganti">8.000</td><td class="col-spare">Busi</td><td> </td></tr>
            <tr><td class="col-ganti">8.000</td><td class="col-spare">Oli Transmisi</td><td> </td></tr>
            <tr><td class="col-ganti">24.000</td><td class="col-spare">Ban Depan</td><td> </td></tr>
            <tr><td class="col-ganti">24.000</td><td class="col-spare">Ban Belakang</td><td> </td></tr>
            <tr><td class="col-ganti">24.000</td><td class="col-spare">Rantai</td><td> </td></tr>
            <tr><td class="col-ganti">24.000</td><td class="col-spare">Drive Belt</td><td> </td></tr>
            <tr><td class="col-ganti">12.000</td><td class="col-spare">Coolant</td><td> </td></tr>
            <tr><td class="col-ganti">24.000</td><td class="col-spare">Kampas Rem</td><td> </td></tr>
            <tr><td class="col-ganti">16.000</td><td class="col-spare">Filter Udara</td><td> </td></tr>
            <tr><td class="col-ganti">24.000</td><td class="col-spare">Aki</td><td> </td></tr>
            <tr><td colspan="3" style="border-top:1.5px solid #000;">
              <label style="font-size:11px;">Lampu Depan</label>
              <span class="checkbox-container" style="margin-left: 8px;"></span>
              <label style="font-size:11px; margin-left:12px;">Lampu Belakang</label>
              <span class="checkbox-container" style="margin-left: 8px;"></span>
            </td></tr>
          </table>
        </td>
      </tr>

      <tr>
        <td colspan="3" style="padding:4px;">
          <table class="nested-table" aria-label="Keluhan Konsumen">
            <tr><th class="full-width-header">Keluhan Konsumen</th></tr>
            <tr><td style="height: 50px;"><?= htmlspecialchars($service_data['keluhan_konsumen'] ?? '') ?></td></tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="padding:4px;">
          <table class="nested-table" aria-label="Analisa Service Advisor">
            <tr><th class="full-width-header">Analisa Service Advisor</th></tr>
            <tr><td style="height: 50px;"><?= htmlspecialchars($service_data['analisis_serviceadvisor'] ?? '') ?></td></tr>
          </table>
        </td>
      </tr>

      <tr>
        <td colspan="3" style="padding:4px;">
          <p style="font-size:10px; font-style: italic;">
            *Apabila ada tambahan <strong>PEKERJAAN / PERGANTIAN PART</strong> diluar daftar diatas maka : 
          </p>
          <table class="nested-table" style="width: 100%;">
            <tr>
              <td style="width: 1%;">
                <span class="checkbox-container <?= ($service_data['konfirmasi'] ?? '') == 'Konfirmasi' ? 'checked' : '' ?>"></span>
              </td>
              <td>Konfirmasi dulu / telp ke ..................................</td>
              <td style="width: 1%;">
                <span class="checkbox-container <?= ($service_data['konfirmasi'] ?? '') == 'Langsung' ? 'checked' : '' ?>"></span>
              </td>
              <td>Langsung dikerjakan</td>
            </tr>
            <tr>
              <td colspan="4" style="font-size: 11px;">
                Part Bekas dibawa konsumen : 
                Ya <span class="checkbox-container <?= ($service_data['statuspart_bekas'] ?? '') == 'Ya' ? 'checked' : '' ?>"></span> 
                Tidak <span class="checkbox-container <?= ($service_data['statuspart_bekas'] ?? '') == 'Tidak' ? 'checked' : '' ?>"></span>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td colspan="3" style="padding:4px;">
          <table class="nested-table" style="width: 100%;">
            <tr>
              <th colspan="5" class="section-header">Estimasi Pekerjaan Selesai</th>
            </tr>
            <tr>
              <td style="width: 15%; font-size: 11px; text-align:center;">Pukul</td>
              <td style="width: 20%; font-size: 11px; text-align:center;">Konsumen Ttd</td>
              <td style="width: 30%; font-size: 11px; text-align:center;">Service Advisor Ttd</td>
              <td style="width: 25%; font-size: 11px; text-align:center;">Tambahan Pekerjaan</td>
              <td style="width: 10%; font-size: 11px; text-align:center;">OK</td>
            </tr>
            <tr>
              <td style="height: 50px;">&nbsp;</td>
              <td class="handwritten" style="text-align:center;"></td>
              <td class="handwritten" style="text-align:center; vertical-align:middle;"><?= htmlspecialchars($service_data['nama_service_advisor'] ?? '') ?></td>
              <td class="handwritten" style="text-align:center;"></td>
              <td>&nbsp;</td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td colspan="3" style="padding:4px;">
          <table class="nested-table" style="width: 100%;">
            <tr><th colspan="2" class="section-header">Penyerahan Motor Oleh SA</th></tr>
            <tr>
              <td style="width: 50%; height: 50px; text-align: center; vertical-align:middle;" class="handwritten"><?= htmlspecialchars($service_data['nama_service_advisor'] ?? '') ?></td>
              <td style="width: 50%; height: 50px; text-align: center;" class="handwritten"></td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td colspan="2" style="padding:4px;">
          <table class="nested-table" style="width: 100%;">
            <tr><th class="section-header">Saran Mekanik</th></tr>
            <tr><td style="height: 60px; text-align:left; vertical-align:top;"><?= htmlspecialchars($service_data['saran_mekanik'] ?? '') ?></td></tr>
            <tr><td style="text-align:center; font-weight: 700; font-size: 11px;"><?= htmlspecialchars($service_data['nama_mekanik'] ?? '') ?><br>Nama Mekanik</td></tr>
          </table>
        </td>
        <td style="padding:4px;">
          <table class="nested-table" style="width: 100%;">
            <tr><th class="section-header">Estimasi Waktu</th></tr>
            <tr><td style="min-height: 60px;">Pendaftaran : ....................................</td></tr>
            <tr><td>Dikerjakan : ....................................</td></tr>
            <tr><td>Selesai : ....................................</td></tr>
          </table>
        </td>
      </tr>

      <tr>
        <td colspan="3" class="footer-text">
          <p>Garansi :</p>
          <ol style="padding-left:16px; margin-top: 2px; margin-bottom:0;">
            <li>500 Km / 1 Minggu untuk Servis Reguler</li>
            <li>1.000 Km / 1 Bulan untuk Bongkar Mesin Reguler</li>
          </ol>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>