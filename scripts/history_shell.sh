#!/usr/bin/env bash
set -euo pipefail

# ===== 외부(원격) DB 접속 정보 =====
SRC_HOST="10.33.46.28"
SRC_PORT=3306
SRC_USER="sqluser"
SRC_PASS="Dovl12#&"
SRC_DB="adef"

# ===== 로컬 DB 접속 정보 =====
DST_HOST="127.0.0.1"
DST_PORT=3306
DST_USER="sqluser"
DST_PASS="Dovl12#&"
DST_DB="history"
DST_TABLE="rawData"

LOG_FILE="/data/logs/history_access.log"

function errlog() {
  local tmp_file="$1"
  local code="$2"
  # 임시파일 삭제
  rm -f $tmp_file
  message="에러 코드 : $code"
  timestamp=$(date "+%Y-%m-%d %H:%M:%S")
  echo "$timestamp - $message" >> "$LOG_FILE"

}

trap 'errlog "$TMP_FILE" "$?"' ERR

# ===== 임시 파일 =====
TMP_FILE="/data/html/adef/scripts/export_$(date +%Y%m%d_%H%M%S).tsv"

ADNAME=("라코스테" "밝은세상안과" "아이리움안과" "아이리움" "페스룸" "페스룸JP" "라엘" "다우기술" "siv" "SIV" "SI빌리지" "si" "신세계V" "에싸" "ESSA" "더한섬닷컴")
#ADNAME=("라코스테")

ADNAME_TEMP=()

for ad in "${ADNAME[@]}";
do
  echo ${ad}
  QUERY_SET="WITH RankedComments AS (
                  SELECT *,
                  ROW_NUMBER() OVER (PARTITION BY ridx ORDER BY reg_date ASC) AS row_num FROM TBL_commentIT
              )

  SELECT b.ridx, b.title, b.job, a.comment, b.answer, b.reg_date, a.reg_date FROM
              (SELECT REPLACE(REPLACE(comment, CHAR(13), ''), CHAR(10), '') AS comment, ridx, reg_date FROM RankedComments
                      WHERE (row_num > 1) AND (ridx IN 
                      (SELECT ridx  FROM TBL_requestIT WHERE 
                          (title LIKE '%스크립트%' OR title LIKE '%태그%' OR title LIKE '%태그 세팅%' OR title LIKE '%태그 설치%' OR title LIKE '%이벤트 설치%' OR title LIKE '%태그 삽입%' OR title LIKE '%전환%' OR title LIKE '%이벤트%' OR title LIKE '%점검%') 
                          and (answer in ('조은채', '황인호')))) AND (comment NOT LIKE '%요청사항 확인 후 안내드리겠습니다%' OR comment NOT LIKE '%요청주신 문의사항 확인 후 안내드리겠습니다.%' OR comment NOT LIKE '%요청주신 문의사항 점검 후 안내드리겠습니다.%')) AS a
  RIGHT JOIN 
  (select title, REPLACE(REPLACE(job, CHAR(13), ''), CHAR(10), '') AS job, ridx, answer, reg_date from TBL_requestIT where (title LIKE '%[$ad%') AND (title LIKE '%스크립트%' OR title LIKE '%태그%' OR title LIKE '%태그 세팅%' OR title LIKE '%태그 설치%' OR title LIKE '%이벤트 설치%' OR title LIKE '%태그 삽입%' OR title LIKE '%전환%' OR title LIKE '%이벤트%' OR title LIKE '%점검%') AND (ridx!=4698) AND (answer in ('조은채', '황인호'))) AS b
  ON a.ridx = b.ridx;"

  ADRESULT=$ad
  if [ $ad == "아이리움" ]; then
    ADRESULT="아이리움안과"
  elif [ $ad == "페스룸JP" ]; then
    ADRESULT="페스룸"
  elif [ $ad == "siv" ] || [ $ad == "SIV" ] || [ $ad == "SI빌리지" ] || [ $ad == "si" ]; then
    ADRESULT="신세계V"
  elif [ $ad == "ESSA" ]; then
    ADRESULT="에싸"
  fi

  if [ $ad == "라코스테" ]; then # 파일 새로 생성
    # 1) 외부 DB에서 TSV로 덤프 (헤더 제거)
    mysql \
      -h "$SRC_HOST" -P "$SRC_PORT" \
      -u "$SRC_USER" -p"$SRC_PASS" \
      --default-character-set=utf8mb4 \
      --skip-column-names --batch --raw \
      -e "$QUERY_SET" \
      "$SRC_DB" | awk -v ad="$ADRESULT" '{print $0 "\t" ad}' > "$TMP_FILE"

    
    line_count=$(wc -l < "$TMP_FILE")

    for i in $(seq 1 "$line_count"); do
      ADNAME_TEMP+=("$ad")
    done

  
  else # 파일 이어쓰기
    mysql \
      -h "$SRC_HOST" -P "$SRC_PORT" \
      -u "$SRC_USER" -p"$SRC_PASS" \
      --default-character-set=utf8mb4 \
      --skip-column-names --batch --raw \
      -e "$QUERY_SET" \
      "$SRC_DB" | awk -v ad="$ADRESULT" '{print $0 "\t" ad}' >> "$TMP_FILE"

    
    line_count_temp=$(wc -l < "$TMP_FILE")
    ((line_count = line_count_temp - line_count)) # bash 내장 산술 계산기

    for i in $(seq 1 "$line_count"); do
      ADNAME_TEMP+=("$ADRESULT")
    done
  fi
done


mapfile -t lines < $TMP_FILE

echo "${#lines[@]}"
echo "${#ADNAME_TEMP[@]}"

mysql \
  -h "$DST_HOST" -P "$DST_PORT" \
  -u "$DST_USER" -p"$DST_PASS" \
  -e "TRUNCATE $DST_DB.$DST_TABLE;"


# 2) 로컬 DB로 적재 (LOAD DATA LOCAL INFILE)
mysql \
  -h "$DST_HOST" -P "$DST_PORT" \
  -u "$DST_USER" -p"$DST_PASS" \
  --local-infile=1 \
  --default-character-set=utf8mb4 \
  -e "
    LOAD DATA LOCAL INFILE '$TMP_FILE'
    INTO TABLE $DST_DB.$DST_TABLE
    CHARACTER SET utf8mb4
    FIELDS TERMINATED BY '\t'
    LINES TERMINATED BY '\n'
    (id, title, content, comments, answers, reg_date, com_date, ad_name);
  "

# 임시파일 삭제
rm -f $TMP_FILE


message="✅ SUCCESS: $TMP_FILE 로부터 $DST_DB.$DST_TABLE 적재 : '${#lines[@]}'개"
timestamp=$(date "+%Y-%m-%d %H:%M:%S")
echo "$timestamp - $message" >> "$LOG_FILE"
