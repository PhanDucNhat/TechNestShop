<?php if (isset($_COOKIE['msg'])) { ?>
    <div class="alert alert-success">
        <strong>Thông báo</strong> <?= $_COOKIE['msg'] ?>
    </div>
<?php } ?>
<table class="table table-bordered" id="dataTable">
    <h3>Thêm dữ liệu cho chatbot</h3>
    <?php if (isset($_COOKIE['msg'])) { ?>
        <div class="alert alert-warning">
            <strong>Thông báo</strong> <?= $_COOKIE['msg'] ?>
        </div>
    <?php } ?>
    <form action="?mod=chatbot&act=store" method="POST" role="form" enctype="multipart/form-data">
        <div class="form-group">
            <label for="">Câu hỏi</label>
            <input type="text" class="form-control" id="" placeholder="" name="cauhoi">
        </div>
        <div class="form-group">
            <label for="">Trả lời</label>
            <input type="text" class="form-control" id="" placeholder="" name="traloi">
        </div>
        <div class="form-group">
            <label for="">Từ khóa</label>
            <input type="text" class="form-control" id="" placeholder="" name="tukhoa">
        </div>
        <button type="submit" class="btn btn-primary">Thêm</button>
    </form>
</table>