<?php
require_once __DIR__.'/includes/helpers.php'; require_role(['admin','teacher']); verify_csrf(); $pdo=db();
$classes=$pdo->query('SELECT id,class_name FROM classes ORDER BY class_name')->fetchAll();
$classId=(int)($_GET['class_id']??$_POST['class_id']??0);$date=$_GET['date']??$_POST['date']??date('Y-m-d');
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save'])){
 $year=active_year(); if(!$year){flash('warning','Atur tahun ajaran aktif terlebih dahulu.');redirect('attendance.php');}
 try{
  $pdo->beginTransaction();
  $s=$pdo->prepare('SELECT id FROM students WHERE class_id=? AND is_active=1');$s->execute([$classId]);$ids=$s->fetchAll(PDO::FETCH_COLUMN);
  $save=$pdo->prepare("INSERT INTO attendances(student_id,class_id,academic_year_id,attendance_date,status,note,recorded_by) VALUES(?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status),note=VALUES(note),recorded_by=VALUES(recorded_by)");
  foreach($ids as $sid){$status=$_POST['status'][$sid]??'Hadir';if(!in_array($status,['Hadir','Sakit','Izin','Alpa'],true))$status='Hadir';$note=trim($_POST['note'][$sid]??'');$save->execute([$sid,$classId,$year['id'],$date,$status,$note,current_user()['id']]);}
  $pdo->commit();log_activity('Menyimpan absensi kelas '.$classId.' tanggal '.$date);flash('success','Absensi berhasil disimpan.');redirect('attendance.php?class_id='.$classId.'&date='.$date);
 }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();flash('danger','Absensi gagal disimpan: '.$ex->getMessage());redirect('attendance.php');}
}
$students=[];$existing=[];
if($classId){$s=$pdo->prepare('SELECT * FROM students WHERE class_id=? AND is_active=1 ORDER BY name');$s->execute([$classId]);$students=$s->fetchAll();$s=$pdo->prepare('SELECT student_id,status,note FROM attendances WHERE class_id=? AND attendance_date=?');$s->execute([$classId,$date]);foreach($s as $r)$existing[$r['student_id']]=$r;}
$pageTitle='Input Absensi Harian';require __DIR__.'/includes/header.php';
?>
<div class="card p-3 mb-3"><form class="row g-3 align-items-end" method="get"><div class="col-md-5"><label class="form-label">Kelas</label><select class="form-select" name="class_id" required><option value="">Pilih kelas</option><?php foreach($classes as $c):?><option value="<?=$c['id']?>" <?=$classId===$c['id']?'selected':''?>><?=e($c['class_name'])?></option><?php endforeach;?></select></div><div class="col-md-4"><label class="form-label">Tanggal</label><input class="form-control" type="date" name="date" value="<?=e($date)?>" required></div><div class="col-md-3"><button class="btn btn-primary w-100">Tampilkan siswa</button></div></form></div>
<?php if($classId):?><form method="post" class="card p-3"><?=csrf_field()?><input type="hidden" name="class_id" value="<?=$classId?>"><input type="hidden" name="date" value="<?=e($date)?>"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Daftar siswa · <?=count($students)?> siswa</h2><button class="btn btn-primary" name="save" value="1">Simpan absensi</button></div><div class="table-responsive"><table class="table"><thead><tr><th>No.</th><th>NIS</th><th>Nama siswa</th><th>Status kehadiran</th><th>Keterangan</th></tr></thead><tbody><?php foreach($students as $i=>$s):$old=$existing[$s['id']]??[];?><tr><td><?=$i+1?></td><td><?=e($s['nis'])?></td><td><?=e($s['name'])?></td><td><select class="form-select" name="status[<?=$s['id']?>]"><?php foreach(['Hadir','Sakit','Izin','Alpa'] as $status):?><option <?= (($old['status'] ?? 'Hadir') === $status) ? 'selected' : '' ?> value="<?=e($status)?>"><?=e($status)?></option><?php endforeach;?></select></td><td><input class="form-control" name="note[<?=$s['id']?>]" value="<?=e($old['note']??'')?>"></td></tr><?php endforeach;?><?php if(!$students):?><tr><td colspan="5" class="text-center">Belum ada siswa aktif di kelas ini. Tambahkan data siswa terlebih dahulu.</td></tr><?php endif;?></tbody></table></div></form><?php endif;?>
<?php require __DIR__.'/includes/footer.php';?>
