<?php
// PROJECT_ROOT/Admin/Views/cho/index.php
// $rows từ controller
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - Câu hỏi chờ</title></head><body>
<h2>Danh sách câu hỏi chờ</h2>
<?php if($rows && $rows->num_rows>0): ?>
  <?php while($r = $rows->fetch_assoc()): ?>
    <div style="border:1px solid #ddd;padding:8px;margin:8px 0;">
      <p><b>Phiên:</b> <?=htmlspecialchars($r['ten'])?> - <?=htmlspecialchars($r['email'])?></p>
      <p><b>Câu hỏi:</b><br><?=nl2br(htmlspecialchars($r['cauhoi']))?></p>
      <form method="post" action="?action=reply">
        <input type="hidden" name="id_tncho" value="<?= $r['id_tncho'] ?>">
        <textarea name="answer" rows="4" style="width:100%" required placeholder="Nhập câu trả lời..."></textarea><br>
        <button type="submit">Gửi trả lời</button>
      </form>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p>Không có câu hỏi chờ.</p>
<?php endif; ?>
</body></html>
