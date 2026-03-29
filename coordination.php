<?php
session_start();
include 'koneksi.php';

// 1. Deteksi variabel koneksi otomatis
$db = isset($conn) ? $conn : (isset($koneksi) ? $koneksi : null);
if (!$db) { die("Koneksi gagal: Cek file koneksi.php Anda."); }

if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$unit_session = $_SESSION['nama'] ?? $_SESSION['nama_lengkap'] ?? 'User';
$allowed_folders = ['Inbox','Sent','Draft','Trash'];
$folder = isset($_GET['folder']) && in_array($_GET['folder'], $allowed_folders) ? $_GET['folder'] : 'Inbox';

// 2. Query Daftar User untuk Modal Compose
$stmt = mysqli_prepare($db, "SELECT nama_lengkap FROM users WHERE nama_lengkap != ? ORDER BY nama_lengkap ASC");
mysqli_stmt_bind_param($stmt, 's', $unit_session);
mysqli_stmt_execute($stmt);
$query_users = mysqli_stmt_get_result($stmt);

// 3. Logika Filter Folder
if ($folder == 'Inbox') {
    $stmt = mysqli_prepare($db, "SELECT * FROM live_coordination WHERE unit_tujuan = ? AND status_folder = 'Sent' ORDER BY waktu_input DESC");
    mysqli_stmt_bind_param($stmt, 's', $unit_session);
} elseif ($folder == 'Sent') {
    $stmt = mysqli_prepare($db, "SELECT * FROM live_coordination WHERE unit_asal = ? AND status_folder = 'Sent' ORDER BY waktu_input DESC");
    mysqli_stmt_bind_param($stmt, 's', $unit_session);
} elseif ($folder == 'Draft') {
    $stmt = mysqli_prepare($db, "SELECT * FROM live_coordination WHERE unit_asal = ? AND status_folder = 'Draft' ORDER BY waktu_input DESC");
    mysqli_stmt_bind_param($stmt, 's', $unit_session);
} elseif ($folder == 'Trash') {
    $stmt = mysqli_prepare($db, "SELECT * FROM live_coordination WHERE (unit_asal = ? OR unit_tujuan = ?) AND status_folder = 'Trash' ORDER BY waktu_input DESC");
    mysqli_stmt_bind_param($stmt, 'ss', $unit_session, $unit_session);
} else {
    $stmt = mysqli_prepare($db, "SELECT * FROM live_coordination WHERE unit_tujuan = ? AND status_folder = 'Sent' ORDER BY waktu_input DESC");
    mysqli_stmt_bind_param($stmt, 's', $unit_session);
}

mysqli_stmt_execute($stmt);
$query_pesan = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Coordination Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .list-group-item.active { background-color: #0d6efd !important; border-color: #0d6efd !important; }
        .date-divider { background: #f8f9fa; font-weight: bold; font-size: 0.8rem; color: #6c757d; }
    </style>
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <button class="btn btn-primary w-100 mb-3" data-bs-toggle="modal" data-bs-target="#modalCompose">New Message</button>
            <div class="list-group shadow-sm">
                <a href="?folder=Inbox" class="list-group-item list-group-item-action <?php echo ($folder=='Inbox'?'active':''); ?>"><i class="fa fa-inbox me-2"></i> Inbox</a>
                <a href="?folder=Sent" class="list-group-item list-group-item-action <?php echo ($folder=='Sent'?'active':''); ?>"><i class="fa fa-paper-plane me-2"></i> Sent</a>
                <a href="?folder=Draft" class="list-group-item list-group-item-action <?php echo ($folder=='Draft'?'active':''); ?>"><i class="fa fa-file me-2"></i> Draft</a>
                <a href="?folder=Trash" class="list-group-item list-group-item-action <?php echo ($folder=='Trash'?'active':''); ?>"><i class="fa fa-trash me-2"></i> Trash</a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold text-primary"><?php echo $folder; ?></div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th><?php echo ($folder=='Sent'?'To':'From'); ?></th>
                                <th>Subject</th>
                                <th>Attachment</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($query_pesan) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($query_pesan)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($folder=='Sent'?$row['unit_tujuan']:$row['unit_asal']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['subject_callsign']); ?></td>
                                    <td>
                                        <?php if(!empty($row['attachment'])): ?>
                                            <a href="uploads/<?php echo $row['attachment']; ?>" target="_blank" class="badge bg-secondary text-decoration-none"><i class="fa fa-paperclip"></i> View</a>
                                        <?php else: echo "-"; endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <?php if($folder != 'Trash'): ?>
                                                <a href="proses_aksi.php?action=trash&id=<?php echo $row['id_coord']; ?>&current_folder=<?php echo $folder; ?>" 
                                                   class="btn btn-sm btn-outline-danger" onclick="return confirm('Pindahkan ke sampah?')">
                                                   <i class="fa fa-trash"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="proses_aksi.php?action=restore&id=<?php echo $row['id_coord']; ?>" class="btn btn-sm btn-outline-success"><i class="fa fa-undo"></i></a>
                                                <a href="proses_aksi.php?action=delete&id=<?php echo $row['id_coord']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen?')"><i class="fa fa-times"></i></a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted small">Folder is empty.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCompose" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" action="proses_kirim.php" method="POST" enctype="multipart/form-data">
      <div class="modal-header"><h5>New Coordination</h5></div>
      <div class="modal-body">
          <input type="hidden" name="unit_asal" value="<?php echo $unit_session; ?>">
          <div class="mb-3">
              <label>To:</label>
              <select name="unit_tujuan" class="form-select" required>
                  <?php mysqli_data_seek($query_users, 0); while($u = mysqli_fetch_assoc($query_users)): ?>
                      <option value="<?php echo $u['nama_lengkap']; ?>"><?php echo $u['nama_lengkap']; ?></option>
                  <?php endwhile; ?>
              </select>
          </div>
          <div class="mb-3">
              <label>Subject:</label>
              <input type="text" name="subject_callsign" class="form-control" required>
          </div>
          <div class="mb-3">
              <label>Message:</label>
              <textarea name="isi_pesan" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-3">
              <label>Attachment (Max 2MB):</label>
              <input type="file" name="attachment" class="form-control" accept=".jpg,.png,.pdf">
          </div>
      </div>
      <div class="modal-footer">
          <button name="simpan_draft" class="btn btn-warning">Save Draft</button>
          <button name="kirim" class="btn btn-primary">Send</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>