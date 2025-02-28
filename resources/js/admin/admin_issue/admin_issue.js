$(document).ready(function(){
    $('#error_message_subit_admin_id').html('');
    $('#radio_issue_data').prop('checked', true).change(); //default radio checked
    var admin_type_id = $('#admin_type_id').val();
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '.issue_view', function () {
        $('#error_message_subit_admin_id').html('');

        var issue_id = $(this).val();
        let condition = $(this).data('condition');
        let admin_type = $(this).data('admin');
        let case_officer_id = $(this).data('co');
        let admin_id = $(this).data('admin_id');
        let submitted_admin = $(this).data('submitted_admin');
        let sentback_admin = $(this).data('sentback_admin');
        let reapply_admin = $(this).data('reapply_admin');


        if (condition == 1 && (admin_type == 2 || admin_type == 1 || admin_type == 4)) { //applied & in process
            $('#issue_assign_btn , #issue_delete_btn').val(issue_id);
            $('#issue_assign_btn').removeClass('hidden');
            $('#issue_delete_btn').removeClass('hidden');

            $('#issue_sendback_btn, #issue_approve_btn, #issue_submit_btn, #issue_reply_btn').addClass('hidden');
        } else if (condition == 7 && (admin_type == 1 || admin_type == 4 || admin_type == 5 || admin_type == 6)) { //assign
            if (admin_id == case_officer_id) {
                $('#issue_submit_btn, #issue_approve_btn, #issue_delete_btn, #issue_reply_btn').val(issue_id);
                $('#issue_submit_btn, #issue_approve_btn, #issue_delete_btn, #issue_reply_btn').removeClass('hidden');
                $('#issue_sendback_btn, #issue_assign_btn').addClass('hidden');
            } else {
                $('#issue_sendback_btn, #issue_approve_btn, #issue_submit_btn, #issue_delete_btn, #issue_reply_btn, #issue_assign_btn').addClass('hidden');
            }
        } else if (condition == 6 && submitted_admin == admin_id) { //submit
            if (admin_type == 2) {
                $('#issue_approve_btn, #issue_reply_btn, #issue_delete_btn, #issue_sendback_btn').val(issue_id);
                $('#issue_approve_btn, #issue_reply_btn, #issue_delete_btn, #issue_sendback_btn').removeClass('hidden');
                $('#issue_submit_btn, #issue_assign_btn').addClass('hidden');
            } else {
                $('#issue_approve_btn, #issue_reply_btn, #issue_submit_btn, #issue_delete_btn, #issue_sendback_btn').val(issue_id);
                $('#issue_approve_btn, #issue_reply_btn, #issue_submit_btn, #issue_delete_btn, #issue_sendback_btn').removeClass('hidden');
                $('#issue_assign_btn').addClass('hidden');
            }
        } else if ((condition == 5) && case_officer_id == admin_id) { //sendback
            $('#issue_submit_btn, #issue_approve_btn, #issue_delete_btn, #issue_reply_btn').val(issue_id);
            $('#issue_submit_btn, #issue_approve_btn, #issue_delete_btn, #issue_reply_btn').removeClass('hidden');
            $('#issue_sendback_btn, #issue_assign_btn').addClass('hidden');
        } else if((condition == 8) && reapply_admin == admin_id) { //reapply
            if (admin_type == 2) {
                $('#issue_sendback_btn, #issue_approve_btn, #issue_delete_btn, #issue_reply_btn').val(issue_id);
                $('#issue_sendback_btn, #issue_approve_btn, #issue_delete_btn, #issue_reply_btn').removeClass('hidden');
                $('#issue_submit_btn, #issue_assign_btn').addClass('hidden');
            } else {
                $('#issue_submit_btn, #issue_approve_btn, #issue_delete_btn, #issue_reply_btn').val(issue_id);
                $('#issue_submit_btn, #issue_approve_btn, #issue_delete_btn, #issue_reply_btn').removeClass('hidden');
                $('#issue_sendback_btn, #issue_assign_btn').addClass('hidden');
            }
        } else {
            $('#issue_approve_btn, #issue_reply_btn, #issue_submit_btn, #issue_sendback_btn, #issue_assign_btn, #issue_delete_btn').addClass('hidden');
        }

        const nameLabel = $('#admin_remark_body').data('name');
        const statusLabel =  $('#admin_remark_body').data('status');
        const remarkLabel =  $('#admin_remark_body').data('remark');
        const created_at = $('#admin_remark_body').data('created_at');
        $.ajax({
            method: 'GET',
            url: '/ad_issue_view/' + issue_id,
            success: function (res) {
                $('#admin_remark_body').html('');
                if (res.issue_remark && res.issue_remark.length > 0) {
                    res.issue_remark.forEach(remark => {
                        const createdDate = new Date(remark.created_at); // Convert the string to a Date object
                        const formattedDate = createdDate.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
                        const formattedTime = createdDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true });
                        const remarkHTML = `
                            <div class="bg-white shadow-md rounded-lg p-6 w-full mt-2">
                                <div class="mb-6">
                                    <label class="text-gray-600 text-sm font-arial" for="name">${nameLabel}</label>
                                    <p class="text-lg font-semibold font-arial user_name">${remark.user ? remark.user.name : '-'}</p>
                                </div>
                                <div class="mb-6">
                                    <label class="text-gray-600 text-sm font-arial" for="status">${statusLabel}</label>
                                    <span class="text-sm font-semibold uppercase badge bg-green-500 text-white py-1 px-2 rounded-lg font-arial con_status_data">${remark.condition_status.name}</span>
                                </div>
                                <div class="mb-6">
                                    <label class="text-gray-600 text-sm font-arial" for="remark">${remarkLabel}</label>
                                    <p class="text-sm leading-6 font-arial issue_remark_data">${remark.remark}</p>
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
                        $('#admin_remark_body').append(remarkHTML);
                    });
                } else {
                    $('#admin_remark_body').html(`
                        <div class="bg-white shadow-md rounded-lg p-6 w-full mt-2">
                            <div>
                                <label class="text-gray-600 text-sm font-arial font-semibold">No Remarks!</label>
                            </div>
                        </div>
                    `);
                }

                // $('#issue_subject').val(res.issue.subject);
                $('#issue').val(res.issue.issue);

                if (res.issue.presented_letter) {
                    $('#presented_letter_attach').prop('href', 'storage/' + res.issue.presented_letter);
                    $('#presented_letter_attach').show();
                    $('#presented_letter_no_attach').hide();
                } else {
                    $('#presented_letter_no_attach').show();
                    $('#presented_letter_attach').hide();
                }

                if (res.issue.representative_letter){
                    $('#representative_letter_attach').prop('href', 'storage/' + res.issue.representative_letter);
                    $('#representative_letter_attach').show();
                    $('#representative_letter_no_attach').hide();
                } else {
                    $('#representative_letter_no_attach').show();
                    $('#representative_letter_attach').hide();
                }

                if (res.issue.bod_resolution){
                    $('#bod_resolution_attach').prop('href', 'storage/' + res.issue.bod_resolution);
                    $('#bod_resolution_attach').show();
                    $('#bod_resolution_no_attach').hide();
                } else {
                    $('#bod_resolution_no_attach').show();
                    $('#bod_resolution_attach').hide();
                }

                if (res.issue.cover_letter){
                    $('#cover_letter_attach').prop('href', 'storage/' + res.issue.cover_letter);
                    $('#cover_letter_attach').show();
                    $('#cover_letter_no_attach').hide();
                } else {
                    $('#cover_letter_no_attach').show();
                    $('#cover_letter_attach').hide();
                }

                if (res.issue.transfer_share_business){
                    $('#transfer_share_business_attach').prop('href', 'storage/' + res.issue.transfer_share_business);
                    $('#transfer_share_business_attach').show();
                    $('#transfer_share_business_no_attach').hide();
                } else {
                    $('#transfer_share_business_no_attach').show();
                    $('#transfer_share_business_attach').hide();
                }

                if (res.issue.other_attachments){
                    $('#other_attachments_attach').prop('href', 'storage/' + res.issue.other_attachments);
                    $('#other_attachments_attach').show();
                    $('#other_attachments_no_attach').hide();
                } else {
                    $('#other_attachments_no_attach').show();
                    $('#other_attachments_attach').hide();
                }

                $('#issue_modal').show();
            }
        })
    });

    $(document).on('click', '.issue_delete', function () {
        const issue_id = $(this).val();
        let hard_del = $(this).data('del');
        $('#issue_reject_modal').show()
        $('.issue_del_yes').val(issue_id);
        $('.issue_del_yes').data('del', hard_del);
    });

    //radio tab switch
    $(document).on('change', 'input[name="radio_issue_tab"]', function(){
        if ($(this).attr('id') === 'radio_issue_data') {
            $('#issue_data').removeClass('hidden');
            $('#admin_remark_body').addClass('hidden');
        } else if ($(this).attr('id') === 'radio_issue_remark') {
            $('#admin_remark_body').removeClass('hidden');
            $('#issue_data').addClass('hidden');
        }
    });

    $('#issue_close, #issue_close_btn').on('click', function () {
        $('#issue_modal').hide();
        $('#radio_issue_data').prop('checked', true).change();
    });

    //search
    $(document).on('input', '#admin_issue_SearchInput', function (){
        let form = document.getElementById('admin_issue_filter_form');
        let formData = new FormData(form);
        $.ajax({
            type: "POST",
            url: "/issue_filter",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response)
            {
                $(".issue_table_wrapper").html(response);
            }
        });
    });
    //submit
    $(document).on('click', '.issue_submit', function (){
        $('#submit_admin_id').val('').trigger('change');
        $('.case_officer_wrapper').show();
        $('#issue_modal').hide();
        $('#issue_yes').data('condition', '');
        $('#issue_yes').val('');
        let condition_status = $(this).data('submit');
        let issue_id = $(this).val();
        let submitText = $('#confirm_msg').data('submit');
        $('#issue_yes').val(issue_id);
        $('#issue_yes').data('condition', condition_status);
        $('#issue_confirm_modal').show();
        $('#confirm_msg').html(submitText);
    });

    $(document).on('click', '#issue_yes', function (e){
        e.preventDefault();
        let issue_id = $(this).val();
        let submitted_admin_id = $('#submit_admin_id').val();
        let sentback_admin_id = $('#sentback_admin_id').val();
        let admin_remark = $('#ad_remark').val();
        let condition_status = $('#issue_yes').data('condition');
        $('#assign_choice, #submit_choice, #sentback_choice').trigger('change');
        let assign_choice = $('#assign_choice').val();
        let submit_choice = $('#submit_choice').val();
        let sentback_choice = $('#sentback_choice').val();
        
        if (condition_status == 6 ) { //submit status = 6
            if(submitted_admin_id == ''){
                $('#error_message_subit_admin_id').html('Select a Case Officer')
               return
       
               }
            $.ajax({
                method: 'POST',
                url: '/issue-submit/' + issue_id,
                data: {'remark' : admin_remark, 'submitted_admin_id' : submitted_admin_id, 'sentback_admin_id' : sentback_admin_id},
                success: function (res) {
                    $('#issue_message').html(`
                    <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${res.message}
                        </div>
                        <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                            <span class="sr-only">Close</span>
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>
                    `);
                    $('#issue_error').html('');
                    if ($('#all').is(':checked')) {
                        ad_issue_Render();
                    } else if($('#reply').is(':checked')){
                        ad_reply_render();
                    } else if ($('#inprocess').is(':checked')) {
                        ad_inprocess_render();
                    } else if ($('#approve').is(':checked')) {
                        ad_approve_render();
                    } else if ($('#delete').is(':checked')) {
                        ad_delete_render();
                    } else if ($('#submit').is(':checked')) {
                        ad_submit_render(submit_choice);
                    } else if($('#sendback').is(':checked')){
                        ad_sendback_render(sentback_choice);
                    } else if($('#assign').is(':checked')){
                        ad_assign_render(assign_choice);
                    } else if($('#reapply').is(':checked')){
                        ad_reapply_render();
                    }
                    ad_issue_count();
                    ad_reply_count();
                    ad_reapply_count();
                    ad_inprocess_count();
                    ad_approve_count();
                    ad_delete_count();
                    ad_submit_count(submit_choice);
                    ad_sendback_count(sentback_choice);
                    ad_assign_count(assign_choice);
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
                                <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </button>
                            </div>
                        `);
                    }
                    else {
                        console.log('Error occurred:', textStatus, errorThrown);
                    }
                }
            });
        } else if (condition_status == 5){ //sendback status = 5
            $.ajax({
                method: 'POST',
                url: '/issue-sendback/' + issue_id,
                data: {'remark' : admin_remark},
                success: function (res) {
                    $('#issue_message').html(`
                    <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${res.message}
                        </div>
                        <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                            <span class="sr-only">Close</span>
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>
                    `);
                    $('#issue_error').html('');
                    if ($('#all').is(':checked')) {
                        ad_issue_Render();
                    } else if($('#reply').is(':checked')){
                        ad_reply_render();
                    } else if ($('#inprocess').is(':checked')) {
                        ad_inprocess_render();
                    } else if ($('#approve').is(':checked')) {
                        ad_approve_render();
                    } else if ($('#delete').is(':checked')) {
                        ad_delete_render();
                    } else if ($('#submit').is(':checked')) {
                        ad_submit_render(submit_choice);
                    } else if($('#sendback').is(':checked')){
                        ad_sendback_render(sentback_choice);
                    } else if($('#assign').is(':checked')){
                        ad_assign_render(assign_choice);
                    } else if($('#reapply').is(':checked')){
                        ad_reapply_render();
                    }
                    ad_issue_count();
                    ad_reply_count();
                    ad_reapply_count();
                    ad_inprocess_count();
                    ad_approve_count();
                    ad_delete_count();
                    ad_submit_count(submit_choice);
                    ad_sendback_count(sentback_choice);
                    ad_assign_count(assign_choice);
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
                                <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </button>
                            </div>
                        `);
                    }
                    else {
                        console.log('Error occurred:', textStatus, errorThrown);
                    }
                }
            });
        } else if (condition_status == 2){ //approve status = 2
            $.ajax({
                method: 'POST',
                url: '/issue-approve/' + issue_id,
                data: {'remark' : admin_remark},
                success: function (res) {
                    $('#issue_message').html(`
                    <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${res.message}
                        </div>
                        <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                            <span class="sr-only">Close</span>
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>
                    `);
                    $('#issue_error').html('');
                    if ($('#all').is(':checked')) {
                        ad_issue_Render();
                    } else if($('#reply').is(':checked')){
                        ad_reply_render();
                    } else if ($('#inprocess').is(':checked')) {
                        ad_inprocess_render();
                    } else if ($('#approve').is(':checked')) {
                        ad_approve_render();
                    } else if ($('#delete').is(':checked')) {
                        ad_delete_render();
                    } else if ($('#submit').is(':checked')) {
                        ad_submit_render(submit_choice);
                    } else if($('#sendback').is(':checked')){
                        ad_sendback_render(sentback_choice);
                    } else if($('#assign').is(':checked')){
                        ad_assign_render(assign_choice);
                    } else if($('#reapply').is(':checked')){
                        ad_reapply_render();
                    }
                    ad_issue_count();
                    ad_reply_count();
                    ad_reapply_count();
                    ad_inprocess_count();
                    ad_approve_count();
                    ad_delete_count();
                    ad_submit_count(submit_choice);
                    ad_sendback_count(sentback_choice);
                    ad_assign_count(assign_choice);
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
                                <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </button>
                            </div>
                        `);
                    }
                    else {
                        console.log('Error occurred:', textStatus, errorThrown);
                    }
                }
            });
        } else if (condition_status == 3){ //reply status = 3
            $.ajax({
                method: 'POST',
                url: '/issue-reply/' + issue_id,
                data: {'remark' : admin_remark},
                success: function (res) {
                    $('#issue_message').html(`
                    <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${res.message}
                        </div>
                        <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                            <span class="sr-only">Close</span>
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>
                    `);
                    $('#issue_error').html('');
                    if ($('#all').is(':checked')) {
                        ad_issue_Render();
                    } else if($('#reply').is(':checked')){
                        ad_reply_render();
                    } else if ($('#inprocess').is(':checked')) {
                        ad_inprocess_render();
                    } else if ($('#approve').is(':checked')) {
                        ad_approve_render();
                    } else if ($('#delete').is(':checked')) {
                        ad_delete_render();
                    } else if ($('#submit').is(':checked')) {
                        ad_submit_render(submit_choice);
                    } else if($('#sendback').is(':checked')){
                        ad_sendback_render(sentback_choice);
                    } else if($('#assign').is(':checked')){
                        ad_assign_render(assign_choice);
                    } else if($('#reapply').is(':checked')){
                        ad_reapply_render();
                    }
                    ad_issue_count();
                    ad_reply_count();
                    ad_reapply_count();
                    ad_inprocess_count();
                    ad_approve_count();
                    ad_delete_count();
                    ad_submit_count(submit_choice);
                    ad_sendback_count(sentback_choice);
                    ad_assign_count(assign_choice);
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
                                <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                </button>
                            </div>
                        `);
                    }
                    else {
                        console.log('Error occurred:', textStatus, errorThrown);
                    }
                }
            });
        }
        $('#ad_remark').val('');
        $('#issue_confirm_modal').hide();
    });

    $(document).on('click', '#issue_assign_yes', function(e){
        e.preventDefault();
        let co_id = $('#co_id').val();
        let issue_id = $(this).val();
        $('#assign_choice, #submit_choice, #sentback_choice').trigger('change');
        let assign_choice = $('#assign_choice').val();
        let submit_choice = $('#submit_choice').val();
        let sentback_choice = $('#sentback_choice').val();
        $.ajax({
            method: 'POST',
            url: '/issue-assign/' + issue_id,
            data: {'co_id' : co_id},
            success: function (res) {
                $('#issue_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${res.message}
                    </div>
                    <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                        <span class="sr-only">Close</span>
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                `);
                $('#issue_error').html('');
                $('#issue_message').show();
                if ($('#all').is(':checked')) {
                    ad_issue_Render();
                } else if($('#reply').is(':checked')){
                    ad_reply_render();
                } else if ($('#inprocess').is(':checked')) {
                    ad_inprocess_render();
                } else if ($('#approve').is(':checked')) {
                    ad_approve_render();
                } else if ($('#delete').is(':checked')) {
                    ad_delete_render();
                } else if ($('#submit').is(':checked')) {
                    ad_submit_render(submit_choice);
                } else if($('#sendback').is(':checked')){
                    ad_sendback_render(sentback_choice);
                } else if($('#assign').is(':checked')){
                    ad_assign_render(assign_choice);
                } else if($('#reapply').is(':checked')){
                    ad_reapply_render();
                }
                ad_issue_count();
                ad_reply_count();
                ad_reapply_count();
                ad_inprocess_count();
                ad_approve_count();
                ad_delete_count();
                ad_submit_count(submit_choice);
                ad_sendback_count(sentback_choice);
                ad_assign_count(assign_choice);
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
                            <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                                <span class="sr-only">Close</span>
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </button>
                        </div>
                    `);
                    $('#issue_error').show();
                }
                else {
                    console.log('Error occurred:', textStatus, errorThrown);
                }
            }
        });
        $('#co_id').val('');
        $('#issue_assign_confirm_modal').hide();
    });

    //alert
    $(document).on('click', '#issue-close', function () {
        $('#issue_message, #issue_error').slideUp(400);
    });

    //modal close

    $('#issue_noIcon, #issue_no').on('click', function () {
        $('#ad_remark').val('');
        $('#co_id').val('');
        $('#issue_confirm_modal, #issue_reject_modal').hide();
    });

    //assign modal close
    $('#issue_assign_noIcon, #issue_assign_no').on('click', function () {
        $('#co_id').val('');
        $('#issue_assign_confirm_modal').hide();
    });

    //fetch
    function ad_issue_Render() {
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_issues',
            success: function (res) {
                $('.issue_table_wrapper').html(res);
            }
        });
    };

    function ad_submit_render(choice){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_submit',
            data: {choice: choice},
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_sendback_render(choice){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_sendback',
            data: {choice: choice},
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_approve_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_approve',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_inprocess_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_inprocess',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_delete_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_delete',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_reply_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_reply',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_reapply_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_reapply',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_assign_render(choice){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_assign',
            data: {choice: choice},
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_issue_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_issues_count',
            success: function(res){
                $('#all_count').html(res);
            }
        });
    }

    function ad_submit_count(choice){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_submit_count',
            data: {choice: choice},
            success: function(res){
                $('#submit_count').html(res);
            }
        });
    }

    function ad_sendback_count(choice){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_sendback_count',
            data: {choice: choice},
            success: function(res){
                $('#sendback_count').html(res);
            }
        });
    }

    function ad_inprocess_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_inprocess_count',
            success: function(res){
                $('#inprocess_count').html(res);
            }
        });
    }

    function ad_approve_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_approve_count',
            success: function(res){
                $('#approve_count').html(res);
            }
        });
    }

    function ad_delete_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_delete_count',
            success: function(res){
                $('#delete_count').html(res);
            }
        });
    }

    function ad_reply_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_reply_count',
            success: function(res){
                $('#reply_count').html(res);
            }
        });
    }

    function ad_reapply_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_reapply_count',
            success: function(res){
                $('#reapply_count').html(res);
            }
        });
    }

    function ad_assign_count(choice){
        $.ajax({
            method: 'GET',
            url: '/fetch_ad_assign_count',
            data: {choice: choice},
            success: function(res){
                $('#assign_count').html(res);
            }
        })
    }

    //tabs
    $(document).on('change', 'input[name="issue_condition"]', function () {
        const conditions = [
            { key: 'all', selector: '#all', action: ad_issue_Render },
            { key: 'inprocess', selector: '#inprocess', action: ad_inprocess_render },
            { key: 'reply', selector: '#reply',  action: ad_reply_render},
            { key: 'reapply', selector: '#reapply',  action: ad_reapply_render},
            { key: 'approve', selector: '#approve', action: ad_approve_render },
            { key: 'delete', selector: '#delete', action: ad_delete_render },
            { key: 'submit', selector: '#submit', action: function () {
                if (admin_type_id == 2 || admin_type_id == 6) {
                    $('#submit_choice_div').addClass('hidden');
                } else {
                    $('#submit_choice_div').removeClass('hidden');
                }
                $('#submit_choice').trigger('change');
            }},
            { key: 'sendback', selector: '#sendback', action: function () {
                if (admin_type_id == 2 || admin_type_id == 6) {
                    $('#sentback_choice_div').addClass('hidden');
                } else {
                    $('#sentback_choice_div').removeClass('hidden');
                }
                $('#sentback_choice').trigger('change');
            }},
            { key: 'assign', selector: '#assign', action: function () {
                if (admin_type_id == 2 || admin_type_id == 6 || admin_type_id == 5) {
                    $('#assign_choice_div').addClass('hidden');
                } else {
                    $('#assign_choice_div').removeClass('hidden');
                }
                $('#assign_choice').trigger('change');
            }}
        ];

        $('#assign_choice_div, #submit_choice_div, #sentback_choice_div').addClass('hidden');

        conditions.forEach(condition => {
            if ($(condition.selector).is(':checked')) {
                condition.action();
            }
        });
    }).trigger('change');

    $('#all').prop('checked', true).change();

    $('#assign_choice').on('change', function(){
        const assignChoice = $(this).val();
        ad_assign_render(assignChoice);
        ad_assign_count(assignChoice);
    })

    $('#submit_choice').on('change', function(){
        const submitChoice = $(this).val();
        ad_submit_render(submitChoice);
        ad_submit_count(submitChoice);
    })

    $('#sentback_choice').on('change', function(){
        const sentbackChoice = $(this).val();
        ad_sendback_render(sentbackChoice);
        ad_sendback_count(sentbackChoice);
    })

    //sendback
    $(document).on('click', '.issue_sendback', function(){
        $('.case_officer_wrapper').hide();
        $('#issue_modal').hide();
        $('#issue_yes').data('condition', '');
        $('#issue_yes').val('');
        let condition_status = $(this).data('sendback');
        let issue_id = $(this).val();
        let sendbackText = $('#confirm_msg').data('sendback');
        $('#issue_yes').val(issue_id);
        $('#confirm_msg').html(sendbackText);
        $('#issue_yes').data('condition', condition_status);
        $('#issue_confirm_modal').show();
    });

    //assign
    $(document).on('click', '.issue_assign', function(){
        $('#issue_modal').hide();
        $('#issue_assign_yes').val('');
        let issue_id = $(this).val();
        $('#issue_assign_yes').val(issue_id);
        $('#issue_assign_confirm_modal').show();
    });

    //approve
    $(document).on('click', '.issue_approve', function(){
        $('.case_officer_wrapper').hide();
        $('#issue_modal').hide();
        $('#issue_yes').data('condition', '');
        $('#issue_yes').val('');
        let condition_status = $(this).data('approve');
        let issue_id = $(this).val();
        let approveText = $('#confirm_msg').data('approve');
        $('#issue_yes').val(issue_id);
        $('#confirm_msg').html(approveText);
        $('#issue_yes').data('condition', condition_status);
        $('#issue_confirm_modal').show();
    });

    //reply
    $(document).on('click', '.issue_reply', function(){
        $('.case_officer_wrapper').hide();
        $('#issue_modal').hide();
        $('#issue_yes').data('condition', '');
        $('#issue_yes').val('');
        let condition_status = $(this).data('reply');
        let issue_id = $(this).val();
        let replyText = $('#confirm_msg').data('reply');
        $('#issue_yes').val(issue_id);
        $('#confirm_msg').html(replyText);
        $('#issue_yes').data('condition', condition_status);
        $('#issue_confirm_modal').show();
    });

    // pagination
    $(document).on('click', '.issue_pagination a', function (e) {
        e.preventDefault();
        const all = $('#all').is(':checked');
        const inprocess = $('#inprocess').is(':checked');
        const reply = $('#reply').is(':checked');
        const reapply = $('#reapply').is(':checked');
        const approve = $('#approve').is(':checked');
        const del = $('#delete').is(':checked');
        const submit = $('#submit').is(':checked');
        const sendback = $('#sendback').is(':checked');
        const assign = $('#assign').is(':checked');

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
        } else if (submit) {
            $('.issue_pagination').data('condition', 'submit');
        } else if (sendback) {
            $('.issue_pagination').data('condition', 'sendback');
        } else if (assign) {
            $('.issue_pagination').data('condition', 'assign');
        } else if (reapply) {
            $('.issue_pagination').data('condition', 'reapply');
        }
        let issue_condition = $('.issue_pagination').data('condition');
        let issue_page = $(this).attr('href').split('page=')[1]
        issue_record(issue_page, issue_condition)
    });

    function issue_record(issue_page, issue_condition) {
        $.ajax({
            url: "/admin-issue-paginate?page=" + issue_page,
            data: {'condition' : issue_condition},
            success: function (res) {
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    //delete
    $(document).on('click', '#issue_delete_btn', function (e) {
        const issue_id = $(this).val();
        e.preventDefault()
        $('#issue_modal').hide();
        $('#radio_issue_data').prop('checked', true).change();
        $('#issue_reject_modal').show();
        $('.issue_del_yes').val(issue_id);
    });

    $('#issue_del_no, #issue_del_noIcon').click(function () {
        $('#issue_reject_modal').hide();
    });

    $(document).on('click', '.issue_del_yes', function () {
        let issue_id = $('.issue_del_yes').val();
        let del_state = $(this).data('del');
        $('#assign_choice, #submit_choice, #sentback_choice').trigger('change');
        let assign_choice = $('#assign_choice').val();
        let submit_choice = $('#submit_choice').val();
        let sentback_choice = $('#sentback_choice').val();
        $.ajax({
            method: 'DELETE',
            url: (del_state == false ? '/issue-destroy/' : '/issue-hard-del/') + issue_id,
            success: function (res) {
                $('#issue_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${res.message}
                    </div>
                    <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                        <span class="sr-only">Close</span>
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                `);
                $('#issue_error').html('');
                $('#issue_reject_modal').hide();
                if ($('#all').is(':checked')) {
                    ad_issue_Render();
                } else if($('#reply').is(':checked')){
                    ad_reply_render();
                } else if ($('#inprocess').is(':checked')) {
                    ad_inprocess_render();
                } else if ($('#approve').is(':checked')) {
                    ad_approve_render();
                } else if ($('#delete').is(':checked')) {
                    ad_delete_render();
                } else if ($('#submit').is(':checked')) {
                    ad_submit_render(submit_choice);
                } else if($('#sendback').is(':checked')){
                    ad_sendback_render(sentback_choice);
                } else if($('#assign').is(':checked')){
                    ad_assign_render(assign_choice);
                } else if($('#reapply').is(':checked')){
                    ad_reapply_render();
                }
                ad_issue_count();
                ad_reply_count();
                ad_reapply_count();
                ad_inprocess_count();
                ad_approve_count();
                ad_delete_count();
                ad_submit_count(submit_choice);
                ad_sendback_count(sentback_choice);
                ad_assign_count(assign_choice);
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
                            <button type="button" id="issue-close" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 bg-green-50 text-green-500 hover:bg-green-200" data-dismiss-target="#detail-msg" aria-label="Close">
                                <span class="sr-only">Close</span>
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </button>
                        </div>
                    `);
                }
                else {
                    console.log('Error occurred:', textStatus, errorThrown);
                }
            }
        });
    })
});
