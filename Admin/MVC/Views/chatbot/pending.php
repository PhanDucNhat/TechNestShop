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
<table class="table table-bordered" id="dataTable" cellspacing="0">
  <thead>
    <tr>
      <th>STT</th>
      <th>Người dùng</th>
      <th>Câu hỏi</th>
      <th>Thời gian</th>
      <th>Tùy chọn</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($data as $row) { ?>
    <tr>
      <td><?= $row['id_tncho'] ?></td>
      <td><?= $row['ten_nguoi_hoi'] ?></td>
      <td><?= htmlspecialchars($row['cauhoi']) ?></td>
      <td><?= $row['tg_hoi'] ?></td>
      <td>
        <form action="?mod=chatbot&act=reply" method="POST" class="mt-2">
          <input type="hidden" name="id_tncho" value="<?= $row['id_tncho'] ?>">
          <input type="hidden" name="id_ndchat" value="<?= $row['id_ndchat'] ?>">
          <textarea name="traloi" class="form-control mb-2" rows="2" placeholder="Nhập phản hồi..."></textarea>
          <label><input type="checkbox" name="add_to_faq"> Thêm vào FAQ</label><br>
          <button type="submit" class="btn btn-success btn-sm mt-1">Gửi phản hồi</button>
        </form>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<script>
  $(document).ready(function() {
    $('#dataTable').DataTable();
  });
  </script>
