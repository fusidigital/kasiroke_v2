<style type="text/css">
    .pdf-container{
        display: block;
    position: fixed;
    z-index: 999;
    width: 300px;
    box-shadow: 0 1px 5px -2px #000;
    /*background: #00c0efc7;*/
    background: #fff;
    padding: 10px;
    right: 15px;
    top: 60px;
    }

    .pdf-container .media {
        margin-top: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #ddd;
        padding-left: 10px;
        padding-right: 10px;
    }
    .pdf-container img{
        width: 60px;
    }
    .pdf-header h3.title{
        font-size: 14px;
        font-weight: bold;
        margin: 0;
        padding: 5px 0;
        color: #fff;
    }
    .pdf-header{
        background-color: #17a2b8;
        border-bottom: 1px solid #ddd;
        margin: -10px;
        padding: 10px;
        margin-bottom: 10px;
    }
    .pdf-container .list-container{
        max-height: 200px;
        overflow: auto;
        margin: -10px;
        margin-bottom: 0;
    }
    .input-group.search .form-control{
        border-bottom-left-radius: 30px;
        border-top-left-radius: 30px;
    }
    .input-group.search button{
        border-bottom-right-radius: 30px;
        border-top-right-radius: 30px;
    }

    .box>.box-side{
        width: 350px;
        float: left;
        padding-left: 20px
    }
    .box>.box-body{
        width: calc(100% - 350px);
        float: left;
    }
    .box>.box-filter{
        width: calc(100% - 350px);
        float: left;
        padding: 20px;
        padding-top: 0;
    }
    .box>.box-filter button{
      box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 6px 6px rgba(0,0,0,0.23);
      border:none;
      margin-left: 5px;
    }

    .box>.box-filter button:hover{
    box-shadow: 0 14px 28px rgba(0,0,0,0.25), 0 10px 10px rgba(0,0,0,0.22);
    }

    .filter-continer .panel-group{
        box-shadow: 0 19px 38px rgba(0,0,0,0.30), 0 15px 12px rgba(0,0,0,0.22);
    }

    .filter-continer .panel-group .panel+.panel{
        margin-top: 0;
    }
    .filter-continer .panel-group .panel{
        border-bottom: 1px solid #eee;
    }
    .filter-continer .panel-group .panel-heading+.panel-collapse>.panel-body{
        border: none;
        /*padding-left: 30px;*/
        padding-top: 0;
    }
    .filter-continer .list-group>.list-group-item{
        border: none;
    }.filter-continer .list-group{
        border: none;
        margin-bottom: 0;
    }.filter-continer .list-group.sub>.list-group-item{
        padding-right: 0;
    }
    .list-group-item.active.head{
        font-size: 20px;
    }
    .filter-continer a:hover,.filter-continer a:active, .filter-continer a:focus{
        color: #cd201f;
    }
</style>
<div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header" style="padding-bottom: 0">
        <h1>
            Informasi Stok dan Harga
        </h1>

        <ol class="breadcrumb">
            <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo site_url('stok_store') ?>">Data Stok dan Harga</a></li>
        </ol>
    </section>

    <section class="content">
        <div class="pdf-container" style="display: none;">
            <div class="pdf-header">
                <button type="button" class="btn btn-danger btn-xs pull-right" id="btnclose"><i class="fa fa-times"></i></button>
                <h3 class="title">Produk Terpilih Yg Akan di Export</h3>
            </div>
            <form class="list-container" target="_blank" id="fexport" action="<?php echo site_url("katalog/export_pdf") ?>" methode="get">

            </form>
            <button type="button" id="btnclear" class="btn btn-warning btn-sm" style="margin-top: 10px"><i class="fa fa-trash"></i> Clear All</button>
            <button type="button" id="btnexport" class="btn btn-danger btn-sm pull-right" style="margin-top: 10px"><i class="fa fa-file-pdf-o"></i> Export PDF</button>
        </div>

        <div class="box box-primary">
            <div class="box-header">
                <div class="row form-horizontal" style="margin: 0;">
                    <button type="button" class="btn btn-default pull-right" id="btnlistpdf"><i class="fa fa-bars"></i></button>
                    <div class="form-group">
                        <div class="col-sm-offset-4 col-sm-4">
                            <div class="input-group search">
                                <input type="text" placeholder="Search" class="form-control" name="q" id="q">
                                <div class="input-group-btn">
                                    <button class="btn btn-danger" type="button" onclick="search_result()"><i class="fa fa-search"></i></button>
                                </div>
                            </div>
                            <label class="checkbox-inline"><input type="checkbox" name="input1" checked value="Y">Stok Lebih Dari 0</label>
                            <label class="checkbox-inline"><input type="checkbox" name="input2" checked value="Y">Hanya yang berfoto</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box-side">
                <div class="filter-continer">
                    <div class="panel-group" role="tablist" aria-multiselectable="true">
                        <a href="#" class="list-group-item active head"><span class="badge">Reset</span>Urutkan Berdasarkan</a>
                        <div class="panel">
                          <div class="panel-body">
                            <select id="order" name="order" class="form-control" onchange="search_result()">
                                <option value="">Paling Sesuai</option>
                                <option value="new">Terbaru</option>
                                <option value="stok">Stok Terbanyak</option>
                                <option value="alpa">Alphabet</option>
                                <option value="murah">Termurah</option>
                                <option value="mahal">Termahal</option>
                            </select>
                          </div>
                        </div>
                    </div>

                    <div class="panel-group" role="tablist" aria-multiselectable="true">
                        <a href="#" class="list-group-item active head">Kategori Produk</a>
                    <?php 
                        $tmp_kat = "";
                        $next_kat = "";
                        for ($i=0; $i < count($data_ktg); $i++) :
                            $row = $data_ktg[$i];
                            if ($tmp_kat!=$row->KtgANo) :
                                $tmp_kat = $row->KtgANo;

                    ?>
                      <div class="panel">
                        <div class="panel-heading" role="tab">
                          <h4 class="panel-title">
                            <a role="button" data-toggle="collapse" href="#<?php echo $row->KtgANo ?>" aria-expanded="<?php echo $i==0?"true":"false"; ?>" aria-controls="<?php echo $row->KtgANo ?>">
                                <?php echo ucwords(strtolower($row->KtgNm)) ?>
                            </a>
                          </h4>
                        </div>
                        <div id="<?php echo $row->KtgANo ?>" class="panel-collapse collapse <?php echo $i==0?"in":""; ?>" role="tabpanel">
                          <div class="panel-body">
                            <div class="list-group sub">
                    <?php endif ?>
                              <a href="javascript:void(0)" class="list-group-item" onclick="add_filter('Kategori: <?php echo ucwords(strtolower($row->JnsNm)) ?>','jns')"><span class="badge"><?php echo rp($row->stok) ?></span><?php echo ucwords(strtolower($row->JnsNm)) ?></a>
                    <?php if ($row->KtgANo!=(isset($data_ktg[$i+1]->KtgANo)?$data_ktg[$i+1]->KtgANo:"")) : ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    <?php endif ?>
                    <?php endfor ?>
                    </div>

                    <div class="panel-group" role="tablist" aria-multiselectable="true">
                        <a href="#" class="list-group-item active head">Brand/Merk</a>
                            <div class="list-group" >
                    <?php 
                        for ($i=0; $i < count($data_merk); $i++) :
                            $row = $data_merk[$i];
                            $visible = "";
                            if ($i>100) {
                                $visible = "style='display:none'";
                            }
                    ?>
                        <a href="#" class="list-group-item li-merk" onclick="add_filter('Merk: <?php echo ucwords(strtolower($row->MrNm)) ?>','merk')" <?php echo $visible ?>><span class="badge"><?php echo rp($row->stok) ?></span><?php echo ucwords(strtolower($row->MrNm)) ?></a>
                    <?php endfor ?>
                    <a href="#" class="list-group-item text-center btnshow" onclick="show_allmerk()"><strong>Tampilkan <?php echo count($data_merk)-100 ?> Brand Lagi</strong></a>
                            </div>
                    </div>
                </div>
            </div>

            <div class="box-filter">
                <h5 class="search-result-title"></h5>
                <div id="filter-list">
                </div>
            </div>

            <div class="box-body" style="padding-top: 0; margin-top: -10px" id="tbl_data">

            </div>
            <div class="box-footer clearfix">
            </div>

        </div>
    </section>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        search_result(0); 
    });

    $("#btnclose").click(function() {
        $(".pdf-container").hide();
    });

    $("#btnlistpdf").click(function() {
        $(".pdf-container").show();
    });

    $("#btnclear").click(function() {
        $(".list-container").html('');
    });

    $("#btnexport").click(function() {
        $("#fexport").submit();
    });

    function add_filter(a,k) {
        $("button.hapus-filter").remove();
        ex = a.split(":");
        $("#filter-list").append("<button class='btn btn-default "+k+"' name='"+k+"[]' value='"+(ex[1].trim())+"' onclick='remove_this($(this))'>"+a+" <span class='badge'><i class='fa fa-times'></i></span></button>");
        if ($("#filter-list>button").length>1) {
            $("#filter-list").append("<button class='btn btn-danger hapus-filter' name='clear_filter' onclick='remove_all_filter()'>Hapus Filter</button>");
        }
        urut_filter();
        search_result();
    }

    function urut_filter() {
        merk = $("button.merk");
        jns = $("button.jns");
        for (var i = 0; i < merk.length; i++) {
            $(merk[i]).attr('name','merk['+i+']');
        }
        for (var i = 0; i < jns.length; i++) {
            $(jns[i]).attr('name','jns['+i+']');
        }
    }

    function remove_this(a) {
        $(a).remove();
        urut_filter();
        search_result();
    }

    function remove_all_filter() {
        $("#filter-list>button").remove();
        urut_filter();
        search_result();
    }
    
    var aj;
    function search_result(page) {
        var inp = $('input, select, button');
          var dtpost = {};
          for (var i = 0; i < inp.length; i++) {
            if ($(inp[i]).attr('name')!=undefined) {
                dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
                if ($(inp[i]).attr('type')=="radio") {
                  dtpost[$(inp[i]).attr('name')] = $('input[name='+$(inp[i]).attr('name')+']:checked').val();
                }
                if ($(inp[i]).attr('type')=="checkbox") {
                  if($(inp[i]).is(":checked")){
                    dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
                  } else {
                    dtpost[$(inp[i]).attr('name')] = "";
                  }
                }
            }
          }

        if (aj!=undefined) {
            aj.abort();
        }

        dtpost['page'] = page;
        dtpost['keyword'] = $("#q").val();

        aj = $.ajax({
            method: "POST",
            url: "<?php echo site_url('katalog/search') ?>"+"/"+page,
            data: dtpost,
            beforeSend: function(){
               $("#loading").show();
            },
            success: function(data){
                $("#loading").hide();
                data = JSON.parse(data);
                $("#tbl_data").html(data.html);
                page_max = 60;
                if (data.total_result<page_max) {
                    page_max = data.total_result;
                }

                $("h5.search-result-title").html("Menampilkan "+rp(data.total_result)+" Produk untuk kata kunci <strong>\""+$("#q").val()+"\"</strong> (<strong>1 - "+page_max+"</strong> dari <strong>"+rp(data.total_result)+"</strong>)");
            },
            error: function(jqXHR, exception)
            {
                if (exception!="abort") {
                    console.log(jqXHR.responseText);
                }
                $("#loading").hide();
            }
        });
    }

    function show_allmerk() {
        if($('a.btnshow').is(":visible")){
            $('a.btnshow').hide();
            $('a.li-merk').show();
            $("html, body").animate({ scrollTop: $(document).height() }, 1000);
        }
    }

    $("#q").keypress(function(e) {
       if(e.keyCode==13){
        search_result();
       }
    });

</script>