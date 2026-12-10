<?php
require_once __DIR__.'/includes/helpers.php'; require_role(['admin']); verify_csrf();
$type=$_GET['type']??'students';
$defs=[
'students'=>['title'=>'Data Siswa','table'=>'students','fields'=>['nis'=>'NIS','name'=>'Nama siswa','class_id'=>'Kelas','gender'=>'Jenis kelamin'],'select'=>'SELECT s.*,c.class_name FROM students s JOIN classes c ON c.id=s.class_id ORDER BY c.class_name,s.name','columns'=>['nis'=>'NIS','name'=>'Nama siswa','class_name'=>'Kelas','gender'=>'JK']],
'classes'=>['title'=>'Data Kelas','table'=>'classes','fields'=>['class_name'=>'Nama kelas','grade'=>'Tingkat'],'select'=>'SELECT * FROM classes ORDER BY grade,class_name','columns'=>['class_name'=>'Nama kelas','grade'=>'Tingkat']],
'teachers'=>['title'=>'Data Guru','table'=>'teachers','fields'=>['employee_no'=>'NIP/NUPTK (opsional)','name'=>'Nama guru'],'select'=>'SELECT * FROM teachers ORDER BY name','columns'=>['employee_no'=>'NIP/NUPTK','name'=>'Nama guru']],
'years'=>['title'=>'Tahun Ajaran','table'=>'academic_years','fields'=>['year_name'=>'Nama tahun ajaran','start_date'=>'Tanggal mulai','end_date'=>'Tanggal selesai'],'select'=>'SELECT * FROM academic_years ORDER BY id DESC','columns'=>['year_name'=>'Tahun ajaran','start_date'=>'Mulai','end_date'=>'Selesai','is_active'=>'Aktif']],
'users'=>['title'=>'Pengguna','table'=>'users','fields'=>['name'=>'Nama','username'=>'Username','role'=>'Peran','password'=>'Password (isi jika ingin mengubah)'],'select'=>'SELECT id,name,username,role,is_active FROM users ORDER BY name','columns'=>['name'=>'Nama','username'=>'Username','role'=>'Peran','is_active'=>'Aktif']]
];
if(!isset($defs[$type])){http_response_code(404);exit('Menu tidak ditemukan');}
$d=$defs[$type]; $pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0);
 try{
  if(isset($_POST['delete'])){
   if($type==='users' && $id===(int)current_user()['id']) throw new RuntimeException('Akun yang sedang digunakan tidak dapat dinonaktifkan.');
   $s=$pdo->prepare("UPDATE {$d['table']} SET is_active=0 WHERE id=?");$s->execute([$id]);flash('success','Data berhasil dinonaktifkan.');
  }else{
   $v=[];
   foreach($d['fields'] as $key=>$label){$v[$key]=trim($_POST[$key]??'');}
   if($type==='students' && ($v['nis']===''||$v['name']===''||$v['class_id']==='')) throw new RuntimeException('NIS, nama, dan kelas wajib diisi.');
   if($type==='classes' && $v['class_name']==='') throw new RuntimeException('Nama kelas wajib diisi.');
   if($type==='teachers' && $v['name']==='') throw new RuntimeException('Nama guru wajib diisi.');
   if($type==='users' && ($v['name']===''||$v['username']==='')) throw new RuntimeException('Nama dan username wajib diisi.');
   if($type==='users' && !$id && strlen($v['password'])<8) throw new RuntimeException('Password pengguna minimal 8 karakter.');
   if($type==='students') $v['gender']=$v['gender']?:null;
   if($type==='years') $v['is_active']=isset($_POST['is_active'])?1:0;
   if($type==='users'){
    $base=['name'=>$v['name'],'username'=>$v['username'],'role'=>$v['role']];
    if($v['password']!=='') $base['password_hash']=password_hash($v['password'],PASSWORD_DEFAULT);
    $v=$base;
   }
   if($id){
    $sets=[];$vals=[];foreach($v as $k=>$val){$sets[]="$k=?";$vals[]=$val;}$vals[]=$id;
    $s=$pdo->prepare("UPDATE {$d['table']} SET ".implode(',',$sets)." WHERE id=?");$s->execute($vals);
   }else{
    $keys=array_keys($v);$s=$pdo->prepare("INSERT INTO {$d['table']} (".implode(',',$keys).") VALUES (".implode(',',array_fill(0,count($keys),'?')).")");$s->execute(array_values($v));
   }
   if($type==='years' && !empty($v['is_active'])) $pdo->prepare("UPDATE academic_years SET is_active=0 WHERE id<>?")->execute([$id?:$pdo->lastInsertId()]);
   log_activity('Mengubah data '.$type);flash('success','Data berhasil disimpan.');
  }
 }catch(Throwable $ex){flash('danger',$ex instanceof PDOException?'Data gagal disimpan. Periksa data ganda atau relasi.':$ex->getMessage());}
 redirect('master.php?type='.$type);
}
$rows=$pdo->query($d['select'])->fetchAll();$pageTitle=$d['title'];require __DIR__.'/includes/header.php';
?>
<div class="row g-3"><div class="col-lg-4"><div class="card p-3"><h2 class="h5 fw-bold">Tambah data</h2><form method="post"><?=csrf_field()?>
<?php foreach($d['fields'] as $key=>$label):?><div class="mb-3"><label class="form-label"><?=e($label)?></label>
<?php if($key==='class_id'):?><select class="form-select" name="class_id" required><option value="">Pilih kelas</option><?php foreach($pdo->query('SELECT id,class_name FROM classes ORDER BY class_name') as $c):?><option value="<?=$c['id']?>"><?=e($c['class_name'])?></option><?php endforeach;?></select>
<?php elseif($key==='gender'):?><select class="form-select" name="gender"><option value="">Tidak ditentukan</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
<?php elseif($key==='role'):?><select class="form-select" name="role"><option value="teacher">Guru/Wali Kelas</option><option value="admin">Admin</option></select>
<?php elseif($key==='password'):?><input class="form-control" type="password" name="password" minlength="8" placeholder="Minimal 8 karakter">
<?php elseif(str_contains($key,'date')):?><input class="form-control" type="date" name="<?=e($key)?>" required>
<?php else:?><input class="form-control" name="<?=e($key)?>" <?=in_array($key,['nis','name','class_name','year_name','start_date','end_date'])?'required':''?>>
<?php endif;?></div><?php endforeach;?>
<?php if($type==='years'):?><div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" id="active"><label for="active" class="form-check-label">Jadikan tahun ajaran aktif</label></div><?php endif;?>
<button class="btn btn-primary w-100">Simpan data</button></form></div></div>
<div class="col-lg-8"><div class="card p-3"><div class="d-flex justify-content-between mb-3"><h2 class="h5 fw-bold mb-0">Daftar <?=$d['title']?></h2><span class="badge text-bg-secondary"><?=count($rows)?> data</span></div><div class="table-responsive"><table class="table table-hover"><thead><tr><?php foreach($d['columns'] as $label):?><th><?=e($label)?></th><?php endforeach;?><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><?php foreach($d['columns'] as $key=>$label):?><td><?=e($key==='is_active'?($r[$key]?'Ya':'Tidak'):($r[$key]??''))?></td><?php endforeach;?><td><form method="post" onsubmit="return confirm('Nonaktifkan data ini?')"><?=csrf_field()?><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-outline-danger" name="delete" value="1">Nonaktifkan</button></form></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="<?=count($d['columns'])+1?>" class="text-center text-secondary">Belum ada data.</td></tr><?php endif;?></tbody></table></div><div class="small text-secondary">Catatan: versi awal menyediakan penambahan dan penonaktifan data. Fitur ubah data melalui form edit dapat ditambahkan pada iterasi berikutnya.</div></div></div></div>
<?php require __DIR__.'/includes/footer.php';?>
