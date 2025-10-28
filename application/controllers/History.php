<?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class History extends CI_Controller 
    {   
        public function __construct() 
        {
            parent::__construct();        
            $this->load->library('session');
            $this->load->library('form_validation');
            $this->load->library('pagination');
            // 모델을 수동으로 로드
            $this->load->model('history_model');
            $this->load->library('RedisService');

        }
    	public function index()
    	{
            if($_SERVER["REMOTE_ADDR"] == "220.85.58.253" || $_SERVER["REMOTE_ADDR"] == "222.237.8.253" || $_SERVER["REMOTE_ADDR"] == "58.228.111.4" || $_SERVER["REMOTE_ADDR"] == "112.217.176.242") # IP 추가
            {
                $this->load->view('/history/history_view'); 
            }
            else
            {
                echo "<h1>It works!</h1>";
            }
    	}

        public function detail() {
            $q=$this->input->get('q');
            $manager=$this->input->get('manager');

            if ($this->input->post('adver')) {
                $adName = $this->input->post('adver'); // 상세 페이지 열었을 경우
                $this->advar_chk($adName);
            }
            
            elseif ($q || $manager) { // 검색했을 경우
                
                $adName = $this->input->get('adname');
                $this->search($adName, $q, $manager);

            }
        }


        // 검색했을 때
        public function search($adName, $q='', $manager='') {
            $cache_key = $adName;
            $cached_data = $this->redisservice->get($cache_key); // 캐시 데이터 가져오기

            if ($cached_data) {
                // 주소 중에서 q(검색어) 세그먼트가 있는 지 검사하기 위해 주소를 배열로 반환
                $uri_arr = explode("/", $this->uri->uri_string());
                #if ($idx = array_search('q', $uri_arr)) {
                if ($q != '' || $manager != '') {
                    $temp = [];
                    $lacoste = json_decode($cached_data, true); // 연관 배열로 복원
                    
                    foreach ($lacoste as $key=>$value) {
                        // 각 검색어별 결과 if 처리
                        if ($manager==='' && strpos($lacoste[$key]['title'], $q) !== false) {
                            $temp[$key] = $lacoste[$key];
                        }
                        else if ($q==='' && strpos($lacoste[$key]['answers'][0], $manager) !== false) {
                            $temp[$key] = $lacoste[$key];
                        }
                        else if (strpos($lacoste[$key]['title'], $q) !== false && strpos($lacoste[$key]['answers'][0], $manager) !== false) {
                            $temp[$key] = $lacoste[$key];
                        } 
                    }
                    $data['adname'] = $adName;
                    $data['history'] = $temp;
                    
                    $this->load->view('history/detail/history_lacoste', $data);
                }

                else {
                    $lacoste = json_decode($cached_data, true); // 연관 배열로 복원


                    $data['adname'] = $adName;
                    $data['history'] = $lacoste;
                    
                    $this->load->view('history/detail/history_lacoste', $data);
                }
            }
            else {
                echo "<script>alert('다시 접속해주세요.);</script>";
                $this->load->view('/history/history_view'); 
            }
        }

        // 상품 상세 유입할 때
        public function advar_chk($adName, $page='')
        {
            $cache_key = $adName;
            $cached_data = $this->redisservice->get($cache_key); // 캐시 데이터 가져오기
            if ($cached_data) {
                if (isset($_GET['q'], $_GET['manager'])) {

                    echo "<script>alert('다시 접속해주세요.);</script>";
                    $this->load->view('/history/history_view'); 
                }
                else {
                    
                    $history = json_decode($cached_data, true); // 연관 배열로 복원

                    $data['adname'] = $adName;
                    $data['history'] = $history;
                    
                    $this->load->view('history/detail/history_lacoste', $data);
                }
            }
        
            else {
                // 캐시가 없다면 DB에서 데이터를 가져와 캐시
                $lacoste = $this->history_model->get_filtered_request($adName,'','');
                
                if ($lacoste == null) {
                    $data['status'] = 'Fail';
                    $this->redisservice->delete($cache_key);
                    $this->load->view('/history/history_view');
                } 

                else {
                    $temp_process = array();
                    foreach ($lacoste as $arr) { // 동일 요청 comments 합침
                        $keys = array_keys($temp_process);
                        if (in_array($arr->id, $keys)) {

                            array_push($temp_process[$arr->id]['answers'], $arr->answers);
                            array_push($temp_process[$arr->id]['comments'], $arr->comments);
                            array_push($temp_process[$arr->id]['com_date'], $arr->com_date);
                        }
                        else {
                            $temp_process[$arr->id] = ['ad_name'=>$arr->ad_name, 'title'=>$arr->title, 'content'=>$arr->content, 'comments'=>[$arr->comments], 'answers'=>[$arr->answers], 'reg_date'=>$arr->reg_date, 'com_date'=>[$arr->com_date]];

                        }
                    }

                    //$cache_key = "temp_process:" . $_SERVER['REMOTE_ADDR']; // 사용자별 다른 키 생성
                    // 캐시에 저장
                    $this->redisservice->set($cache_key, json_encode($temp_process), 3600); // 1시간 캐시
                    
                    $data['adname'] = $adName;
                    $data['history'] = $temp_process;
                    $this->load->view('history/detail/history_lacoste', $data);
                }
            }
                
            


            // $this->load->view('history/detail/history_lacoste');
        }



    }
?>