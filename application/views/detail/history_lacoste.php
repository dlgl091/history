<!DOCTYPE html>
<html>
    <head>
        <link href="<?=base_url();?>resource/css/history_detail_style.css" rel="stylesheet">  <!--/data/html/adef/application/views  /data/html/adef/resource/css-->
        <link href="<?=base_url();?>resource/css/history_modal_2.css" rel="stylesheet">
        <?php
            # head 태그 삽입
            include('/data/html/adef/application/views/common/head.php');
        ?>
    </head>
    <body>
        <main>
            <?php
                # 헤더 삽입
                include('/data/html/adef/application/views/common/header.php');
            ?>

            <?php
                $num = count($history);
                /* paging : 한 페이지 당 데이터 개수 */
                $list_num = 10;

                /* paging : 한 블럭 당 페이지 수 */
                $page_num = 5;

                /* paging : 현재 페이지 */
                $page = isset($_GET["page"]) ? $_GET["page"] : 1;

                /* paging : 전체 페이지 수 = 전체 데이터 / 페이지당 데이터 개수, ceil : 올림값, floor : 내림값, round : 반올림 */
                $total_page = ceil($num / $list_num);
                // echo "전체 페이지 수 : ".$total_page;

                /* paging : 전체 블럭 수 = 전체 페이지 수 / 블럭 당 페이지 수 */
                $total_block = ceil($total_page / $page_num);

                /* paging : 현재 블럭 번호 = 현재 페이지 번호 / 블럭 당 페이지 수 */
                $now_block = ceil($page / $page_num);

                /* paging : 블럭 당 시작 페이지 번호 = (해당 글의 블럭번호 - 1) * 블럭당 페이지 수 + 1 */
                $s_pageNum = ($now_block - 1) * $page_num + 1;
                // 데이터가 0개인 경우
                if ($s_pageNum <= 0) {
                    $s_pageNum = 1;
                };

                /* paging : 블럭 당 마지막 페이지 번호 = 현재 블럭 번호 * 블럭 당 페이지 수 */
                $e_pageNum = $now_block * $page_num;
                // 마지막 번호가 전체 페이지 수를 넘지 않도록
                if ($e_pageNum > $total_page) {
                    $e_pageNum = $total_page;
                };

                // ~~ limit으로 변수 출력하기 ~~
                /* paging : 시작 번호 = (현재 페이지 번호 - 1) * 페이지 당 보여질 데이터 수 */
                $start = ($page - 1) * $list_num;

                // $history = array_slice($history, $start, $start+10);

            ?>

            <link rel='stylesheet' type='text/css' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css'>
            <div class="container animated animated-done bootdey" data-animate="fadeIn" data-animate-delay="0.05" style="animation-delay: 0.05s;">
                <hr class="hr-lg mt-0 mb-2 w-10 mx-auto hr-primary">
                <h2 class="text-slab text-center text-uppercase mt-0 mb-5">
                <span class="font-weight-bold">업무 내역</span>
                </h2>

                <form action="detail" method="get" id="searchForm" name="search_form">
                <table>
                    <tr>
                    <td><label for="title">제목 :</label></td>
                    <td><input class="inputId" type="text" name="q" id="q" placeholder="검색어 입력"></td>
                    </tr>
                    <tr>
                    <td><label for="manager">담당자 :</label></td>
                    <td><input class="inputId" type="text" name="manager" id="manager" placeholder="담당자 입력"></td>
                    </tr>
                    <tr>
                    <td colspan="2" style="text-align: right;">
                        <input class="submitBtn" type="submit" value="검색하기">
                    </td>
                    </tr>
                </table>
                <input type="hidden" name="adname" value="<?php echo $adname; ?>">
                </form>
                <?php
                    foreach ($history as $row) {
                ?>
                <!-- 요청날짜 사각형 -->
                <div class="timeline timeline-left mx-lg-10">
                <div class="timeline-breaker"><?php echo  $row['reg_date']; ?></div>
                <!-- Timeline item 1--->
                <div class="btnWrap">
                <button type="button" class="timeline-item mt-3 row text-center p-2 popupBtn">
                    <div class="col font-weight-bold text-md-right"><?php echo $row['title']; ?></div>
                    <div class="col-1">|</div>
                    <div class="col font-weight-bold text-md-left">담당자 : <?php echo $row['answers'][0]; ?></div>
                    <div class="col-12 text-xs text-muted">완료날짜 : <?php echo end($row['com_date']); ?></div>
                </button>
                </div>

                <div class="modalWrap" style="display:none;"> <!-- 모달 창을 감싸는 div / 모달 js로 클릭할 때 생성 / 닫을 때 삭제되도록 동적으로 작동하는 js 만들어야 됨! -->
                <div class="modalBody">
                    <span class="closeBtn">&times;</span> <!-- 모달을 닫는 X 버튼 -->
                    <div class="modal-title">
                        <br>
                        <h2><strong><?php echo $row['title'] ?></strong></h2> <!-- 모달 창 내용 -->
                        </br>
                    </div>
                    
                    <hr align="center" width="90%">
                    <div class="modal-content">

                        <?php echo $row['content'] ?>
        
                        <?php
                            foreach ($row['comments'] as $com) {
                        ?>
                            <span class="label label-info modal-label">댓글</span>
                            <hr align="center" width="90%">
                            <p><?php echo $com ?></p>
                            <hr align="center" width="90%">
                        <?php
                            }
                        ?>


                    </div>

                </div>
                </div>
                </div>

                           
                <?php
                    }
                ?>

                <script src="<?=base_url();?>resource/js/modalscript.js"></script> <!-- 외부 JavaScript 파일을 연결 -->
                
            </div>

            <div class="paging">
            <p class="pager">
                <a href="detail?page=1">&lt&lt</a>
                <?php
                /* paging : 이전 페이지 */
                if ($page <= 1) {
                ?>
                <a href="detail?page=1">이전</a>
                <?php } else { ?>
                <a href="detail?page=<?php echo ($page - 1); ?>">이전</a>
                <?php }; ?>

                <?php
                /* pager : 페이지 번호 출력 */
                for ($print_page = $s_pageNum; $print_page <= $e_pageNum; $print_page++) {
                ?>
                <a href="detail?page=<?php echo $print_page; ?>"><?php echo $print_page; ?></a>
                <?php }; ?>

                <?php
                /* paging : 다음 페이지 */
                if ($page >= $total_page) {
                ?>
                <a href="#?page=<?php echo $total_page; ?>">다음</a>
                <?php } else { ?>
                <a href="#?page=<?php echo ($page + 1); ?>">다음</a>
                <?php }; ?>
                <a href="#?page=<?php echo $total_page; ?>">&gt&gt</a>
            </p>
            </div>

        </main>
    </body>
</html>