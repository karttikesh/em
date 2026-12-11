// Universal functions
async function get(url, callback, returnDataType = 'json'){
  const request = await fetch(url);
  if(request.ok){
    if(returnDataType === 'json'){
      return callback(await request.json());
    }else if(returnDataType === 'text'){
      return callback(await request.text());
    }
  }
  return false;
}

async function post(url, callback, postData, postDataType = 'formData', returnDataType = 'json'){
  const controller = new AbortController();  
  const headers = new Headers();
  if(postDataType === 'json'){
    headers.append('Content-type: application/json');
  }
  const csrfToken = await fetch('csrf');
  const csrf = await csrfToken.json();
  postData.append('action', 'post');
  postData.append('csrf', await csrf.csrf);
  
  body = postData;
  let options = {
    method: 'post',
    headers: headers,
    body: body
  }
  const request = new Request(url, options);
  const response = await fetch(request);
  if(response.ok){
    if(returnDataType === 'json'){
      return callback(response.json());
    }else if(returnDataType === 'text'){
      return callback(response.text());
    }
  }
  return false;
}

const scrollElement = document.querySelector('.scroll-element');
if(scrollElement){  
  // console.log(scrollElement);
  let scrollDiv = scrollElement.children;
  let x = 0;
  setInterval(() =>{
    if(x !== 0){
      scrollDiv[x - 1].classList.remove('show');
      scrollDiv[x - 1].classList.add('left');    
    }else{
      scrollDiv[scrollDiv.length - 1].classList.remove('show');
      scrollDiv[scrollDiv.length - 1].classList.add('left');
    }
    setTimeout(() => {scrollDiv[x].classList.remove('left');}, 1000);
    scrollDiv[x].classList.add('show');
    x++;
    if(scrollDiv.length === x){
      x = 0;
    }
  }, 5000);
}


const mainMenu = document.getElementById('main-menu');
function showMenu(){
  mainMenu.classList.toggle('menu-show');
}

if(mainMenu){
  const mainMenuLi = mainMenu.querySelectorAll('li');
  mainMenuLi.forEach((e) => {
    // console.log(e);
  });
}

// Alert message show
window.addEventListener('load', () => {
  const alertElement = document.querySelector('.alert');
  if(alertElement){
    setTimeout(() =>{
      alertElement.classList.add('alert-show');
    }, 1000);
    setTimeout(() =>{
      alertElement.classList.remove('alert-show');
    }, 5000);
  }
});

function modal(title, content, size='lg', type='dark'){
  const body = document.querySelector('body');
  const modalDiv = document.createElement('div');
  const modalBody = document.createElement('div');
  const titleDiv = document.createElement('div');
  const contentDiv = document.createElement('div');
  const close = document.createElement('div');

  modalDiv.classList.add('modal');  

  modalBody.classList.add('modal-body');
  modalBody.classList.add('modal-'+type);
  modalBody.classList.add('modal-'+size);

  titleDiv.classList.add('modal-title');
  titleDiv.innerText = title;

  contentDiv.classList.add('modal-content');
  contentDiv.innerHTML = content;

  close.classList.add('modal-close');
  close.innerHTML = '<i class="fas fa-times" onclick="return modalClose(this)"></i>';

  titleDiv.appendChild(close);
  modalBody.appendChild(titleDiv);
  modalBody.appendChild(contentDiv);
  
  modalDiv.appendChild(modalBody);

  body.appendChild(modalDiv);
}

function modalClose(e){
  e.parentElement.parentElement.parentElement.parentElement.style.display = 'none';
}

// function confirm(message='Are you sure?', type='success'){
//   const confirmDiv = document.createElement('div');
//   const messageDiv = document.createElement('div');
//   const confirmButtonDiv = document.createElement('div');
//   const okButton = document.createElement('button');
//   const cancelButton = document.createElement('button');
// }

const typingElement = document.querySelectorAll('.typing');
if(typingElement){
  typingElement.forEach((e) =>{
    typingText(e.innerText, e);
  });
}

function typingText(text, element){
  let x = 1;
  const textLength = text.length;
  let reverse = false;
  let delay = 0;
  setInterval(() => {
    if(!reverse){
      element.innerHTML = text.slice(0, x) + '<span class="text-warning">|</span>';
    }    
    if(x === textLength){
      reverse = true;
      delay++;
      setInterval(() => {
        if(reverse && delay > 4){
          element.innerHTML = text.slice(0, x) + '<span class="text-warning">|</span>';
          x--;
          if(x < 1){
            x = 1;
            delay = 0;
            reverse = false;
          }
        }
      }, 50);
    }else{
      x++;
    }    
  }, 200);
}

const slider = document.querySelectorAll(".slide");
if(slider){  
  slider.forEach((e) => {
    let pause = false;
    e.addEventListener('mouseover', () =>{
      pause = true;
    });
    e.addEventListener('mouseout', () =>{
      pause = false;
    });
    let slides = e.children;
    let current = 0;
    let total = slides.length;
    setInterval(() => {
      if(pause === false){
        for(let i=0; i<total; i++){
          if(i === current){
            slides[i].classList.remove('d-none');
            slides[i].classList.add('d-flex');
            setTimeout(() =>{
              slides[i].classList.add('show');
            }, 100);          
          }else{
            slides[i].classList.remove('show');
            slides[i].classList.remove('d-flex');
            slides[i].classList.add('d-none');          
          }
        }
        current++;
        if(current === total){
          current = 0;
        }
      }
    }, 4000);
  });
}

const showImages = document.querySelectorAll('.image-show');
if(showImages){
  showImages.forEach((e) => {
    e.classList.add('cursor-pointer');
    e.addEventListener('click', () => {
      showImageInModal(e.src, e.dataset.name);
    });
  });  
}

function showImageInModal(src, title = ''){
  const body = document.querySelector('body');
  const div = document.createElement('div');
  const close = document.createElement('i');
  const img = document.createElement('img');
  const label = document.createElement('label');

  close.classList.add('far');
  close.classList.add('fa-times-circle');
  close.classList.add('close');
  close.setAttribute('onclick', "this.parentElement.style.display = 'none'");
  close.title = 'Click to close';

  img.src = src;

  label.innerText = title;

  div.classList.add('image-show-modal');
  div.appendChild(close);
  div.appendChild(img);
  div.appendChild(label);

  body.appendChild(div);
}

function userAction(action, id, e){
  const formData = new FormData();
  formData.append('id', id);
  if(action === 'delete'){
    let confirmation = confirm('Are you sure to delete this user?');
    if(confirmation){
      post('users/delete', async (data) => {console.log(await data);}, formData, 'formData', 'text');
    }
  }

  return false;
  console.log(`${action} ${id} ${e}`);
}

const deleteUser = document.querySelectorAll('.delete-user')
if(deleteUser){
  deleteUser.forEach((e) => {
    e.addEventListener('click', (el) =>{      
      let confirmation = confirm("Are you sure to delete this user?");
      if(confirmation){
        return true;
      }
      el.preventDefault();
      return false;
    });
  });
}