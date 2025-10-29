<h4>Lịch sử chat chi tiết</h4>
<div style="max-height: 500px; overflow-y: auto; background: #f9f9f9; padding: 10px; border-radius: 5px;">
  <?php foreach ($data as $msg) { ?>
    <div style="margin-bottom: 10px;">
      <?php if ($msg['nguoi_gui'] == 'user') { ?>
        <div style="text-align: left;">
          <strong>Người dùng:</strong>
          <div style="background: #e9ecef; display: inline-block; padding: 8px 12px; border-radius: 10px;">
            <?= htmlspecialchars($msg['noidung']) ?>
          </div>
        </div>
      <?php } elseif ($msg['nguoi_gui'] == 'bot') { ?>
        <div style="text-align: left;">
          <strong>Bot:</strong>
          <div style="background: #cfe2ff; display: inline-block; padding: 8px 12px; border-radius: 10px;">
            <?= htmlspecialchars($msg['noidung']) ?>
          </div>
        </div>
      <?php } else { ?>
        <div style="text-align: right;">
          <div style="background: #d1e7dd; display: inline-block; padding: 8px 12px; border-radius: 10px;">
            <?= htmlspecialchars($msg['noidung']) ?>
          </div>
          <small><strong>Admin</strong></small>
        </div>
      <?php } ?>
    </div>
  <?php } ?>
</div>

<a href="?mod=chatbot&act=history" class="btn btn-secondary mt-3">Quay lại</a>
