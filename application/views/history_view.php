<!DOCTYPE html>
<html>
    <head>
        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
        <link href="<?=base_url();?>resource/css/history_style.css" rel="stylesheet">  <!--/data/html/adef/application/views  /data/html/adef/resource/css-->
        <?php
        # head 태그 삽입
        include('/data/html/adef/application/views/common/head.php');
        ?>
    </head>
    <body>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <br>
    <br>
    <br>
    <div class="container bootdey">
    <div class="row">
    <div class="col-md-11 ">
    <div class="row">
    <?php
        $myAdverName = array("라코스테", "밝은세상안과", "아이리움안과", "페스룸", "다우기술", "라엘", "에싸", "더한섬닷컴", "신세계V");
        //$myAdverName = array("라코스테"=>"lacoste", "밝은세상안과"=>"iloveeye", "아이리움안과"=>"eyereum", "페스룸"=>"pethroom", "다우기술"=>"daou", "라엘"=>"rael", "에싸"=>"essa", "더한섬닷컴"=>"handsome");
        foreach ($myAdverName as $adver): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card hover-shadow">
                <div class="flexbox align-items-center px-20 pt-20">
                    <div class="dropdown">
                    <a data-toggle="dropdown" href="#" aria-expanded="false"><i class="ti-more-alt rotate-90 text-muted"></i></a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#"><i class="fa fa-fw fa-user"></i> Profile</a>
                        <a class="dropdown-item" href="#"><i class="fa fa-fw fa-comments"></i> Messages</a>
                        <a class="dropdown-item" href="#"><i class="fa fa-fw fa-phone"></i> Call</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#"><i class="fa fa-fw fa-download"></i> Download Resume</a>
                    </div>
                    </div>
                </div>

                <div class="card-body text-center pt-1 pb-20 ad-card" onclick="this.querySelector('form').submit();" style="cursor:pointer;">
                    <!-- 각 요청 페이지 url 삽입 -->
                     <form action="<?php echo site_url('history/detail'); ?>" method="post">
                        <input type="hidden" name="adver" value="<?php echo $adver; ?>">
                    </form>
                    <img class="avatar avatar-xxl" src="https://bootdey.com/img/Content/avatar/avatar2.png">
                    </a>
                    <h5 class="mt-2 mb-0"><a class="hover-primary" href="#"><?php echo $adver; ?></a></h5>
                    <span>담당팀</span>
                </div>

                <footer class="card-footer flexbox">
                    <div>
                    <i class="fa fa-map-marker pr-1"></i>
                    <span>최근 요청 : </span>
                    </div>
                    <div>
                    <i class="fa fa-money pr-1"></i>
                    <span>총 요청 : </span>
                    </div>
                </footer>
                </div>
            </div>
    <?php endforeach; ?>
    </div>
    </div>
    </div>
    </div>
    </div>



    
        <!-- <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
        <h1 class="text-center">광고주 선택</h1>
        <div class="card text-white bg-secondary mb-3" style="max-width: 20rem;">
            <div class="card-header">광고주명</div>
            <div class="card-body">
                <h4 class="card-title">다우기술</h4>
                <p class="card-text">최근 요청 : 2024-10-28</p>
            </div>
        </div> -->
        <main>
            <script>
                $(function(){
                    $('.tip').tooltip();
                });
            </script>

            <script>
                document.querySelectorAll('.ad-card').forEach(function(card) {
                    card.addEventListener('click', function() {
                    this.querySelector('form').submit();
                    });
                });
            </script>
 
            <?php
                # 헤더 삽입
                include('/data/html/adef/application/views/common/header.php');
                

            ?>
            <button>
        </main>
    </body>
</html>