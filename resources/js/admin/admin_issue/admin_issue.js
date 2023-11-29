$(document).ready(function(){
    $('#radio_issue_data').prop('checked', true).change(); //default radio checked
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '.issue_view', function () {
        var issue_id = $(this).val();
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
                                    <p class="text-lg font-semibold font-arial user_name">${remark.user.name}</p>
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

                $('#issue_subject').val(res.issue.subject);
                $('#issue').val(res.issue.issue);
                $('#presented_letter_attach').prop('href', 'storage/' + res.issue.presented_letter);
                $('#representative_letter_attach').prop('href', 'storage/' + res.issue.representative_letter);
                $('#bod_resolution_attach').prop('href', 'storage/' + res.issue.bod_resolution);
                $('#issue_modal').show();
            }
        })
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
    $(document).on('click', '#filter', function (e){
        e.preventDefault();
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

    $(document).on('click', '.issue_submit', function (){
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
        let admin_remark = $('#ad_remark').val();
        let condition_status = $('#issue_yes').data('condition');
        if (condition_status == 6 ) { //submit status = 6
            $.ajax({
                method: 'POST',
                url: '/issue-submit/' + issue_id,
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
                    `);7
                    $('#issue_error').html('');
                    if ($('#submitted').is(':checked')) {
                        ad_submit_render();
                    } else if($('#sentback').is(':checked')){
                        ad_sendback_render();
                    } else {
                        ad_issue_Render();
                    }
                    ad_submit_count();
                    ad_sendback_count();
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
                    `);7
                    $('#issue_error').html('');
                    if ($('#submitted').is(':checked')) {
                        ad_submit_render();
                    } else if($('#sentback').is(':checked')){
                        ad_sendback_render();
                    } else {
                        ad_issue_Render();
                    }
                    ad_submit_count();
                    ad_sendback_count();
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
                    `);7
                    $('#issue_error').html('');
                    if ($('#submitted').is(':checked')) {
                        ad_submit_render();
                    } else if($('#sentback').is(':checked')){
                        ad_sendback_render();
                    } else {
                        ad_issue_Render();
                    }
                    ad_submit_count();
                    ad_sendback_count();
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
                    `);7
                    $('#issue_error').html('');
                    if ($('#submitted').is(':checked')) {
                        ad_submit_render();
                    } else if($('#sentback').is(':checked')){
                        ad_sendback_render();
                    } else {
                        ad_issue_Render();
                    }
                    ad_submit_count();
                    ad_sendback_count();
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

    //alert
    $(document).on('click', '#issue-close', function () {
        $('#issue_message, #issue_error').slideUp(400);
    });

    //modal close
    $('#issue_noIcon, #issue_no').on('click', function () {
        $('#ad_remark').val('');
        $('#issue_confirm_modal').hide();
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

    function ad_submit_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_submit_count',
            success: function(res){
                $('#submit_count').html(res);
            }
        });
    }

    function ad_submit_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_submit',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    function ad_sendback_count(){
        $.ajax({
            method: 'GET',
            url: '/fetch_sendback_count',
            success: function(res){
                $('#sendback_count').html(res);
            }
        });
    }

    function ad_sendback_render(){
        $.ajax({
            method: 'GET',
            url: '/fetch_sendback',
            success: function(res){
                $('.issue_table_wrapper').html(res);
            }
        });
    }

    //inbox director
    $(document).on('change', '#submitted', function(){
        if ($(this).is(':checked')) {
            ad_submit_render();
        } else {
            ad_issue_Render();
        }
    });

    //inbox caseofficer
    $(document).on('change', '#sentback', function(){
        if ($(this).is(':checked')) {
            ad_sendback_render();
        } else {
            ad_issue_Render();
        }
    });

    //sendback
    $(document).on('click', '.issue_sendback', function(){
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

    $(document).on('click', '.issue_approve', function(){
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

    $(document).on('click', '.issue_reply', function(){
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
});
