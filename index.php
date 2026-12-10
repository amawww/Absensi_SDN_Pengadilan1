<?php
require_once __DIR__.'/includes/helpers.php'; require_login(); $pageTitle='Dashboard';
$pdo=db();
$students=(int)$pdo->query("SELECT COUNT(*) FROM students WHERE is_active=1")->fetchColumn();
$classes=(int)$pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
$today=date('Y-m-d');
$st=$pdo->prepare("SELECT status,COUNT(*) total FROM attendances WHERE attendance_date=? GROUP BY status");$st->execute([$today]);$counts=['Hadir'=>0,'Sakit'=>0,'Izin'=>0,'Alpa'=>0];foreach($st as $r)$counts[$r['status']]=(int)$r['total'];
$recent=$pdo->prepare("SELECT a.attendance_date,a.status,s.name student,c.class_name FROM attendances a JOIN students s ON s.id=a.student_id JOIN classes c ON c.id=a.class_id WHERE a.attendance_date=? ORDER BY a.id DESC LIMIT 8");$recent->execute([$today]);
require __DIR__.'/includes/header.php';
?>
<div class="row g-3 mb-4">
<div class="col-6 col-xl-3"><div class="card stat p-3"><div class="text-secondary">Siswa aktif</div><div class="num"><?=$students?></div></div></div>
<div class="col-6 col-xl-3"><div class="card stat p-3"><div class="text-secondary">Jumlah kelas</div><div class="num"><?=$classes?></div></div></div>
<?php foreach($counts as $k=>$v):?><div class="col-6 col-xl-3"><div class="card stat p-3"><div class="text-secondary"><?=e($k)?> hari ini</div><div class="num"><?=$v?></div></div></div><?php endforeach;?>
</div>
<div class="row g-3"><div class="col-lg-8"><div class="card p-3"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Absensi hari ini</h2><span class="text-secondary small"><?=e(date('d-m-Y'))?></span></div><div class="table-responsive"><table class="table"><thead><tr><th>Siswa</th><th>Kelas</th><th>Status</th></tr></thead><tbody><?php foreach($recent as $r):?><tr><td><?=e($r['student'])?></td><td><?=e($r['class_name'])?></td><td><span class="badge text-bg-<?=['Hadir'=>'success','Sakit'=>'warning','Izin'=>'info','Alpa'=>'danger'][$r['status']]?>"><?=e($r['status'])?></span></td></tr><?php endforeach;?><?php if(!$recent->rowCount()):?><tr><td colspan="3" class="text-center text-secondary py-4">Belum ada absensi hari ini.</td></tr><?php endif;?></tbody></table></div></div></div><div class="col-lg-4"><div class="card p-4"><h2 class="h5 fw-bold">Akses cepat</h2><p class="text-secondary small">Pilih pekerjaan yang ingin dilakukan.</p><a class="btn btn-primary mb-2" href="attendance.php">Input absensi</a><a class="btn btn-outline-primary mb-2" href="reports.php">Lihat monitoring</a><?php if(is_admin()):?><a class="btn btn-outline-secondary" href="master.php?type=students">Kelola data siswa</a><?php endif;?></div></div></div>
<?php require __DIR__.'/includes/footer.php';?>
