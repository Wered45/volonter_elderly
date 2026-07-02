function requestId(id_request){
    $('#id_reques').val(id_request);
}

function requestIdС(id_request){
    $('#id_reques_с').val(id_request);
}

function podrobno_volonter(description,address,preferred_time,photos,entrance,floor,intercom){
    let res = `<p><b>Оисание: </b>${description}</p><p><b>Адрес: </b>${address}</p><p><b>Дата работы: </b>${preferred_time}</p>
    <p><img src="${photos}" width="100%" alt=""></p>
    <p><b>Подъезд: </b>${entrance}</p>
    <p><b>Этаж: </b>${floor}</p>
    <p><b>Домофон: </b>${intercom}</p>
    `;
    console.log(res);
    document.getElementById('body_content_detail').innerHTML = res;
}

function categortId(id_categor, name_categor){
    $('#id_categor').val(id_categor);
    $('#name_categor').val(name_categor);
}


function otmena(reason_cancellation){
    $('#otmenaBody').text(reason_cancellation);
}

function requestId_elderly(id_request){
    $('#otmena_requests').val(id_request);
}

function verif_volonter(id_volunteer){
    $('#verif_volonter').val(id_volunteer);
}

function id_reques_open(id_request){
    $('#id_reques_open').val(id_request);
}
var request_id;
var id_volunteer;
var id_elderly;

$('[data-request-id]').on('click', function(){
    
     request_id = $(this).data('request-id');
     id_volunteer = $(this).data('volunteer-id');
     id_elderly = $(this).data('elderly-id');
    $('#chatRequestId').text(request_id);
    loadMessageDB();
}); 


function loadMessageDB(){
    console.log(request_id,id_volunteer,id_elderly);
fetch('/chat/get_messages.php?id_request='+request_id+'&id_volunteer='+id_volunteer+'&id_elderly='+id_elderly)
    .then(response => response.json())
    .then(data => loadChat(data));
}

//web_socket


function loadChat(data){
    console.log(data);
    
    let chatContainer = '';
    chatContainer +=   `<div class="chat-section">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-success mb-0"><i class="fas fa-comment-dots me-2"></i>Чат по заявке</h5>
                        <span class="small text-muted">Общение с пожилым человеком</span>
                    </div>
                    
                    <!-- Область сообщений -->
                    <div class="chat-messages">`;
                    for(let i = 0; i < data.length;i++){
                        if(data[i]['id_role'] == '1'){
                            chatContainer += `<div class="message message-elderly">
                            <div class="message-bubble">
                                ${data[i]['message']}
                            </div>
                            <div class="message-meta">
                                <i class="fas fa-user-circle me-1"></i>${data[i]['full_name']} •${data[i]['message_date']}
                            </div>
                        </div>`;
                        }else{
                            chatContainer += `<div class="message message-volunteer">
                            <div class="message-bubble">
                                ${data[i]['message']}
                            </div>
                            <div class="message-meta text-end">
                                <i class="fas fa-user-circle me-1"></i>${data[i]['full_name']} •${data[i]['message_date']}
                            </div>
                        </div>`;
                        }
                        
                    } 
              
                   chatContainer += `</div>                    
                </div>`;
        $('#chatMessages').html(chatContainer);

}



$('#chatSendBtn').on('click', function() {
     chatMessageInput = $('#chatMessageInput').val();
    
    const postData = new URLSearchParams({
        request_id: request_id,
        message: chatMessageInput
    });
    
    fetch('/chat/send_message.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: postData 
    })
    .then(response => response.json())
    .then(data => console.log(data))
    .catch(error => console.error('Ошибка:', error));
    loadMessageDB();
    $('#chatMessageInput').val('');
    const chatBox = document.getElementById('chatMessages');
chatBox.scrollTop = chatBox.scrollHeight;
});


$('#chatMessageInput').on('keypress', function(event) {
    if (event.which === 13) {
        chatMessageInput = $(this).val();
        const postData = new URLSearchParams({
        request_id: request_id,
        message: chatMessageInput
    });
    
    fetch('/chat/send_message.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: postData 
    })
    .then(response => response.json())
    .then(data => console.log(data))
    .catch(error => console.error('Ошибка:', error));
    loadMessageDB();
    $('#chatMessageInput').val('');
    const chatBox = document.getElementById('chatMessages');
chatBox.scrollTop = chatBox.scrollHeight;
    }
  
});