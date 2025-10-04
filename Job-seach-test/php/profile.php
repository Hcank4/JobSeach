<?php
// php/profile.php
session_start();
if (empty($_SESSION['user']) || $_SESSION['user']['type'] !== 'candidate') {
  header('Location: login.php');
  exit;
}
$userId = $_SESSION['user']['id'];
require_once __DIR__ . '/../includes/db.php';

// Lấy profile
$stmt = $conn->prepare("SELECT * FROM profiles WHERE user_id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

// Xử lý POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $full_name = $_POST['full_name'] ?? '';
  $phone     = $_POST['phone']     ?? '';
  $dest      = $profile['cv_path'] ?? null;

  // Upload CV
  if (!empty($_FILES['cv']['name'])) {
    $ext     = pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION);
    $allowed = ['pdf','doc','docx'];
    if (in_array(strtolower($ext), $allowed)) {
      $newName = $userId . '_' . time() . '.' . $ext;
      $dest    = '../uploads/cv/' . $newName;
      move_uploaded_file($_FILES['cv']['tmp_name'], $dest);
    }
  }

  if ($profile) {
    $sql = "UPDATE profiles
              SET full_name=?, phone=?, cv_path=COALESCE(?,cv_path)
            WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssi', $full_name, $phone, $dest, $userId);
  } else {
    $sql = "INSERT INTO profiles (user_id,full_name,phone,cv_path)
            VALUES (?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('isss', $userId, $full_name, $phone, $dest);
  }
  $stmt->execute();

  // Xóa cũ
  $conn->query("DELETE FROM experiences WHERE user_id=$userId");
  $conn->query("DELETE FROM education    WHERE user_id=$userId");
  $conn->query("DELETE FROM skills       WHERE user_id=$userId");

  // Thêm mới Experiences
  if (!empty($_POST['exp_company'])) {
    foreach ($_POST['exp_company'] as $i => $company) {
      $stmt = $conn->prepare("
        INSERT INTO experiences
          (user_id,company,position,start_date,end_date,description)
        VALUES (?,?,?,?,?,?)");
      $stmt->bind_param(
        'isssss',
        $userId,
        $company,
        $_POST['exp_position'][$i],
        $_POST['exp_start'][$i],
        $_POST['exp_end'][$i],
        $_POST['exp_desc'][$i]
      );
      $stmt->execute();
    }
  }

  // Thêm mới Education
  if (!empty($_POST['edu_inst'])) {
    foreach ($_POST['edu_inst'] as $i => $inst) {
      $stmt = $conn->prepare("
        INSERT INTO education
          (user_id,institution,degree,start_date,end_date,description)
        VALUES (?,?,?,?,?,?)");
      $stmt->bind_param(
        'isssss',
        $userId,
        $inst,
        $_POST['edu_degree'][$i],
        $_POST['edu_start'][$i],
        $_POST['edu_end'][$i],
        $_POST['edu_desc'][$i]
      );
      $stmt->execute();
    }
  }

  // Thêm mới Skills
  if (!empty($_POST['skills'])) {
    foreach ($_POST['skills'] as $skill) {
      $stmt = $conn->prepare("INSERT INTO skills (user_id,skill) VALUES (?,?)");
      $stmt->bind_param('is', $userId, $skill);
      $stmt->execute();
    }
  }

  header('Location: profile.php?success=1');
  exit;
}

// Load hiện tại
$expList   = $conn->query("SELECT * FROM experiences WHERE user_id=$userId")
                 ->fetch_all(MYSQLI_ASSOC);
$eduList   = $conn->query("SELECT * FROM education    WHERE user_id=$userId")
                 ->fetch_all(MYSQLI_ASSOC);
$skillList = $conn->query("SELECT * FROM skills       WHERE user_id=$userId")
                 ->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Hồ sơ cá nhân</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2>Hồ sơ cá nhân</h2>
    <?php if (!empty($_GET['success'])): ?>
      <div class="alert alert-success">Lưu hồ sơ thành công!</div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <!-- Personal -->
      <div class="mb-4">
        <label class="form-label">Họ và tên</label>
        <input name="full_name"
               value="<?=htmlspecialchars($profile['full_name'] ?? '')?>"
               class="form-control w-25" 
               required>
      </div>
      <div class="mb-4">
        <label class="form-label">Số điện thoại</label>
        <input name="phone"
               value="<?=htmlspecialchars($profile['phone'] ?? '')?>"
               class="form-control w-25" 
               required>
      </div>
      <div class="mb-4">
        <label class="form-label">Ảnh đại diện</label>
        <?php if (!empty($profile['avatar_path'])): ?>
          <div class="mb-2">
              <img src="<?=htmlspecialchars($profile['avatar_path'])?>"
                    alt="Ảnh đại diện" 
                    class="img-thumbnail"
                    style="max-width:150px; max-height:150px;">
      </div>
  <?php endif; ?>
  <input type="file" name="avatar" 
         class="form-control w-25" 
         accept="image/*">
</div>

      <div class="mb-4">
        <label class="form-label w-25">CV (PDF/DOC/DOCX)</label>
        <input type="file" name="cv" class="form-control w-25" accept=".pdf,.doc,.docx">
        <?php if (!empty($profile['cv_path'])): ?>
          <small class="text-success">
            <a href="<?=htmlspecialchars($profile['cv_path'])?>" target="_blank">
              <i class="bi bi-file-earmark-text"></i> Xem CV
            </a>
          </small>
        <?php endif; ?>
      </div>

      <!-- Experiences -->
      <h4>Kinh nghiệm làm việc</h4>
      <div id="exp-container">
        <?php foreach ($expList as $exp): ?>
          <div class="row mb-3 exp-item">
            <div class="col"><input name="exp_company[]" value="<?=htmlspecialchars($exp['company'])?>" class="form-control" placeholder="Công ty"></div>
            <div class="col"><input name="exp_position[]" value="<?=htmlspecialchars($exp['position'])?>" class="form-control" placeholder="Vị trí"></div>
            <div class="col"><input name="exp_start[]"  type="date"  value="<?=$exp['start_date']?>" class="form-control"></div>
            <div class="col"><input name="exp_end[]"    type="date"  value="<?=$exp['end_date']?>"   class="form-control"></div>
            <div class="col-10"><textarea name="exp_desc[]" class="form-control" placeholder="Mô tả"><?=htmlspecialchars($exp['description'])?></textarea></div>
            <div class="col-2 text-center"><span class="remove-btn fs-3">&times;</span></div>
          </div>
        <?php endforeach; ?>
      </div>
      <button type="button" id="add-exp" class="btn btn-outline-primary mb-4">
        + Thêm Kinh nghiệm
      </button>

      <!-- Education -->
      <h4>Học vấn</h4>
      <div id="edu-container">
        <?php foreach ($eduList as $edu): ?>
          <div class="row mb-3 edu-item">
            <div class="col"><input name="edu_inst[]"    value="<?=htmlspecialchars($edu['institution'])?>" class="form-control" placeholder="Trường"></div>
            <div class="col"><input name="edu_degree[]"  value="<?=htmlspecialchars($edu['degree'])?>"     class="form-control" placeholder="Bằng cấp"></div>
            <div class="col"><input name="edu_start[]"   type="date"  value="<?=$edu['start_date']?>" class="form-control"></div>
            <div class="col"><input name="edu_end[]"     type="date"  value="<?=$edu['end_date']?>"   class="form-control"></div>
            <div class="col-10"><textarea name="edu_desc[]" class="form-control" placeholder="Mô tả"><?=htmlspecialchars($edu['description'])?></textarea></div>
            <div class="col-2 text-center"><span class="remove-btn fs-3">&times;</span></div>
          </div>
        <?php endforeach; ?>
      </div>
      <button type="button" id="add-edu" class="btn btn-outline-primary mb-4">
        + Thêm Học vấn
      </button>

      <!-- Skills -->
      <h4>Kỹ năng</h4>
      <div class="mb-3">
        <input id="skill-input" class="form-control w-25" placeholder="Nhập kỹ năng và Enter">
      </div>
      <div id="skill-list" class="mb-4">
        <?php foreach ($skillList as $s): ?>
          <span class="badge bg-secondary me-1"><?=htmlspecialchars($s['skill'])?></span>
          <input type="hidden" name="skills[]" value="<?=htmlspecialchars($s['skill'])?>">
        <?php endforeach; ?>
      </div>

      <button type="submit" class="btn btn-success">Lưu hồ sơ</button>
    </form>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // Tạo hàng mới
    function newExpRow(){ return `
      <div class="row mb-3 exp-item">
        <div class="col"><input name="exp_company[]" class="form-control" placeholder="Công ty"></div>
        <div class="col"><input name="exp_position[]" class="form-control" placeholder="Vị trí"></div>
        <div class="col"><input name="exp_start[]" type="date" class="form-control"></div>
        <div class="col"><input name="exp_end[]"   type="date" class="form-control"></div>
        <div class="col-10"><textarea name="exp_desc[]" class="form-control" placeholder="Mô tả"></textarea></div>
        <div class="col-2 text-center"><span class="remove-btn fs-3">&times;</span></div>
      </div>`;}
    function newEduRow(){ return `
      <div class="row mb-3 edu-item">
        <div class="col"><input name="edu_inst[]" class="form-control" placeholder="Trường"></div>
        <div class="col"><input name="edu_degree[]" class="form-control" placeholder="Bằng cấp"></div>
        <div class="col"><input name="edu_start[]" type="date" class="form-control"></div>
        <div class="col"><input name="edu_end[]"   type="date" class="form-control"></div>
        <div class="col-10"><textarea name="edu_desc[]" class="form-control" placeholder="Mô tả"></textarea></div>
        <div class="col-2 text-center"><span class="remove-btn fs-3">&times;</span></div>
      </div>`;}

    // Thêm / xóa rows
    document.getElementById('add-exp').onclick = ()=>{
      document.getElementById('exp-container').insertAdjacentHTML('beforeend', newExpRow());
    };
    document.getElementById('add-edu').onclick = ()=>{
      document.getElementById('edu-container').insertAdjacentHTML('beforeend', newEduRow());
    };
    document.addEventListener('click', e=>{
      if (e.target.matches('.remove-btn')) e.target.closest('.row').remove();
    });

    // Tags skills
    const skillInput = document.getElementById('skill-input'),
          skillList  = document.getElementById('skill-list');
    skillInput.addEventListener('keypress', e=>{
      if (e.key==='Enter' && skillInput.value.trim()) {
        e.preventDefault();
        const v = skillInput.value.trim();
        skillList.insertAdjacentHTML('beforeend', `
          <span class="badge bg-secondary me-1">${v}</span>
          <input type="hidden" name="skills[]" value="${v}">
        `);
        skillInput.value='';
      }
    });
  });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
