<?php if (isset($_SESSION['isLogin_Admin']) && $_SESSION['isLogin_Admin'] == true) { ?>
  <a href="?mod=chatbot&act=add" type="button" class="btn btn-primary">Thêm mới</a>
  <a href="?mod=chatbot&act=pending" type="button" class="btn btn-warning">Tin nhắn chờ</a>
  <a href="?mod=chatbot&act=history" type="button" class="btn btn-danger">Lịch sử chat</a>
<?php } ?>

<?php if (isset($_COOKIE['msg'])) { ?>
  <div class="alert alert-success">
    <strong>Thông báo:</strong> <?= $_COOKIE['msg'] ?>
  </div>
<?php } ?>

<hr>

<?php if (isset($users)) { ?>
<table class="table table-bordered" id="dataTable" cellspacing="0">
  <thead>
    <tr>
      <th>STT</th>
      <th>Người dùng</th>
      <th>Email</th>
      <th>Ngày tạo</th>
      <th>Tùy chọn</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u) { ?>
    <tr>
      <td><?= $u['id_ndchat'] ?></td>
      <td><?= $u['ten'] ?></td>
      <td><?= $u['email'] ?></td>
      <td><?= $u['ngay_tao'] ?></td>
      <td><a href="?mod=chatbot&act=history&id_ndchat=<?= $u['id_ndchat'] ?>" class="btn btn-info btn-sm">Xem</a></td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<?php } ?>

<?php if (isset($messages)) { ?>
<a href="?mod=chatbot&act=history" class="btn btn-secondary mb-3">← Quay lại danh sách</a>
<div class="chat-box" style="border:1px solid #ccc; padding:15px;">
  <?php foreach ($messages as $m) { ?>
    <div style="margin-bottom:10px;">
      <strong><?= $m['nguoi_gui'] ?>:</strong>
      <span><?= htmlspecialchars($m['noidung']) ?></span><br>
      <small><em><?= $m['thoigian'] ?></em></small>
    </div>
  <?php } ?>
</div>
<?php } ?>

<script>
  $(document).ready(function() {
    if ($('#dataTable').length) {
      $('#dataTable').DataTable();
    }
  });
</script>
