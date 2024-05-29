$(document).ready(() => {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var letters = ['#presented_letter', '#representative_letter', '#bod_resolution', '#cover_letter', '#transfer_share_business', '#other_attachments'];

    //alert
    $('#issue-close').click(function () {
        $('#issue-msg').slideUp(400);
    });

    // input search
    $(document).on('input', '#issue_input', function (){
        let form = document.getElementById('issue_filter_form');
        let formData = new FormData(form);
        console.log(formData);
        $.ajax({
            type: "POST",
            url: "/issue_search",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response)
            {
                $(".issue_table_wrapper").html(response);
            }
        });
    });

    function reply_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_reply',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function inprocess_render(){
        console.log('rendering inprocess');
        $.ajax({
            method: 'GET',
            url: '/fetch_inprocess',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function approve_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_approve',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function delete_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_delete',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function issues_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_issues_count',
            success: function(res){
                $('#all_count').html(res);
            }
        });
    }

    function reply_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_reply_count',
            success: function(res){
                $('#reply_count').html(res);
            }
        });
    }

    function inprocess_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_inprocess_count',
            success: function(res){
                $('#inprocess_count').html(res);
            }
        });
    }

    function approve_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_approve_count',
            success: function(res){
                $('#approve_count').html(res);
            }
        });
    }

    function delete_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_delete_count',
            success: function(res){
                $('#delete_count').html(res);
            }
        });
    }

    // inbox user
    $(document).on('change', 'input[name="issue_condition"]', function (e){
        let all = $('#all').is(':checked');
        let inprocess = $('#inprocess').is(':checked');
        let reply = $('#reply').is(':checked');
        let approve = $('#approve').is(':checked');
        let del = $('#delete').is(':checked');

        if (all) {
            issueRender();
        } else if (inprocess) {
            inprocess_render();
        } else if (reply) {
            reply_render();
        } else if (approve) {
            approve_render();
        } else if (del) {
            delete_render();
        }
    }).trigger('change');

    $('#all').prop('checked', true).change();

    //modal close
    function issue_close(){
        $('#confirm_cancel_modal').hide();
        $('#issue_modal').hide();
        $('.issue_form')[0].reset();
        $('#issue_id').val('');
        $('#issue_message, #issue_error').html('');
        letters.forEach((letter) => {
            $(`${letter}_attach, ${letter}_attach_del`).hide();
        });
        $('.attaches').show();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#radio_issue_data').prop('checked', true).change();
    }

    $('#issue_close, #issue_close_btn').on('click', function () {
        if ($('#issue_save').hasClass('hidden') && $('#issue_update').hasClass('hidden')) {
            issue_close();
        } else {
            $('#confirm_cancel_modal').show();
            $('.cancel_sure_btn').attr('id', 'issue_cancel_confirm');
            $('.nope_btn').attr('id', 'issue_nope');
        }
    });

    $(document).on('click', '#issue_cancel_confirm', function (){
        issue_close();
    });

    $(document).on('click', '#issue_nope', function (){
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#confirm_cancel_modal').hide();
    });

    // add
    $(document).on('click', '#issue_add', function () {
        $('.issue_form')[0].reset();
        $('#issue_id').val('');
        $('#issue_message, #issue_error').html('');
        $('#presented_letter_attach, #presented_no_attach, #representative_letter_attach, #representative_no_attach, #bod_resolution_attach, #bod_no_attach, #cover_letter_attach, #cover_letter_no_attach, #transfer_share_business_attach, #transfer_share_business_no_attach, #other_attachments_attach, #other_attachments_no_attach').hide();
        $('.attaches').show();
        $('#issue_save').removeClass('hidden');
        $('#issue_update').addClass('hidden');
        $('#radio-tab').addClass('hidden');
        $('#issue_modal').show();
    });

    $('#issue_save').on('click', function () {
        letters.forEach((letter) => {
            $(`${letter}_attach, ${letter}_attach_del`).hide();
        });
        var form = document.getElementById('issue_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/issue-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#issue_message').html(`
                <div class="fixed inset-0 flex items-center justify-center z-30 bg-gray-600 bg-opacity-50">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <div class="flex items-center">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="sr-only">Info</span>
                            <div class="ml-3 text-sm font-medium text-green-800 font-arial" id="modalMessage">
                                ${response.message}
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="button" id="close_issue_msg" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-arial">Close</button>
                        </div>
                    </div>
                </div>
                `);
                $('#issue_error').html('');
                $('.issue_form')[0].reset();
                if ($('#all').is(':checked')) {
                    issueRender();
                } else if($('#reply').is(':checked')){
                    reply_render();
                } else if ($('#inprocess').is(':checked')) {
                    inprocess_render();
                } else if ($('#approve').is(':checked')) {
                    approve_render();
                } else if ($('#delete').is(':checked')) {
                    delete_render();
                }
                issues_count();
                reply_count();
                inprocess_count();
                approve_count();
                delete_count();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#issue_message').html('');
                    $('#issue_error').html(`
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

    $(document).on('click', '#close_issue_msg', function(){
        $('#issue_message').html('');
    })

    //view
    $(document).on('click', '.issue_view', function () {
        const condition = $(this).data('condition');
        $('#issue_update').data('condition', condition);

        if (condition == 3) {
            $('#radio-tab').removeClass('hidden');
            $('#issue_save').addClass('hidden');
            $('#issue_update, #issue_delete').removeClass('hidden');
            $('.attaches').show();
        } else {
            $('.attaches').hide();
            $('#radio-tab').addClass('hidden');
            $('#issue_update, #issue_delete, #issue_save').addClass('hidden');
        }
        const nameLabel = $('#remark_body').data('name');
        const statusLabel =  $('#remark_body').data('status');
        const remarkLabel =  $('#remark_body').data('remark');
        const created_at = $('#remark_body').data('created_at');
        var issue_id = $(this).val();
        $('#issue_delete').val(issue_id);
        $.ajax({
            method: 'GET',
            url: '/issue_edit/' + issue_id,
            success: function (res) {
                $('#remark_body').html('');
                if (res.issue_remark) {
                    const createdDate = new Date(res.issue_remark.created_at); // Convert the string to a Date object
                    const formattedDate = createdDate.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
                    const formattedTime = createdDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true });
                    const remarkHTML = `
                        <div class="bg-white shadow-md rounded-lg p-6 w-full mt-2">
                            <div class="mb-6">
                                <label class="text-gray-600 text-sm font-arial" for="name">${nameLabel}</label>
                                <p class="text-lg font-semibold font-arial user_name">${res.issue_remark.user.name}</p>
                            </div>
                            <div class="mb-6">
                                <label class="text-gray-600 text-sm font-arial" for="status">${statusLabel}</label>
                                <span class="text-sm font-semibold uppercase badge bg-green-500 text-white py-1 px-2 rounded-lg font-arial con_status_data">${res.issue_remark.condition_status.name}</span>
                            </div>
                            <div class="mb-6">
                                <label class="text-gray-600 text-sm font-arial" for="remark">${remarkLabel}</label>
                                <p class="text-sm leading-6 font-arial issue_remark_data">${res.issue_remark.remark}</p>
                            </div>
                            <div class="">
                                <label class="text-gray-600 text-sm font-arial" for="created_at">${created_at}</label>
                                <div class="flex items-center">
                                    <p class="text-sm leading-6 font-arial issue_remark_data">${formattedDate}</p>
                                    <span class="text-gray-600 text-sm mx-1 font-arial">at</span>
                                    <p class="text-sm leading-6 font-arial issue_remark_data">${formattedTime}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    $('#remark_body').append(remarkHTML);
                } else {
                    $('#remark_body').html(`
                        <div class="bg-white shadow-md rounded-lg p-6 w-full mt-2">
                            <div>
                                <label class="text-gray-600 text-sm font-arial font-semibold">No Remarks!</label>
                            </div>
                        </div>
                    `);
                }
                $('#issue_id').val(res.issue.id);
                // $('#issue_subject').val(res.issue.subject);
                $('#issue').val(res.issue.issue);

                if (condition != 3) {
                    if (res.issue.presented_letter) {
                        $('#presented_no_attach').hide();
                    } else {
                        $('#presented_no_attach').show();
                    }

                    if (res.issue.representative_letter) {
                        $('#representative_no_attach').hide();
                    } else {
                        $('#representative_no_attach').show();
                    }

                    if (res.issue.bod_resolution) {
                        $('#bod_no_attach').hide();
                    } else {
                        $('#bod_no_attach').show();
                    }

                    if (res.issue.cover_letter) {
                        $('#cover_letter_no_attach').hide();
                    } else {
                        $('#cover_letter_no_attach').show();
                    }

                    if (res.issue.transfer_share_business) {
                        $('#transfer_share_business_no_attach').hide();
                    } else {
                        $('#transfer_share_business_no_attach').show();
                    }

                    if (res.issue.other_attachments) {
                        $('#other_attachments_no_attach').hide();
                    } else {
                        $('#other_attachments_no_attach').show();
                    }
                }

                if (res.issue.presented_letter) {
                    $('#presented_letter_attach').prop('href', 'storage/' + res.issue.presented_letter);
                    $('#presented_letter_attach').show();
                } else {
                    $('#presented_letter_attach').prop('href', '');
                    $('#presented_letter_attach').hide();
                }

                if (res.issue.representative_letter) {
                    $('#representative_letter_attach').prop('href', 'storage/' + res.issue.representative_letter);
                    $('#representative_letter_attach').show();
                } else {
                    $('#representative_letter_attach').prop('href', '');
                    $('#representative_letter_attach').hide();
                }

                if (res.issue.bod_resolution) {
                    $('#bod_resolution_attach').prop('href', 'storage/' + res.issue.bod_resolution);
                    $('#bod_resolution_attach').show();
                } else {
                    $('#bod_resolution_attach').prop('href', '');
                    $('#bod_resolution_attach').hide();
                }

                if (res.issue.cover_letter) {
                    $('#cover_letter_attach').prop('href', 'storage/' + res.issue.bod_resolution);
                    $('#cover_letter_attach').show();
                } else {
                    $('#cover_letter_attach').prop('href', '');
                    $('#cover_letter_attach').hide();
                }

                if (res.issue.transfer_share_business) {
                    $('#transfer_share_business_attach').prop('href', 'storage/' + res.issue.transfer_share_business);
                    $('#transfer_share_business_attach').show();
                } else {
                    $('#transfer_share_business_attach').prop('href', '');
                    $('#transfer_share_business_attach').hide();
                }

                if (res.issue.other_attachments) {
                    $('#other_attachments_attach').prop('href', 'storage/' + res.issue.other_attachments);
                    $('#other_attachments_attach').show();
                } else {
                    $('#other_attachments_attach').prop('href', '');
                    $('#other_attachments_attach').hide();
                }

                $('#issue_update').val(res.issue.id);
                $('#issue_modal').show();
            }
        })
    });
    $('#radio_issue_data').prop('checked', true).change(); //default radio checked

    $(document).on('change', 'input[name="radio_issue_tab"]', function(){
        if ($(this).attr('id') === 'radio_issue_data') {
            $('#issue_data').removeClass('hidden');
            $('#remark_body').addClass('hidden');
        } else if ($(this).attr('id') === 'radio_issue_remark') {
            $('#remark_body').removeClass('hidden');
            $('#issue_data').addClass('hidden');
        }
    });

    $('#issue_update').on('click', function () {
        var issue_id = $(this).val();
        var form = document.getElementById('issue_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/issue-update/' + issue_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#radio_issue_data').prop('checked', true).change();
                const condition = $(this).data('condition');
                if (condition == 3) {
                    $('#radio-tab').removeClass('hidden');
                    $('#issue_save').addClass('hidden');
                    $('#issue_update, #issue_delete').removeClass('hidden');
                } else {
                    $('#radio-tab').addClass('hidden');
                    $('#issue_update, #issue_delete, #issue_save').addClass('hidden');
                }
                $('#issue_message').html(`
                <div class="fixed inset-0 flex items-center justify-center z-30 bg-gray-600 bg-opacity-50">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <div class="flex items-center">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="sr-only">Info</span>
                            <div class="ml-3 text-sm font-medium text-green-800 font-arial" id="modalMessage">
                                ${res.message}
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="button" id="close_issue_msg" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-arial">Close</button>
                        </div>
                    </div>
                </div>
                `);7
                $('#issue_error').html('');
                // $('#issue_subject').val(res.issue.subject);
                $('#issue').val(res.issue.issue);
                if (res.issue.presented_letter) {
                    $('#presented_letter_attach').prop('href', 'storage/' + res.issue.presented_letter);
                    $('#presented_letter_attach').show();
                    $('#presented_no_attach').hide();
                } else {
                    $('#presented_letter_attach').prop('href', '');
                    $('#presented_letter_attach, #presented_letter').hide();
                    $('#presented_no_attach').show();
                }

                if (res.issue.representative_letter) {
                    $('#representative_letter_attach').prop('href', 'storage/' + res.issue.representative_letter);
                    $('#representative_letter_attach').show();
                    $('#representative_no_attach').hide();
                } else {
                    $('#representative_letter_attach').prop('href', '');
                    $('#representative_letter_attach, #representative_letter').hide();
                    $('#representative_no_attach').show();
                }

                if (res.issue.bod_resolution) {
                    $('#bod_resolution_attach').prop('href', 'storage/' + res.issue.bod_resolution);
                    $('#bod_resolution_attach').show();
                    $('#bod_no_attach').hide();
                } else {
                    $('#bod_resolution_attach').prop('href', '');
                    $('#bod_resolution_attach, #bod_resolution').hide();
                    $('#bod_no_attach').show();
                }

                if (res.issue.cover_letter) {
                    $('#cover_letter_attach').prop('href', 'storage/' + res.issue.bod_resolution);
                    $('#cover_letter_attach').show();
                    $('#cover_letter_no_attach').hide();
                } else {
                    $('#cover_letter_attach').prop('href', '');
                    $('#cover_letter_attach, #cover_letter').hide();
                    $('#cover_letter_no_attach').show();
                }

                if (res.issue.transfer_share_business) {
                    $('#transfer_share_business_attach').prop('href', 'storage/' + res.issue.transfer_share_business);
                    $('#transfer_share_business_attach').show();
                    $('#transfer_share_business_no_attach').hide();
                } else {
                    $('#transfer_share_business_attach').prop('href', '');
                    $('#transfer_share_business_attach, #transfer_share_business').hide();
                    $('#transfer_share_business_no_attach').show();
                }

                if (res.issue.other_attachments) {
                    $('#other_attachments_attach').prop('href', 'storage/' + res.issue.other_attachments);
                    $('#other_attachments_attach').show();
                    $('#other_attachments_no_attach').hide();
                } else {
                    $('#other_attachments_attach').prop('href', '');
                    $('#other_attachments_attach, #other_attachments').hide();
                    $('#other_attachments_no_attach').show();
                }

                if ($('#all').is(':checked')) {
                    issueRender();
                } else if($('#reply').is(':checked')){
                    reply_render();
                } else if ($('#inprocess').is(':checked')) {
                    inprocess_render();
                } else if ($('#approve').is(':checked')) {
                    approve_render();
                } else if ($('#delete').is(':checked')) {
                    delete_render();
                }
                issues_count();
                reply_count();
                inprocess_count();
                approve_count();
                delete_count();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#issue_message').html('');
                    $('#issue_error').html(`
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

    //fetch
    function issueRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-issues',
            success: function (res) {
                $('.issue_table_wrapper').html(res);
            }
        });
    };

    //delete
    $(document).on('click', '#issue_delete', function (e) {
        const issue_id = $(this).val();
        e.preventDefault()
        $('#issue_modal').hide();
        $('#radio_issue_data').prop('checked', true).change();
        $('#issue_reject_modal').show();
        $('#issue_yes').val(issue_id);
    });

    $('#issue_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/issue-delete/' + delete_id,
            success: function (res) {
                $('#issue-del-msg').show();
                $('.issue_del_alert').html(res.message);
                $('#issue_reject_modal').hide();
                if ($('#all').is(':checked')) {
                    issueRender();
                } else if($('#reply').is(':checked')){
                    reply_render();
                } else if ($('#inprocess').is(':checked')) {
                    inprocess_render();
                } else if ($('#approve').is(':checked')) {
                    approve_render();
                } else if ($('#delete').is(':checked')) {
                    delete_render();
                }
                issues_count();
                reply_count();
                inprocess_count();
                approve_count();
                delete_count();
            }
        });
    });

    $('#issue_no, #issue_noIcon').click(function () {
        $('#issue_reject_modal').hide();
    });

    // pagination
    $(document).on('click', '.issue_pagination a', function (e) {
        e.preventDefault();
        const all = $('#all').is(':checked');
        const inprocess = $('#inprocess').is(':checked');
        const reply = $('#reply').is(':checked');
        const approve = $('#approve').is(':checked');
        const del = $('#delete').is(':checked');
        if (all) {
            $('.issue_pagination').data('condition', 'all');
        } else if (inprocess) {
            $('.issue_pagination').data('condition', 'inprocess');
        } else if (reply) {
            $('.issue_pagination').data('condition', 'reply');
        } else if (approve) {
            $('.issue_pagination').data('condition', 'approve');
        } else if (del) {
            $('.issue_pagination').data('condition', 'delete');
        }
        let issue_condition = $('.issue_pagination').data('condition');
        let issue_page = $(this).attr('href').split('page=')[1]
        issue_record(issue_page, issue_condition)
    });

    function issue_record(issue_page, issue_condition) {
        console.log(issue_condition);
        $.ajax({
            url: "/issue-paginate?page=" + issue_page,
            data: {'condition' : issue_condition},
            success: function (res) {
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    //attachpreview
    letters.forEach((letter) => {
        $(letter).change((e) => {
            var file = e.target.files[0];
            if (file) {
                var fileURL = URL.createObjectURL(file);
                $(`${letter}_attach, ${letter}_attach_del`).show();
                $(`${letter}_attach`).prop('href', fileURL);
            }
        })
        $(letter + '_attach_del').click(() => {
            $(letter).val('');
            $(`${letter}_attach`).prop('href', '');
            $(`${letter}_attach, ${letter}_attach_del`).hide();
        });
    });
})
