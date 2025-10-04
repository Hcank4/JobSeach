<?php
require_once __DIR__.'/../includes/db.php';
session_start();
$id = (int)($_GET['id']??0);
$stmt = $conn->prepare("SELECT title,description,requirement,salary,location,created_at FROM jobs WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
if(!$res){header('Location: ../index.php');exit;}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=htmlspecialchars($res['title'])?></title><link rel="stylesheet" href="../css/bootstrap.min.css"><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/job_detail.css"></head><body class="bg-light"><nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4"><div class="container"><a class="navbar-brand" href="../index.php">JobSearch</a></div></nav><div class="container job-detail-container"><div class="job-detail-card"><h2><?=htmlspecialchars($res['title'])?></h2><p class="meta"><i class="bi bi-geo-alt"></i> <?=htmlspecialchars($res['location'])?> | <?=date('d/m/Y',strtotime($res['created_at']))?></p><h5>Mô tả công việc</h5><p><?=nl2br(htmlspecialchars($res['description']))?></p><?php if($res['requirement']):?><h5>Yêu cầu</h5><p><?=nl2br(htmlspecialchars($res['requirement']))?></p><?php endif; if($res['salary']):?><h5>Mức lương</h5><p><?=htmlspecialchars($res['salary'])?></p><?php endif; if(isset($_SESSION['user'])&&$_SESSION['user']['type']==='candidate'):?><a href="apply.php?job_id=<?=$id?>" class="btn btn-success job-detail-apply-btn">Ứng tuyển ngay</a><?php else: ?><p><a href="login.php" class="btn btn-primary job-detail-apply-btn">Đăng nhập để ứng tuyển</a></p><?php endif; ?></div></div><script src="../css/bootstrap.bundle.min.js"></script></body></html>