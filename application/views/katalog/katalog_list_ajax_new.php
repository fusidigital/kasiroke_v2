<style type="text/css">
.card-container{
padding: 10px;
padding-top: 0;
}
.card-product{
  box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
  transition: all 0.3s cubic-bezier(.25,.8,.25,1);
margin: 10px;
height: 432px;
}

.card-product:hover{
    box-shadow: 0 14px 28px rgba(0,0,0,0.25), 0 10px 10px rgba(0,0,0,0.22);
}

@media screen and (max-width: 600px) {
  .card-product{
    box-shadow: 0 1px 5px -2px #000;
    margin: 10px;
    height: auto;
    }
}
.card-product:after {
content: "";
display: table;
clear: both;
visibility: hidden; }
.card-product .price-new, .card-product .price {
margin-right: 5px; font-size: 16px; font-weight: bold; }
.card-product .price-old {
color: #999; }
.card-product .qty{
font-size: 14px;
}
.card-product .img-wrap {
border-radius: 3px 3px 0 0;
overflow: hidden;
position: relative;
text-align: center; }
.card-product .img-wrap img {
max-height: 100%;
width: 100%;
object-fit: cover; }

.card-product .info-wrap {
overflow: hidden;
padding: 15px;
border-top: 1px solid #eee; }
.card-product .action-wrap {
padding-top: 4px;
margin-top: 4px; }
.card-product .bottom-wrap {
padding: 15px;
border-top: 1px solid #eee; }
.card-product .title {
margin-top: 0; }
.card-product .title.big {
font-size: 18px }
.card-product .price-wrap{
margin: 0;
}
.card-product .title.text-dots.pdnm{
    height: 26px;
}
</style>

<div class="row card-container">
<?php foreach ($data as $row): ?>
<div class="col-md-4">
    <figure class="card card-product">
        <div class="img-wrap"> 
            <img class="foto" src="<?php echo ($row->foto==''?site_url('assets/images/no_photo_produk.png'):
            (file_exists($row->foto)?$row->foto:site_url('assets/images/no_photo_produk.png')) ) ?>">
        </div>
        <figcaption class="info-wrap">
            <h6 class="title text-dots big">
                <a href="<?php echo site_url('produk?q='.$row->PdANo) ?>" target="_blank" class="pdano"><?php echo $row->PdANo ?></a>
                <a href="<?php echo site_url('merek?q='.$row->MrANo) ?>" target="_blank" class="merk pull-right"><?php echo $row->MrNm ?></a>
            </h6>
            <h6 class="title text-dots pdnm"><a href="#"><?php echo $row->PdNm ?></a></h6>
            <div class="action-wrap">
                <div class="price-wrap h5">
                    <button type="button" class="btn btn-primary btn-sm pull-right btnadd"> Add </button>
                    <span class="price-new hrg">Rp <?php echo rp($row->harga) ?></span>
                    <?php if ($row->harga_pl>$row->harga): ?>
                    <del class="price-old"><?php echo rp($row->harga_pl) ?></del>
                    <?php endif ?>
                    <br><span class="qty">Stok : <?php echo rp($row->total)." ".$row->PdSat ?></span>
                </div> <!-- price-wrap.// -->
            </div> <!-- action-wrap -->
        </figcaption>
    </figure> <!-- card // -->
</div> <!-- col // -->
<?php endforeach ?>
</div> <!-- row.// -->

<center><?php echo $pagination ?></center>

<script type="text/javascript">
    $(".btnadd").click(function() {
        pdano = $(this).closest('.info-wrap').find('.pdano').text().trim();
        merk = $(this).closest('.info-wrap').find('.merk').text();
        pdnm = $(this).closest('.info-wrap').find('.pdnm').text();
        hrg = $(this).closest('.info-wrap').find('.hrg').text();
        qty = $(this).closest('.info-wrap').find('.qty').text();
        foto = $(this).closest('.card-product').find('.foto').attr('src');

        if (isexist(pdano)) {
            showMsg("Peringatan","Produk <b>"+pdnm+"</b> sudah ditambahkan");
        } else {
            html = '<div class="media">'+
                      '<div class="media-left">'+
                        '<a href="#">'+
                          '<img class="media-object" src="'+foto+'" alt="Gambar Produk">'+
                        '</a>'+
                      '</div>'+
                      '<div class="media-body">'+
                        '<button type="button" class="btn btn-warning btn-xs pull-right btnhps"><i class="fa fa-trash"></i> Hapus</button>'+
                        '<input type="hidden" name="expd[]" value="'+pdano+'"/>'+
                        '<h4 class="media-heading pdano-list">'+pdano+'</h4>'+
                        '<span><b>'+merk+'</b></span><span class="pull-right">'+qty+'</span>'+
                        '<br><span>'+pdnm+'</span>'+
                      '</div>'+
                    '</div>';
            $('.list-container').append(html);
            $(".pdf-container").show();
            $(".btnhps").click(function() {
                $(this).closest('.media').remove();
            });
        }
    });

    function isexist(pdano) {
        list = $(".list-container .pdano-list");
        for (var i = 0; i < list.length; i++) {
            if (pdano.trim()==$(list[i]).text().trim()) {
                return true;
            }
        }
        return false;
    }
</script>