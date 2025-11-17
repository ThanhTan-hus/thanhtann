<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sơ đồ ghế - <?= esc($phong['TenPhong']) ?></title>
<style>
  body { font-family: Arial; background: #111; color: #fff; text-align: center; padding: 40px; }
  .man-hinh { background: #00ffff33; padding: 8px; margin: 15px auto; width: 250px; border-radius: 6px; }
  .so-do { display: flex; flex-wrap: wrap; justify-content: center; max-width: 600px; margin: 20px auto; }
  .ghe { width: 45px; height: 45px; border-radius: 50%; margin: 6px; border: none; font-weight: bold; cursor: pointer; }
  .trong { background: #00ffff; color: #000; }
  .dat { background: red; color: white; cursor: not-allowed; }
</style>
</head>
<body>

<h1>🎟 Sơ đồ ghế - <?= esc($phong['TenPhong']) ?></h1>
<div class="man-hinh">Màn hình</div>

<div class="so-do">
  <?php foreach ($dsGhe as $g): ?>
    <?php $daDat = in_array($g['MaGhe'], $gheDaDat); ?>
    <button 
      class="ghe <?= $daDat ? 'dat' : 'trong' ?>" 
      data-maghe="<?= $g['MaGhe'] ?>" 
      data-map="<?= $g['MaPhong'] ?>"
      <?= $daDat ? 'disabled' : '' ?>>
      <?= esc($g['Hang'] . $g['SoGhe']) ?>
    </button>
  <?php endforeach; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
  $('.ghe.trong').click(function(){
    const btn = $(this);
    $.post('<?= base_url("ve/them") ?>', {
      MaGhe: btn.data('maghe'),
      MaPhong: btn.data('map'),
      GiaVe: 75000
    }, function(res){
      if(res.status === 'success'){
        btn.removeClass('trong').addClass('dat').prop('disabled', true);
      } else {
        alert(res.msg);
      }
    }, 'json');
  });

  // hủy vé (nếu cần click lại lần nữa)
  $('.ghe.dat').dblclick(function(){
    const btn = $(this);
    $.post('<?= base_url("ve/xoa") ?>', { MaGhe: btn.data('maghe') }, function(res){
      if(res.status === 'success'){
        btn.removeClass('dat').addClass('trong').prop('disabled', false);
      }
    }, 'json');
  });
});
</script>
</body>
</html>
