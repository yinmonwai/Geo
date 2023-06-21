$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).on('click','.pagination a', function(e){
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1]
    record(page)
});

function record(page){
    $.ajax({
        url: "/userdata?page=" + page,
        success:function(res){
            $('.table-data').html(res);
        }
    })
}
//Search
$(document).on('click', '#userDataSearch', function(e){
    e.preventDefault();
    let data = $('#searchInput').val();
    $.ajax({
        method: 'GET',
        url: '/userdata_search',
        data: {'item':data},
        success:function(res){
            console.log(res);
            $('.table-data').html(res);
        }
    })
});

//success fail alerts
$('#userdata-close').click(function(){
    $('#userdata-msg').slideUp(400);
});

$('#userdatadel-close').click(function(){
    $('#userdatadel-msg').slideUp(400);
});

//confirmation modal
$(document).on('click', '#userdata-delete', function(e){
    e.preventDefault();
    var deleteId = $(this).attr("data-id");
    $('#deleteId').val(deleteId);
    $('#reject_modal').show();
});

$('#yes1_btn').click(function(){
    var deleteId = $('#deleteId').val();
    $('#userdata-deleteform'+deleteId).submit();
    $('#reject_modal').hide();
});

$('#no1_btn, #no1_icon').click(function(){
    $('#reject_modal').hide();
});

