const btn = document.getElementsByClassName("popupBtn"); // 모달을 띄우는 버튼 요소 가져오기
const modal = document.getElementsByClassName("modalWrap"); // 모달 창 요소 가져오기
const closeBtn = document.getElementsByClassName("closeBtn"); // 모달을 닫는 버튼(X) 요소 가져오기
const imgElement = document.getElementsByTagName("img"); // 콘텐츠 내 이미지 src 변경용



for (let btns = 0; btns < btn.length; btns++) {
  btn[btns].addEventListener("click", () => {
    modal[btns].style.display = "block"; // 버튼을 클릭하면 모달을 보이게 함
    document.body.style.overflow = 'hidden'; // 외부 스크롤 막음
  });
}


for (let closeBtns = 0; closeBtns < closeBtn.length; closeBtns++) {
  closeBtn[closeBtns].addEventListener("click", () => {
    modal[closeBtns].style.display = "none"; // 버튼을 클릭하면 모달을 보이게 함
    document.body.style.overflow = 'auto'; // 외부 스크롤 활성화
  });
}

// window.onclick = function (event) {
//   if (modal.indexOf(event.target) != -1) {
//     var mIdx = modal.indexOf(event.target);
//     modal[mIdx].style.display = "none"; // 모달 외부를 클릭하면 모달을 숨김

//     document.body.style.overflow = 'auto';  // 외부 스크롤 활성화
//   }
// };


for(var i = 1; i < imgElement.length; i++) { 
  var src = imgElement[i].getAttribute("src").replace("https://intranet.adef.co.kr", "").replace("http://211.249.63.111", "");
  var updatedSrc =  "https://intranet.adef.co.kr" + src;
  imgElement[i].setAttribute("src", updatedSrc);
}


