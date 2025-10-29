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
      <th>Câu hỏi</th>
      <th>Câu trả lời</th>
      <th>Từ khóa</th>
      <th>Ngày tạo</th>
      <th>Ngày sửa</th>
      <th>Tùy chọn</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($data as $row) { ?>
      <tr>
        <td><?= $row['id_faq'] ?></td>
        <td style="text-align: left;"><?= $row['cauhoi'] ?></td>
        <td style="text-align: left;"><?= $row['traloi'] ?></td>
        <td><?= $row['tukhoa'] ?></td>
        <td><?= $row['ngay_tao'] ?></td>
        <td><?= $row['ngay_sua'] ?></td>
        <td>
          <a href="?mod=chatbot&act=edit&id=<?= $row['id_faq'] ?>" class="btn btn-warning">Sửa</a>
          <a href="?mod=chatbot&act=delete&id=<?= $row['id_faq'] ?>" onclick="return confirm('Bạn có chắc muốn xóa?');" class="btn btn-danger">Xóa</a>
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
