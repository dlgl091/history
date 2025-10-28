<?php 
class History_model extends CI_Model {
    function __construct()
	{
		parent::__construct();
		$this->OpDbLoad = $this->load->database('opdb', TRUE);
        $this->Local = $this->load->database('history', TRUE);
	}
    public function get_daily_request($adverName) {
        $yesterday_date = date("Y-m-d", strtotime("-1 day"));

        $sql = "
            WITH RankedComments AS (
                SELECT *,
                ROW_NUMBER() OVER (PARTITION BY ridx ORDER BY reg_date ASC) AS row_num FROM TBL_commentIT
            )
            SELECT comment, ridx, reg_date FROM RankedComments
                    WHERE (row_num >= 1) AND (ridx IN 
                    (SELECT ridx  FROM TBL_requestIT WHERE 
                        (title LIKE '%스크립트%' OR title LIKE '%태그%' OR title LIKE '%태그 세팅%' OR title LIKE '%태그 설치%' OR title LIKE '%태그 삽입%' OR title LIKE '%전환%' OR title LIKE '%솔루션%') 
                        and (answer in ('조은채', '황인호', '방미나')))) AND (comment NOT LIKE '%요청사항 확인 후 안내드리겠습니다%' OR comment NOT LIKE '%요청주신 문의사항 확인 후 안내드리겠습니다.%' OR comment NOT LIKE '%요청주신 문의사항 점검 후 안내드리겠습니다.%');
        "; // TBL_commentIT엔 코멘트 단 사람의 이름이 없음, 스크립트 요청건에 대한 답변 추출 쿼리문
        
        $result = $this->OpDbLoad->query($sql); // query($sql) : 쿼리 실행 메서드
        $result = $result->result_array(); // result() : 쿼리 결과를 배열로 반환
        
        $formattedComment = [];
        foreach ($result as $row) {
            try {
                // 키가 존재하지 않으면 초기화
                if (!isset($formattedComment[$row['ridx']])) {
                    $formattedComment[$row['ridx']] = ['comment' => [], 'reg_date' => []];
                }
                
                // 코멘트 배열에 새 코멘트를 추가
                array_push($formattedComment[$row['ridx']]['comment'], $row['comment']);
                array_push($formattedComment[$row['ridx']]['reg_date'], $row['reg_date']);
            }
            catch (Exception $e) {
                echo $e;
                // 오류가 발생한 경우 기본값으로 초기화하여 추가
                $formattedComment[$row['ridx']] = ['comment' => [$row['comment']]];
            }
        }



        $sql = "
            select title, job, ridx, answer, reg_date from TBL_requestIT where 
                (title LIKE '%[" . $adverName. "]%') AND  (title LIKE '%스크립트%' OR title LIKE '%태그%' OR title LIKE '%태그 세팅%' OR title LIKE '%태그 설치%' OR title LIKE '%태그 삽입%' OR title LIKE '%전환%' OR title LIKE '%솔루션%') 
                AND (answer in ('조은채', '황인호', '방미나'));
        "; // 스크립트 요청 제목, 본문 추출 쿼리문

        $result2 = $this->OpDbLoad->query($sql);
        $result2 = $result2->result_array();

        $formattedRequest = [];
        foreach ($result2 as $row) {
            $formattedRequest[$row['ridx']] = $row; 
        } 

        $reqKeys = array_keys($formattedRequest);

        $matchedResult = []; // key : 요청넘버, value : 요청/답변 정보 배열
        $dateResult = []; // key : 요청날짜, value : 요청넘버

        foreach ($reqKeys as $key) {
            try {
                if (isset($formattedComment[$key])) { // 요청 ridx와 일치하는 답변 ridx 있으면
                    // 날짜 형식 y-m-d로 변환
                    $timestamp = strtotime($formattedRequest[$key]['reg_date']);
                    $regDate = date("Y-m-d", $timestamp);

                    if (!isset($dateResult[$formattedRequest[$key]['reg_date']])) {
                        $dateResult[$regDate] = [];
                    }
                    
                    array_push($dateResult[$regDate], $key);
                
                    if (!isset($matchedResult[$key])) { // 첫 댓글의 경우
                        $matchedResult[$key] = ['title' => '', 'content' => '', 'comment' => [], 'answer' => [], 'reqDate' => '', 'comDate' => []];
                        
                    }
                    $matchedResult[$key]['title'] = $formattedRequest[$key]['title'];
                    $matchedResult[$key]['content'] = $formattedRequest[$key]['job'];
                    array_push($matchedResult[$key]['comment'], $formattedComment[$key]['comment']);
                    array_push($matchedResult[$key]['answer'], $formattedRequest[$key]['answer']);
                    $matchedResult[$key]['reqDate'] = $regDate;
                    
                    array_push($matchedResult[$key]['comDate'], $formattedComment[$key]['reg_date']);
                    
                }
            }
            
            catch (Exception $e) { 
                echo $e;
                #$matchedResult[$commRidx] = array("title"=>$formattedRequest['title'], "content"=>$formattedRequest['job'], "comment"=>$result[$commRidx]['comment']);  // comment가 문제네

            }
        }

        $sql = "
            CREATE TEMPORARY TABLE temp_board (
                id INT, title VARCHAR(255), content TEXT, comment TEXT, answer VARCHAR(255), regDate Date, comDate VARCHAR(100)
            )
        ";
        $this->OpDbLoad->query($sql); # 쿼리 실행

        $flattened = [];

        foreach ($matchedResult as $id => $item) {
            $flattened[] = [
                'id' => $id,
                'title' => $item['title'] ?? '',
                'content' => $item['content'] ?? '',
                'comment' => json_encode($item['comment'], JSON_UNESCAPED_UNICODE), // implode("\n", $item['comment']),
                'answer' => json_encode($item['answer'], JSON_UNESCAPED_UNICODE), // implode(', ', $item['answer']),
                'regDate' => $item['reqDate'] ?? '',
                'comDate' => json_encode($item['comDate'], JSON_UNESCAPED_UNICODE) // implode(', ', $item['comDate']), // 중첩 배열에서 날짜 꺼냄
            ];
        }

        // $decoded = json_decode($row['comDate'], true); // true: 연관 배열로 변환 --> db 데이터 디코딩할 때 예시


        return [
            "firstArray" => $dateResult,
            "secondArray" => $matchedResult
        ];
    }
    public function get_adver_name() {
        $sql = "
             SELECT T1.adverName FROM adef.TBL_adverM T1 LEFT JOIN adef.TBL_code T2 ON T2.coGubun = 'adverstat' AND T1.adverstat = T2.coCode WHERE T1.adverstat = 01;"; // 운영 중인 광고주 이름만 추출

        $result = $this->OpDbLoad->query($sql);
        $result = $result->result();

        return $result;
    }

    public function get_filtered_request($adverName, $query, $manager) {
        $sql = 
            "
            SELECT * FROM rawData WHERE ad_name = '" .$adverName. "' AND title LIKE '%" .$query. "%' AND answers LIKE '%" .$manager. "%' ORDER BY reg_date ASC;";

        $result = $this->Local->query($sql);
        $result = $result->result();

        return $result;
    }


}

?>