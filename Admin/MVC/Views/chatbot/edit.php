<?php if (isset($_COOKIE['msg'])) { ?>
    <div class="alert alert-success">
        <strong>Thông báo</strong> <?= $_COOKIE['msg'] ?>
    </div>
<?php } ?>
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
    <h3>Chỉnh sửa dữ liệu chatbot</h3>
    <form action="?mod=chatbot&act=update" method="POST" role="form" enctype="multipart/form-data">
        <input type="hidden" name="id_faq" value="<?= $data['id_faq'] ?>">
        <div class="form-group"></div>
        <label for="">Câu hỏi</label>
        <input type="text" class="form-control" id="" placeholder="" name="cauhoi" value="<?= $data['cauhoi'] ?>">
        </div>
        <div class="form-group">
            <label for="">Câu trả lời</label>
            <input type="text" class="form-control" id="" placeholder="" name="traloi" value="<?= $data['traloi'] ?>">
        </div>
        <div class="form-group">
            <label for="">Từ khóa</label>
            <input type="text" class="form-control" id="" placeholder="" name="tukhoa" value="<?= $data['tukhoa'] ?>">
        </div>       
        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
</table>