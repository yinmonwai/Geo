//alert
$('#admin-del-close').click(function () {
    $('#admin-del-msg').slideUp(400);
});
//search
$(document).on('click', '#adminSearch', function (e) {
    e.preventDefault();
    let data = $('#adminInput').val();

    $.ajax({
        method: 'GET',
        url: '/admin_search',
        data: {'item': data},
        success:function(res){
            $('.admin-table-data').html(res);
        }
    })
});

//modal close
$('#admin_close, #admin-close-btn').on('click', function () {
    $('#confirm_cancel_modal').show();
    $('.cancel_sure_btn').attr('id', 'admin_cancel_confirm');
    $('.nope_btn').attr('id', 'admin_nope');
});

$(document).on('click', '#admin_cancel_confirm', function (){
    $('#confirm_cancel_modal').hide();
    $('#admin-modal').hide();
    $('.admin_form')[0].reset();
    $('#admin_id').val('');
    $('.cancel_sure_btn').removeAttr('id');
    $('.nope_btn').removeAttr('id');
    $('#admin_message, #admin_error').html('');
});

// add
$(document).on('click', '#admin_add', function () {
    $('#admin_save').removeClass('hidden');
    $('#admin_update').addClass('hidden');
    $('#admin-modal').show();
});
$('#admin_save').on('click', function () {
    var form = document.getElementById('admin_form_id');
    var formData = new FormData(form);
    $.ajax({
        method: 'POST',
        url: '/admin-create',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            $('#admin_message').html(`
            <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div class="ml-3 text-sm font-arial">
                    ${response.message}
                </div>
            </div>
            `);
            $('#admin_error').html('');
            $('.admin_form')[0].reset();
            adminRender();
        },
        error: function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.status == 422) {
                var errorResponse = JSON.parse(jqXHR.responseText);
                $('#admin_message').html('');
                $('#admin_error').html(`
                    <div class="flex p-4 rounded-lg bg-red-50 text-red-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${errorResponse.message}
                        </div>
                    </div>
                `);
            }
            else {
                console.log('Error occurred:', textStatus, errorThrown);
            }
        }
    });
});

//edit
$(document).on('click', '.admin_edit', function () {
    $('#admin_update').removeClass('hidden');
    $('#admin_save').addClass('hidden');
    var admin_id = $(this).val();
    $.ajax({
        method: 'GET',
        url: '/admin/' + admin_id,
        success: function (res) {
            $('#admin_id').val(res.id);
            $('#admin_name').val(res.name);
            $('#admin_type_id').val(res.admin_type_id);
            $('#admin_email').val(res.email);
            $('#admin_update').val(res.id);
            $('#admin-modal').show();
        }
    })
});

$('#admin_update').on('click', function () {
    var admin_id = $(this).val();
    var form = document.getElementById('admin_form_id');
    var formData = new FormData(form);
    $.ajax({
        method: 'POST',
        url: '/admin-update/' + admin_id,
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            $('#admin_message').html(`
            <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div class="ml-3 text-sm font-arial">
                    ${response.message}
                </div>
            </div>
            `);7
            $('#admin_error').html('');
            $('#admin_name').val(response.admin.name);
            $('#admin_email').val(response.admin.email);
            $('#admin_type_id').val(response.admin.admin_type_id);
            adminRender();
        },
        error: function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.status == 422) {
                var errorResponse = JSON.parse(jqXHR.responseText);
                console.log(errorResponse);
                $('#admin_message').html('');
                $('#admin_error').html(`
                    <div class="flex p-4 rounded-lg bg-red-50 text-red-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${errorResponse.message}
                        </div>
                    </div>
                `);
            }
            else {
                console.log('Error occurred:', textStatus, errorThrown);
            }
        }
    });
});

function adminRender() {
    $.ajax({
        method: 'GET',
        url: '/fetch-admins',
        success: function (res) {
            $('.admin-table-data').html(res);
        }
    });
};

//delete
$(document).on('click', '#admin_delete', function (e) {
    const b_id = $(this).val();
    e.preventDefault()
    $('#admin_reject_modal').show();
    $('#admin_yes').val(b_id);
});
$('#admin_yes').click(function () {
    const delete_id = $(this).val();
    $.ajax({
        method: 'DELETE',
        url: '/admin-delete/' + delete_id,
        success: function (res) {
            $('#admin-del-msg').show();
            $('.admin_del_alert').html(res.message);
            $('#admin_reject_modal').hide();
            adminRender();
        }
    });
});

$('#admin_no, #admin_noIcon').click(function () {
    $('#admin_reject_modal').hide();
});

// pagination
$(document).on('click', '.admin_paginate a', function (e) {
    e.preventDefault();
    let adminpage = $(this).attr('href').split('page=')[1]
    admin_record(adminpage)
});

function admin_record(adminpage) {
    $.ajax({
        url: "/admin-paginate?page=" + adminpage,
        success: function (res) {
            $('.admin-table-data').html(res);
        }
    });
}
