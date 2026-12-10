<?php
require_once __DIR__.'/includes/helpers.php'; require_role(['admin','teacher']); $pdo=db();
$month=$_GET['month']??date('Y-m');$classId=(int)($_GET['class_id']??0);$studentId=(int)($_GET['student_id']??0);
$classes=$pdo->query('SELECT id,class_name FROM classes ORDER BY class_name')->fetchAll();
$students=$pdo->query('SELECT id,name FROM students WHERE is_active=1 ORDER BY name')->fetchAll();
$sql="SELECT a.attendance_date,s.nis,s.name student,c.class_name,a.status,a.note FROM attendances a JOIN students s ON s.id=a.student_id JOIN classes c ON c.id=a.class_id WHERE DATE_FORMAT(a.attendance_date,'%Y-%m')=?";
$args=[$month];if($classId){$sql.=' AND a.class_id=?';$args[]=$classId;}if($studentId){$sql.=' AND a.student_id=?';$args[]=$studentId;}$sql.=' ORDER BY a.attendance_date DESC,c.class_name,s.name';
$st=$pdo->prepare($sql);$st->execute($args);$rows=$st->fetchAll();
$summary=['Hadir'=>0,'Sakit'=>0,'Izin'=>0,'Alpa'=>0];foreach($rows as $r)$summary[$r['status']]++;
if(($_GET['export']??'')==='csv'){
 header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="laporan-absensi-'.$month.'.csv"');
 $o=fopen('php://output','w');fwrite($o,"\xEF\xBB\xBF");fputcsv($o,['Tanggal','NIS','Nama','Kelas','Status','Keterangan']);foreach($rows as $r)fputcsv($o,[$r['attendance_date'],$r['nis'],$r['student'],$r['class_name'],$r['status'],$r['note']]);fclose($o);exit;
}
$pageTitle='Monitoring & Laporan';require __DIR__.'/includes/header.php';
?>
<div class="card p-3 mb-3"><form class="row g-3 align-items-end"><div class="col-md-3"><label class="form-label">Bulan</label><input type="month" class="form-control" name="month" value="<?=e($month)?>"></div><div class="col-md-3"><label class="form-label">Kelas</label><select class="form-select" name="class_id"><option value="0">Semua kelas</option><?php foreach($classes as $c):?><option value="<?=$c['id']?>" <?=$classId===$c['id']?'selected':''?>><?=e($c['class_name'])?></option><?php endforeach;?></select></div><div class="col-md-3"><label class="form-label">Siswa</label><select class="form-select" name="student_id"><option value="0">Semua siswa</option><?php foreach($students as $s):?><option value="<?=$s['id']?>" <?=$studentId===$s['id']?'selected':''?>><?=e($s['name'])?></option><?php endforeach;?></select></div><div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a class="btn btn-outline-success" href="?<?=e(http_build_query(['month'=>$month,'class_id'=>$classId,'student_id'=>$studentId,'export'=>'csv']))?>">CSV</a></div></form></div>
<div class="row g-3 mb-3"><?php foreach($summary as $k=>$v):?><div class="col-6 col-xl-3"><div class="card stat p-3"><div class="text-secondary"><?=e($k)?></div><div class="num"><?=$v?></div></div></div><?php endforeach;?></div>
<div class="card p-3"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Rincian kehadiran</h2><button class="btn btn-outline-secondary btn-sm" onclick="window.print()">Cetak</button></div><div class="table-responsive"><table class="table"><thead><tr><th>Tanggal</th><th>NIS</th><th>Nama siswa</th><th>Kelas</th><th>Status</th><th>Keterangan</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['attendance_date'])?></td><td><?=e($r['nis'])?></td><td><?=e($r['student'])?></td><td><?=e($r['class_name'])?></td><td><?=e($r['status'])?></td><td><?=e($r['note'])?></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data untuk filter ini.</td></tr><?php endif;?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
