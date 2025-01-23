$(document).ready(function () {
    //add null state history for history back button
    window.history.pushState(null, null, location.href);
    $(window).on('popstate', function(e) {
        console.log(history.length);
        window.history.pushState(null, null, location.href);
    });

    //modal close cancel
    $(document).on('click', '#businessdetail_nope, #investorname_nope, #companyname_nope, #hrManager_nope, #shareholder_nope, #construction_nope, #investment_nope', function (){
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#confirm_cancel_modal').hide();
    });

    $('#dash-close').click(function () {
        $('#dash-msg').slideUp(400);
    });

    $('#form_of_invest_id').change(function () {
        var FOI = $(this).val();
        if (FOI == 1) {
            $('#local_invest').val(0);
            $('#foreign_invest').val(0);
            $('#local_invest_div, #foreign_invest_div').addClass('hidden');
        } else if (FOI == 2) {
            $('#local_invest').val(0);
            $('#foreign_invest').val(0);
            $('#local_invest_div, #foreign_invest_div').addClass('hidden');
        } else if (FOI == 4) {
            $('#local_invest_div, #foreign_invest_div').removeClass('hidden');
        } else {
            $('#local_invest').val(0);
            $('#foreign_invest').val(0);
            $('#local_invest_div, #foreign_invest_div').addClass('hidden');
        }
    }).change();

    $('#local_invest').on('input', function () {
        var localInvest = parseInt($(this).val());
        var maxInvest = 100;

        if (localInvest > maxInvest) {
            localInvest = maxInvest;
            $(this).val(localInvest);
        }

        var foreignInvest = maxInvest - localInvest;
        $('#foreign_invest').val(foreignInvest);
    });

    $('#foreign_invest').on('input', function () {
        var foreignInvest = parseInt($(this).val());
        var maxInvest = 100;

        if (foreignInvest > maxInvest) {
            foreignInvest = maxInvest;
            $(this).val(foreignInvest);
        }

        var localInvest = maxInvest - foreignInvest;
        $('#local_invest').val(localInvest);
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    //investorname
    //alert
    $('#investorname-del-close').click(function () {
        $('#investorname-del-msg').slideUp(400);
    });
    //search
    $(document).on('click', '#investornameSearch', function (e) {
        e.preventDefault();
        let data = $('#investornameInput').val();
        $.ajax({
            method: 'GET',
            url: '/investorname_search',
            data: {'item': data},
            success:function(res){
                $('.investorname_table_data').html(res);
            }
        })
    });

    //modal close
    $('#investorname_close, #investorname-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'investorname_cancel_confirm');
        $('.nope_btn').attr('id', 'investorname_nope');
    });

    $(document).on('click', '#investorname_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#investorname-modal').hide();
        $('.investorname_form')[0].reset();
        $('#investorname_id').val('');
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#investorname_message, #investorname_error').html('');
    });

    // add
    $(document).on('click', '#investorname_add', function () {
        $('#investorname_save').removeClass('hidden');
        $('#investorname_update').addClass('hidden');
        $('#investorname-modal').show();
    });
    $('#investorname_save').on('click', function () {
        var form = document.getElementById('investorname_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/investorname-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#investorname_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#investorname_error').html('');
                $('.investorname_form')[0].reset();
                investornameRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#investorname_message').html('');
                    $('#investorname_error').html(`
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
    $(document).on('click', '.investorname_edit', function () {
        $('#investorname_update').removeClass('hidden');
        $('#investorname_save').addClass('hidden');
        var investorname_id = $(this).val();
        console.log(investorname_id);
        $.ajax({
            method: 'GET',
            url: '/investorname/' + investorname_id,
            success: function (res) {
                $('#investorname_id').val(res.id);
                $('#investorname_status_id').val(res.status_id);
                $('#investorname_name').val(res.name);
                $('#investorname_email').val(res.email);
                $('#investorname_phone').val(res.phone);
                $('#investorname_meeting_no').val(res.meeting_number);
                $('#investorname_meeting_date').val(res.meeting_date);
                $('#investorname_update').val(res.id);
                $('#investorname-modal').show();
            }
        })
    });
    $('#investorname_update').on('click', function () {
        var investorname_id = $(this).val();
        var form = document.getElementById('investorname_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/investorname-update/' + investorname_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#investorname_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);7
                $('#investorname_error').html('');
                $('#investorname_status_id').val(response.investorname.status_id);
                $('#investorname_name').val(response.investorname.name);
                $('#investorname_email').val(response.investorname.email);
                $('#investorname_phone').val(response.investorname.phone);
                $('#investorname_meeting_no').val(response.investorname.meeting_number);
                $('#investorname_meeting_date').val(response.investorname.meeting_date);
                investornameRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#investorname_message').html('');
                    $('#investorname_error').html(`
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
    function investornameRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-investornames',
            success: function (res) {
                $('.investorname_table_data').html(res);
            }
        });
    };
    //delete
    $(document).on('click', '#investorname_delete', function (e) {
        const b_id = $(this).val();
        e.preventDefault()
        $('#investorname_reject_modal').show();
        $('#investorname_yes').val(b_id);
    });
    $('#investorname_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/investorname-delete/' + delete_id,
            success: function (res) {
                $('#investorname-del-msg').show();
                $('.investorname_del_alert').html(res.message);
                $('#investorname_reject_modal').hide();
                investornameRender();
            }
        });
    });

    $('#investorname_no, #investorname_noIcon').click(function () {
        $('#investorname_reject_modal').hide();
    });
    // pagination
    $(document).on('click', '.investorname_pagination a', function (e) {
        e.preventDefault();
        let investornamepage = $(this).attr('href').split('page=')[1]
        investorname_record(investornamepage)
    });

    function investorname_record(investornamepage) {
        $.ajax({
            url: "/investorname-paginate?page=" + investornamepage,
            success: function (res) {
                $('.investorname_table_data').html(res);
            }
        });
    }
    //businessdetail
    //alert
    $('#businessdetail-del-close').click(function () {
        $('#businessdetail-del-msg').slideUp(400);
    });
    //search
    $(document).on('click', '#businessDetailSearch', function (e) {
        e.preventDefault();
        let data = $('#businessDetailInput').val();
        $.ajax({
            method: 'GET',
            url: '/businessdetail_search',
            data: {'item': data},
            success:function(res){
                $('.businessdetail_table_data').html(res);
            }
        })
    });

    //modal close
    $('#businessdetail_close, #businessdetail-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'businessdetail_cancel_confirm');
        $('.nope_btn').attr('id', 'businessdetail_nope');
    });

    $(document).on('click', '#businessdetail_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#businessdetail-modal').hide();
        $('.businessdetail_form')[0].reset();
        $('#business_detail_id').val('');
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#businessdetail_message, #businessdetail_error').html('');
    });

    // add
    $(document).on('click', '#businessdetail_add', function () {
        $('#businessdetail_save').removeClass('hidden');
        $('#businessdetail_update').addClass('hidden');
        $('#businessdetail-modal').show();
    });
    $('#businessdetail_save').on('click', function () {
        var form = document.getElementById('businessdetail_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/businessdetail-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#businessdetail_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#businessdetail_error').html('');
                $('.businessdetail_form')[0].reset();
                businessdetailRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#businessdetail_message').html('');
                    $('#businessdetail_error').html(`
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
    $(document).on('click', '.businessdetail_edit', function () {
        $('#businessdetail_update').removeClass('hidden');
        $('#businessdetail_save').addClass('hidden');
        var businessdetail_id = $(this).val();
        console.log(businessdetail_id);
        $.ajax({
            method: 'GET',
            url: '/businessdetail/' + businessdetail_id,
            success: function (res) {
                $('#business_detail_id').val(res.id);
                $('#businessdetail_status_id').val(res.status_id);
                $('#businessdetail_name').val(res.name);
                $('#businessdetail_meeting_no').val(res.meeting_number);
                $('#businessdetail_meeting_date').val(res.meeting_date);
                $('#businessdetail_update').val(res.id);
                $('#businessdetail-modal').show();
            }
        })
    });
    $('#businessdetail_update').on('click', function () {
        var businessdetail_id = $(this).val();
        var form = document.getElementById('businessdetail_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/businessdetail-update/' + businessdetail_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#businessdetail_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#businessdetail_error').html('');
                $('#businessdetail_status_id').val(response.businessdetail.status_id);
                $('#businessdetail_name').val(response.businessdetail.name);
                $('#businessdetail_meeting_no').val(response.businessdetail.meeting_number);
                $('#businessdetail_meeting_date').val(response.businessdetail.meeting_date);
                businessdetailRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#businessdetail_message').html('');
                    $('#businessdetail_error').html(`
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
    function businessdetailRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-businessdetails',
            success: function (res) {
                $('.businessdetail_table_data').html(res);
            }
        });
    };
    //delete
    $(document).on('click', '#businessdetail_delete', function (e) {
        const b_id = $(this).val();
        e.preventDefault()
        $('#typeOfBusiness_reject_modal').show();
        $('#typeOfBusiness_yes').val(b_id);
    });
    $('#typeOfBusiness_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/businessdetail-delete/' + delete_id,
            success: function (res) {
                $('#businessdetail-del-msg').show();
                $('.businessdetail_del_alert').html(res.message);
                $('#typeOfBusiness_reject_modal').hide();
                businessdetailRender();
            }
        });
    });

    $('#typeOfBusiness_no, #typeOfBusiness_noIcon').click(function () {
        $('#typeOfBusiness_reject_modal').hide();
    });
    // pagination
    $(document).on('click', '.businessdetail_pagination a', function (e) {
        e.preventDefault();
        let businessdetailpage = $(this).attr('href').split('page=')[1]
        businessdetail_record(businessdetailpage)
    });

    function businessdetail_record(businessdetailpage) {
        $.ajax({
            url: "/businessdetail-paginate?page=" + businessdetailpage,
            success: function (res) {
                $('.businessdetail_table_data').html(res);
            }
        });
    }
    //companyname
    $('#companyname-del-close').click(function () {
        $('#companyname-del-msg').slideUp(400);
    });
    //pagination
    $(document).on('click', '.companyname_pagination a', function (e) {
        e.preventDefault();
        let companynamepage = $(this).attr('href').split('page=')[1]
        companyname_record(companynamepage)
    });

    function companyname_record(companynamepage) {
        $.ajax({
            url: "/companyname-paginate?page=" + companynamepage,
            success: function (res) {
                $('.companyname_table_data').html(res);
            }
        });
    }

    //Search
    $(document).on('click', '#companyNameSearch', function (e) {
        e.preventDefault();
        let data = $('#companyNameInput').val();
        $.ajax({
            method: 'GET',
            url: '/companyname_search',
            data: {'item': data},
            success:function(res){
                $('.companyname_table_data').html(res);
            }
        })
    });

    //modal close
    $('#companyname_close, #companyname-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'companyname_cancel_confirm');
        $('.nope_btn').attr('id', 'companyname_nope');
    });

    $(document).on('click', '#companyname_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#companyname-modal').hide();
        $('.companyname_form')[0].reset();
        $('#company_name_id').val('');
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#companyname_message, #companyname_error').html('');
    });

    //add
    $(document).on('click', '#companyname_add', function () {
        $('#companyname_save').removeClass('hidden');
        $('#companyname_update').addClass('hidden');
        $('#companyname-modal').show();
    });
    $('#companyname_save').on('click', function () {
        var form = document.getElementById('companyname_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/companyname-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#companyname_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#companyname_error').html('');
                $('.companyname_form')[0].reset();
                companynameRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#companyname_message').html('');
                    $('#companyname_error').html(`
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
    $(document).on('click', '.companyname_edit', function () {
        $('#companyname_update').removeClass('hidden');
        $('#companyname_save').addClass('hidden');
        var companyname_id = $(this).val();
        console.log(companyname_id);
        $.ajax({
            method: 'GET',
            url: '/companyname/' + companyname_id,
            success: function (res) { //res is the return value from controller
                console.log(res);
                $('#company_name_id').val(res.id);
                $('#companyname_status_id').val(res.status_id);
                $('#companyname_name').val(res.name);
                $('#companyname_meeting_no').val(res.meeting_number);
                $('#companyname_meeting_date').val(res.meeting_date);
                $('#companyname_update').val(res.id);
                $('#companyname-modal').show();
            }
        })
    });
    $('#companyname_update').on('click', function () {
        var companyname_id = $(this).val();
        var form = document.getElementById('companyname_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/companyname-update/' + companyname_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#companyname_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#companyname_error').html('');
                $('#companyname_status_id').val(response.companyname.status_id);
                $('#companyname_name').val(response.companyname.name);
                $('#companyname_meeting_no').val(response.companyname.meeting_number);
                $('#companyname_meeting_date').val(response.companyname.meeting_date);
                companynameRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#companyname_message').html('');
                    $('#companyname_error').html(`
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
    function companynameRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-companynames',
            success: function (res) {
                $('.companyname_table_data').html(res);
            }
        });
    };
    //delete
    $(document).on('click', '.companyname_delete', function (e) {
        const c_id = $(this).val();
        e.preventDefault()
        $('#companyName_reject_modal').show();
        $('#companyName_yes').val(c_id);
    });
    $('#companyName_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/companyname-delete/' + delete_id,
            success: function (res) {
                $('#companyname-del-msg').show();
                $('.companyname_del_alert').html(res.message);
                $('#companyName_reject_modal').hide();
                companynameRender();
            }
        });
    });

    $('#companyName_no, #companyName_noIcon').click(function () {
        $('#companyName_reject_modal').hide();
    });

    //director
    // $('#director-del-close').click(function () {
    //     $('#director-del-msg').slideUp(400);
    // });
    // //pagination
    // $(document).on('click', '.director_pagination a', function (e) {
    //     e.preventDefault();
    //     let directorpage = $(this).attr('href').split('page=')[1]
    //     director_record(directorpage)
    // });

    // function director_record(directorpage) {
    //     $.ajax({
    //         url: "/director-paginate?page=" + directorpage,
    //         success: function (res) {
    //             $('.director_table_data').html(res);
    //         }
    //     });
    // }
    // //Search
    // $(document).on('click', '#directorSearch', function (e) {
    //     e.preventDefault();
    //     let data = $('#directorInput').val();
    //     $.ajax({
    //         method: 'GET',
    //         url: '/director_search',
    //         data: {'item': data},
    //         success:function(res){
    //             $('.director_table_data').html(res);
    //         }
    //     })
    // });
    // //modal close
    // $('#director_close, #director-close-btn').on('click', function () {
    //     $('#director-modal').hide();
    //     $('.director_form')[0].reset();
    //     $('#director_message, #director_error').html('');
    // });
    // //add
    // $(document).on('click', '#director_add', function () {
    //     $('#director_save').removeClass('hidden');
    //     $('#director_update').addClass('hidden');
    //     $('#director-modal').show();
    // });
    // $('#director_save').on('click', function () {
    //     var form = document.getElementById('director_form_id');
    //     var formData = new FormData(form);
    //     $.ajax({
    //         method: 'POST',
    //         url: '/director-create',
    //         data: formData,
    //         processData: false,
    //         contentType: false,
    //         success: function (response) {
    //             $('#director_message').html(`
    //             <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
    //                 <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
    //                 <span class="sr-only">Info</span>
    //                 <div class="ml-3 text-sm font-arial">
    //                     ${response.message}
    //                 </div>
    //             </div>
    //             `);
    //             $('#director_error').html('');
    //             $('.director_form')[0].reset();
    //             directorRender();
    //         },
    //         error: function (jqXHR, textStatus, errorThrown) {
    //             if (jqXHR.status == 422) {
    //                 var errorResponse = JSON.parse(jqXHR.responseText);
    //                 $('#director_message').html('');
    //                 $('#director_error').html(`
    //                     <div class="flex p-4 rounded-lg bg-red-50 text-red-800" role="alert">
    //                         <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
    //                         <span class="sr-only">Info</span>
    //                         <div class="ml-3 text-sm font-arial">
    //                             ${errorResponse.message}
    //                         </div>
    //                     </div>
    //                 `);
    //             }
    //             else {
    //                 console.log('Error occurred:', textStatus, errorThrown);
    //             }
    //         }
    //     });
    // });
    // //edit
    // $(document).on('click', '.director_edit', function () {
    //     $('#director_update').removeClass('hidden');
    //     $('#director_save').addClass('hidden');
    //     var director_id = $(this).val();
    //     console.log(director_id);
    //     $.ajax({
    //         method: 'GET',
    //         url: '/director/' + director_id,
    //         success: function (res) { //res is the return value from controller
    //             console.log(res);
    //             $('#director_name').val(res.name);
    //             $('#director_passport_nrc').val(res.passport_nrc);
    //             $('#director_address').val(res.address);
    //             $('#director_f_address').val(res.f_address);
    //             $('#director_phone').val(res.phone);
    //             $('#director_email').val(res.email);
    //             $('#director_nationality_id').val(res.nationality_id);
    //             $('#director_update').val(res.id);
    //             $('#director_meeting_no').val(res.meeting_number);
    //             $('#director_meeting_date').val(res.meeting_date);
    //             $('#director-modal').show();
    //         }
    //     })
    // });
    // $('#director_update').on('click', function () {
    //     var director_id = $(this).val();
    //     var form = document.getElementById('director_form_id');
    //     var formData = new FormData(form);
    //     $.ajax({
    //         method: 'POST',
    //         url: '/director-update/' + director_id,
    //         data: formData,
    //         processData: false,
    //         contentType: false,
    //         success: function (response) {
    //             $('#director_message').html(`
    //             <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
    //                 <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
    //                 <span class="sr-only">Info</span>
    //                 <div class="ml-3 text-sm font-arial">
    //                     ${response.message}
    //                 </div>
    //             </div>
    //             `);
    //             $('#director_error').html('');
    //             $('#director_name').val(response.director.name);
    //             $('#director_passport_nrc').val(response.director.passport_nrc);
    //             $('#director_address').val(response.director.address);
    //             $('#director_f_address').val(response.director.f_address);
    //             $('#director_phone').val(response.director.phone);
    //             $('#director_email').val(response.director.email);
    //             $('#director_nationality_id').val(response.director.nationality_id);
    //             $('#director_meeting_no').val(response.meeting_number);
    //             $('#director_meeting_date').val(response.meeting_date);
    //             directorRender();
    //         },
    //         error: function (jqXHR, textStatus, errorThrown) {
    //             if (jqXHR.status == 422) {
    //                 var errorResponse = JSON.parse(jqXHR.responseText);
    //                 $('#director_message').html('');
    //                 $('#director_error').html(`
    //                     <div class="flex p-4 rounded-lg bg-red-50 text-red-800" role="alert">
    //                         <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
    //                         <span class="sr-only">Info</span>
    //                         <div class="ml-3 text-sm font-arial">
    //                             ${errorResponse.message}
    //                         </div>
    //                     </div>
    //                 `);
    //             }
    //             else {
    //                 console.log('Error occurred:', textStatus, errorThrown);
    //             }
    //         }
    //     });
    // });
    // function directorRender() {
    //     $.ajax({
    //         method: 'GET',
    //         url: '/fetch-directors',
    //         success: function (res) {
    //             $('.director_table_data').html(res);
    //         }
    //     });
    // };
    // //delete
    // $(document).on('click', '#director_delete', function (e) {
    //     const d_id = $(this).val();
    //     e.preventDefault()
    //     $('#director_reject_modal').show();
    //     $('#director_yes').val(d_id);
    // });
    // $('#director_yes').click(function () {
    //     const delete_id = $(this).val();
    //     $.ajax({
    //         method: 'DELETE',
    //         url: '/director-delete/' + delete_id,
    //         success: function (res) {
    //             $('#director-del-msg').show();
    //             $('.director_del_alert').html(res.message);
    //             $('#director_reject_modal').hide();
    //             directorRender();
    //         }
    //     });
    // });

    // $('#director_no, #director_noIcon').click(function () {
    //     $('#director_reject_modal').hide();
    // });

    //hrManager
    //Search
    $('#hrManager-del-close').click(function () {
        $('#hrManager-del-msg').slideUp(400);
    });

    $(document).on('click', '#hrManagerSearch', function (e) {
        e.preventDefault();
        let data = $('#hrManagerInput').val();
        console.log(data);
        $.ajax({
            method: 'GET',
            url: '/hrmanager_search',
            data: {'item': data},
            success:function(res){
                $('.hrManager_table_data').html(res);
            }
        })
    });

    //pagination
    $(document).on('click', '.hrManager_pagination a', function (e) {
        e.preventDefault();
        let hrmanagerpage = $(this).attr('href').split('page=')[1]
        hrmanager_record(hrmanagerpage);
    });

    function hrmanager_record(hrmanagerpage) {
        $.ajax({
            url: "/hrmanager-paginate?page=" + hrmanagerpage,
            success: function (res) {
                $('.hrManager_table_data').html(res);
            }
        });
    }
        //edit
    $(document).on('click', '.hrManager_edit', function () {
        $('#hrManager_update').removeClass('hidden');
        $('#hrManager_save').addClass('hidden');
        var hrmanager_id = $(this).val();
        $.ajax({
            method: 'GET',
            url: '/hrmanager/' + hrmanager_id,
            success: function (res) { //res is the return value from controller
                $('#hrManager_name').val(res.name);
                $('#hrManager_phone').val(res.phone);
                $('#hrManager_email').val(res.email);
                $('#hrManager_update').val(res.id);
                $('#hrManager-modal').show();
            }
        })
    });
    $('#hrManager_update').on('click', function () {
        var hrmanager_id = $(this).val();
        var form = document.getElementById('hrManager_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/hrmanager-update/' + hrmanager_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#hrManager_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#hrManager_error').html('');
                $('#hrManager_name').val(response.hrmanager.name);
                $('#hrManager_phone').val(response.hrmanager.phone);
                $('#hrManager_email').val(response.hrmanager.email);
                hrManagerRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#hrManager_message').html('');
                    $('#hrManager_error').html(`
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

    //delete
    $(document).on('click', '#hrManager_delete', function (e) {
        const hr_id = $(this).val();
        e.preventDefault();
        $('#hrManager_reject_modal').show();
        $('#hrManager_yes').val(hr_id);
    });
    $('#hrManager_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/hrmanager-delete/' + delete_id,
            success: function (res) {
                $('#hrManager_reject_modal').hide();
                $('#hrManager-del-msg').show();
                $('.hrManager_del_alert').html(res.message);
                hrManagerRender();
            }
        })
    });

    $('#hrManager_no, #hrManager_noIcon').click(function () {
        $('#hrManager_reject_modal').hide();
    });

    function hrManagerRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-hrmanagers',
            success: function (res) {
                $('.hrManager_table_data').html(res);
            }
        });
    };
     //add
     $(document).on('click', '#hrManager_add', function () {
        $('#hrManager_save').removeClass('hidden');
        $('#hrManager_update').addClass('hidden');
        $('#hrManager-modal').show();
    });
    $('#hrManager_save').on('click', function () {
        var form = document.getElementById('hrManager_form_id');
        var formData = new FormData(form);
        console.log('manager create',formData);

        $.ajax({
            method: 'POST',
            url: '/hrmanager-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#hrManager_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#hrManager_error').html('');
                $('.hrManager_form')[0].reset();
                hrManagerRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#hrManager_message').html('');
                    $('#hrManager_error').html(`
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

    //close
    $('#hrManager_close, #hrManager-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'hrManager_cancel_confirm');
        $('.nope_btn').attr('id', 'hrManager_nope');
    });

    $(document).on('click', '#hrManager_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#hrManager-modal').hide();
        $('.hrManager_form')[0].reset();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#hrManager_message, #hrManager_error').html('');
    });

    //shareholder
    $('#shareholder-del-close').click(function () {
        $('#shareholder-del-msg').slideUp(400);
    });

    $(document).on('click', '.shareholder_pagination a', function (e) {
        e.preventDefault();
        let shareholderpage = $(this).attr('href').split('page=')[1]
        shareholder_record(shareholderpage)
    });

    function shareholder_record(shareholderpage) {
        $.ajax({
            url: "/shareholder-paginate?page=" + shareholderpage,
            success: function (res) {
                $('.shareholder_table_data').html(res);
            }
        })
    }
    $(document).on('click', '#shareholderSearch', function (e) {
        e.preventDefault();
        let data = $('#shareholderInput').val();
        $.ajax({
            method: 'GET',
            url: '/shareholder_search',
            data: {'item': data},
            success:function(res){
                $('.shareholder_table_data').html(res);
            }
        })
    });

    //modal close
    $('#shareholder_close, #shareholder-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'shareholder_cancel_confirm');
        $('.nope_btn').attr('id', 'shareholder_nope');
    });

    $(document).on('click', '#shareholder_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#shareholder-modal').hide();
        $('.shareholder_form')[0].reset();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#shareholder_message, #shareholder_error').html('');
    });

    //add
    $(document).on('click', '#shareholder_add', function () {
        $('#shareholder_save').removeClass('hidden');
        $('#shareholder_update').addClass('hidden');
        $('#shareholder-modal').show();
    });
    $('#shareholder_save').on('click', function () {
        var form = document.getElementById('shareholder_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/shareholder-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#shareholder_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#shareholder_error').html('');
                $('.shareholder_form')[0].reset();
                shareholderRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#shareholder_message').html('');
                    $('#shareholder_error').html(`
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
    $(document).on('click', '.shareholder_edit', function () {
        $('#shareholder_update').removeClass('hidden');
        $('#shareholder_save').addClass('hidden');
        var shareholder_id = $(this).val();
        console.log(shareholder_id);
        $.ajax({
            method: 'GET',
            url: '/shareholder/' + shareholder_id,
            success: function (res) { //res is the return value from controller
                $('#shareholder_name').val(res.name);
                $('#shareholder_designation').val(res.designation);
                $('#shareholder_passport_nrc').val(res.passport_nrc);
                $('#shareholder_address').val(res.address);
                $('#shareholder_phone').val(res.phone);
                $('#shareholder_email').val(res.email);
                $('#shareholder_nationality_id').val(res.nationality_id);
                $('#shareholder_update').val(res.id);
                $('#shareholder_meeting_no').val(res.meeting_number);
                $('#shareholder_meeting_date').val(res.meeting_date);
                $('#share_ratio').val(res.share_ratio);
                $('#shareholder-modal').show();
            }
        })
    });
    $('#shareholder_update').on('click', function () {
        var shareholder_id = $(this).val();
        var form = document.getElementById('shareholder_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/shareholder-update/' + shareholder_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#shareholder_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#shareholder_error').html('');
                $('#shareholder_name').val(response.shareholder.name);
                $('#shareholder_designation').val(response.shareholder.designation);
                $('#shareholder_passport_nrc').val(response.shareholder.passport_nrc);
                $('#shareholder_address').val(response.shareholder.address);
                $('#shareholder_phone').val(response.shareholder.phone);
                $('#shareholder_email').val(response.shareholder.email);
                $('#shareholder_nationality_id').val(response.shareholder.nationality_id);
                $('#shareholder_meeting_no').val(response.shareholder.meeting_number);
                $('#shareholder_meeting_date').val(response.shareholder.meeting_date);
                $('#share_ratio').val(response.shareholder.share_ratio);
                shareholderRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#shareholder_message').html('');
                    $('#shareholder_error').html(`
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

    //delete
    $(document).on('click', '#shareholder_delete', function (e) {
        const s_id = $(this).val();
        e.preventDefault();
        $('#shareholder_reject_modal').show();
        $('#shareholder_yes').val(s_id);
    });
    $('#shareholder_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/shareholder-delete/' + delete_id,
            success: function (res) {
                $('#shareholder_reject_modal').hide();
                $('#shareholder-del-msg').show();
                $('.shareholder_del_alert').html(res.message);
                shareholderRender();
            }
        })
    });

    $('#shareholder_no, #shareholder_noIcon').click(function () {
        $('#shareholder_reject_modal').hide();
    });

    function shareholderRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-shareholders',
            success: function (res) {
                $('.shareholder_table_data').html(res);
            }
        });
    };

    // endorsement add
    $(document).on('click', '#endorsement_validity', function () {
        $("#endorsement_save").removeClass('hidden');
        $('#endorsement_validity_modal').removeClass('hidden');
        $('#endorsement_validity_modal').addClass('hidden');
        $('#endorsement_validity_modal').show();
        $("#endorsement_update").addClass("hidden");
    });

    //pagination
    $(document).on('click', '.endorsement-pagination a', function (e) {
        e.preventDefault();
        let paginationPage = $(this).attr('href').split('page=')[1]
        pagination_record(paginationPage)
    });

    // pagination
    function pagination_record(paginationPage) {
        $.ajax({
            url: "/endorsement-paginate?page=" + paginationPage,
            success: function (res) {

                $('.endorsement_table_data').html(res);
            }
        });
    }

    // endorsement render
    function endorsementRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-endorsement',
            success: function (res) {
                $('.endorsement_table_data').html(res);
            }
        });
    };

    // endorsement save
    $('#endorsement_save').on('click', function () {
        var form = document.getElementById('endorsement_validity_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/endorsementSave',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#endorsement_validity_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#endorsement_validity_error').html('');
                $('.endorsement_validity_form')[0].reset();
                endorsementRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#endorsement_validity_message').html('');
                    $('#endorsement_validity_error').html(`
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

    //modal close
    $('#endorsement_validity_close, #endorsement-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'endorsement_cancel_confirm');
        $('.nope_btn').attr('id', 'endorsement_nope');
    });

    $(document).on('click', '#endorsement_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#endorsement_validity_modal').hide();
        $('.endorsement_validity_form')[0].reset();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#endorsement_validity_message, #endorsement_validity_error').html('');
        $('#endorsementId').val('');
    });

    // edit
    $(document).on('click', '.endorsement_edit', function() {
        $("#endorsement_update").removeClass("hidden");
        $("#endorsement_save").addClass('hidden');
        var endorsement_id = $(this).val();

        $.ajax({
            type: "GET",
            url: `/endorsement-edit/${endorsement_id}`,
            success: function (response) {
                $("#endorsementId").val(response.id);
                $("#endorsement_name_status_id").val(response.status_id);
                $("#endorsement_start").val(response.endorsement_start);
                $("#endorsement_end").val(response.endorsement_end);
                $("#endorsement_day").val(response.day);
                $("#endorsement_month").val(response.month);
                $("#endorsement_year").val(response.year);
                $("#meetingNumber").val(response.meeting_number);
                $("#meetingDate").val(response.meeting_date);
                $("#endorsement_update").val(response.id);
                $("#endorsement_validity_modal").show();
            }
        });
    });

    $('#endorsement_update').on('click', function () {
        var endorsement_id = $(this).val();
        var form = document.getElementById('endorsement_validity_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/endorsement-update/' + endorsement_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#endorsement_validity_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#endorsement_validity_error').html('');
                $('#endorsement_name_status_id').val(response.endorsementValidity.status_id);
                $('#endorsement_start').val(response.endorsementValidity.coonstruction_start);
                $('#endorsement_end').val(response.endorsementValidity.endorsement_end);
                $('#endorsement_day').val(response.endorsementValidity.day);
                $('#endorsement_month').val(response.endorsementValidity.month);
                $('#endorsement_year').val(response.endorsementValidity.year);
                $('#meetingNumber').val(response.endorsementValidity.meeting_number);
                $("#meetingDate").val(response.endorsementValidity.meeting_date);
                endorsementRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#endorsement_validity_message').html('');
                    $('#endorsement_validity_error').html(`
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

    // search
    $(document).on('click', '#endorsementSearch', function (e) {
        e.preventDefault();
        let data = $("#endorsementInput").val();
        $.ajax({
            type: "GET",
            url: "/endorsement_search",
            data: {'item' : data},
            success: function (response) {
                console.log(response);
                $(".endorsement_table_data").html(response);
            }
        });
    });

    // delete
    $(document).on('click', '.endorsement_delete', function (e) {
        const endorsement_id  = $(this).val();
        e.preventDefault()
        $('#endorsement_validity_reject_modal').show();
        $('#endorsement_validity_yes').val(endorsement_id);
    });
    $('#endorsement_validity_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'POST',
            url: '/endorsement-delete',
            data: {id : delete_id},
            success: function (res) {
                $('#endorsement-del-msg').show();
                $('.endorsement_del_alert').html(res.message);
                $('#endorsement_validity_reject_modal').hide();
                endorsementRender();
            }
        });
    });

    $('#endorsement_no, #endorsement_noIcon').click(function () {
        $('#endorsement_endorsement_reject_modal').hide();
    });

    $('#endorsement-del-close').click(function () {
        $('#endorsement-del-msg').slideUp(400);
    });

    // calculation date
    function calculateEndLastDate() {
        var endorsement_year = parseInt($("#endorsement_year").val()) || 0;
        var endorsement_month = parseInt($("#endorsement_month").val()) || 0;
        var endorsement_day = parseInt($("#endorsement_day").val()) || 0;


        if (endorsement_year || endorsement_month || endorsement_day) {
            var noOfmonths = endorsement_year * 12 + endorsement_month;
            let dt = new Date($("#endorsement_start").val());

            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + endorsement_day);
            dt.setDate(dt.getDate() - 1);

            var endorsement_endDate = dt.toISOString().split("T")[0];
            $("#endorsement_end").val(endorsement_endDate);
        } else {
            $("#endorsement_end").val("");
        }
    }

    $("#endorsement_start").on('input', function() {
        calculateEndLastDate();
    });

    $("#endorsement_year").on('input', function() {
        calculateEndLastDate();
    });

    $("#endorsement_month").on('input', function() {
        calculateEndLastDate();
    });

    $("#endorsement_day").on('input', function() {
        calculateEndLastDate();
    });

    // construction add
    $(document).on('click', '#construction_period', function () {
        $("#construction_save").removeClass('hidden');
        $('#construction_period_modal').removeClass('hidden');
        $('#construction_period_modal').addClass('hidden');
        $('#construction_period_modal').show();
        $("#construction_update").addClass("hidden");
    });

    //pagination
    $(document).on('click', '.construction-pagination a', function (e) {
        e.preventDefault();
        let paginationPage = $(this).attr('href').split('page=')[1]
        pagination_record(paginationPage)
    });

    // pagination
    function pagination_record(paginationPage) {
        $.ajax({
            url: "/construction-paginate?page=" + paginationPage,
            success: function (res) {

                $('.construction_table_data').html(res);
            }
        });
    }

    // construction render
    function constructionRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-construction',
            success: function (res) {
                $('.construction_table_data').html(res);
            }
        });
    };

    // construction save
    $('#construction_save').on('click', function () {
        var form = document.getElementById('construction_period_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/constructionSave',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#construction_period_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#construction_period_error').html('');
                $('.construction_period_form')[0].reset();
                constructionRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#construction_period_message').html('');
                    $('#construction_period_error').html(`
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

    //modal close
    $('#construction_period_close, #construction-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'construction_cancel_confirm');
        $('.nope_btn').attr('id', 'construction_nope');
    });

    $(document).on('click', '#construction_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#construction_period_modal').hide();
        $('.construction_period_form')[0].reset();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#construction_period_message, #construction_period_error').html('');
        $('#constructionId').val('');
    });

    // edit
    $(document).on('click', '.construction_edit', function() {
        $("#construction_update").removeClass("hidden");
        $("#construction_save").addClass('hidden');
        var construction_id = $(this).val();

        $.ajax({
            type: "GET",
            url: `/construction-edit/${construction_id}`,
            success: function (response) {
                $("#constructionId").val(response.id);
                $("#construction_name_status_id").val(response.status_id);
                $("#start").val(response.construction_start);
                $("#end").val(response.construction_end);
                $("#day").val(response.day);
                $("#month").val(response.month);
                $("#year").val(response.year);
                $("#constructMeetingNumber").val(response.meeting_number);
                $("#constructMeetingDate").val(response.meeting_date);
                $("#construction_update").val(response.id);
                $("#construction_period_modal").show();
            }
        });
    });

    $('#construction_update').on('click', function () {
        var construction_id = $(this).val();
        var form = document.getElementById('construction_period_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/construction-update/' + construction_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#construction_period_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#construction_period_error').html('');
                $('#construction_name_status_id').val(response.constructionPeriod.status_id);
                $('#start').val(response.constructionPeriod.coonstruction_start);
                $('#end').val(response.constructionPeriod.construction_end);
                $('#day').val(response.constructionPeriod.day);
                $('#month').val(response.constructionPeriod.month);
                $('#year').val(response.constructionPeriod.year);
                $('#constructMeetingNumber').val(response.constructionPeriod.meeting_number);
                $("#constructMeetingDate").val(response.constructionPeriod.meeting_date);
                constructionRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#construction_period_message').html('');
                    $('#construction_period_error').html(`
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

    // search
    $(document).on('click', '#constructionSearch', function (e) {
        e.preventDefault();
        let data = $("#constructionInput").val();
        $.ajax({
            type: "GET",
            url: "/construction_search",
            data: {'item' : data},
            success: function (response) {
                console.log(response);
                $(".construction_table_data").html(response);
            }
        });
    });

    // delete
    $(document).on('click', '.construction_delete', function (e) {
        const construction_id  = $(this).val();
        e.preventDefault()
        $('#construction_period_reject_modal').show();
        $('#construction_period_yes').val(construction_id);
    });
    $('#construction_period_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'POST',
            url: '/construction-delete',
            data: {id : delete_id},
            success: function (res) {
                $('#construction-del-msg').show();
                $('.construction_del_alert').html(res.message);
                $('#construction_period_reject_modal').hide();
                constructionRender();
            }
        });
    });

    $('#construction_no, #construction_noIcon').click(function () {
        $('#construction_period_reject_modal').hide();
    });

    $('#construction-del-close').click(function () {
        $('#construction-del-msg').slideUp(400);
    });

    // calculation date
    function calculateConLastDate() {
        var year = parseInt($("#year").val()) || 0;
        var month = parseInt($("#month").val()) || 0;
        var day = parseInt($("#day").val()) || 0;


        if (year || month || day) {
            var noOfmonths = year * 12 + month;
            let dt = new Date($("#start").val());

            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1);

            var con_endDate = dt.toISOString().split("T")[0];
            $("#end").val(con_endDate);
        } else {
            $("#end").val("");
        }
    }

    $("#start").on('input', function() {
        calculateConLastDate();
    });

    $("#year").on('input', function() {
        calculateConLastDate();
    });

    $("#month").on('input', function() {
        calculateConLastDate();
    });

    $("#day").on('input', function() {
        calculateConLastDate();
    });

    // investment add button
    $(document).on('click', '#investment-period-add', function () {
        $('#investment-save').removeClass('hidden');
        $('#investment-update').addClass('hidden');
        $('#investment-modal').show();
        $("#investmentId").val('');
    });

    // modal close
    $('#investment-close, #investment-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'investment_cancel_confirm');
        $('.nope_btn').attr('id', 'investment_nope');
    });
    $(document).on('click', '#investment_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#investment-modal').hide();
        $('.investment-form')[0].reset();
        $('#investment-message, #investment-error').html('');
        $("#remark-div").hide();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $("#local-invest-div, #foreign-invest-div").hide();
    });

    // investment render
    function investmentRender() {
        $.ajax({
            type: "GET",
            url: "/investmentRender",
            success: function (response) {
                $(".investment-table-data").html(response)
            }
        });
    }

    // investment create
    $("#investment-save").on('click', function () {
        var form = $("#investment-form").get(0);
        var formData = new FormData(form);
            // create ajax
            $.ajax({
                type: "POST",
                url: "/investmentCreate",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    console.log(response);
                    $('#investment-message').html(`
                    <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${response.message}
                        </div>
                    </div>
                `);
                $('#investment-error').html('');
                $('.investment-form')[0].reset();
                investmentRender();
                },
                    error: function (jqXHR, textStatus, errorThrown) {
                        if (jqXHR.status == 422) {
                            var errorResponse = JSON.parse(jqXHR.responseText);
                            $('#investment-message').html('');
                            $('#investment-error').html(`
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

    // pagination
    $(document).on('click', '.investment-pagination a', function (e) {
        e.preventDefault();
        let paginationPage = $(this).attr('href').split('page=')[1];
        paginationRecord(paginationPage);
    });

    // pagination_record
    function paginationRecord(paginationPage) {
        $.ajax({
            type: "GET",
            url: "/investmentPagination?page=" + paginationPage,
            success: function (response) {
                $(".investment-table-data").html(response);
            }
        });
    }

    // search
    $("#investmentSearch").on('click', function (e) {
        e.preventDefault();
        let investmentData = $("#investmentInput").val();
        $.ajax({
            type: "GET",
            url: "/investmentSearch",
            data: {item : investmentData},
            success: function (response) {
                $(".investment-table-data").html(response);
            }
        });
    });

    // investment edit
    $(document).on('click', '.investment-edit', function() {
        $('#investment-save').addClass('hidden');
        $('#investment-update').removeClass('hidden');
        $('#investment-modal').show();

        let investmentFormId = $(this).val();

        $.ajax({
            type: "GET",
            url: "/investFormEdit/" + investmentFormId,
            success: function (response) {
                console.log(response);
                $("#investmentId").val(response.id);
                $("#local_investment").val(response.local_investment);
                $("#foreign_investment").val(response.foreign_investment);
                $("#investment_id").val(response.investment_id);
                $("#status_id").val(response.status_id);
                $("#foi_meeting_date").val(response.meeting_date);
                $("#foi_meeting_number").val(response.meeting_number);
                $("#remark").val(response.remark);

                if (response.investment_id != 4) {
                    $("#local-invest-div, #foreign-invest-div").hide();
                } else {
                    $("#local-invest-div, #foreign-invest-div").show();
                }

                if (response.status_id == 1) {
                    $("#remark-div").hide();
                    $("#remark").val('');
                }
                else {
                    $("#remark-div").show();
                }
            }
        });
    });

    // investment form update
    $('#investment-update').on('click', function () {
        let investFormId = $("#investmentId").val();
        let form = $("#investment-form").get(0);
        let formData = new FormData(form);
        $.ajax({
            type: "POST",
            url: "/investmentFormUpdate/" + investFormId ,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#investment-message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $("#investmentId").val(response.investmentFormData.id);
                $("#local_investment").val(response.investmentFormData.local_investment);
                $("#foreign_investment").val(response.investmentFormData.foreign_investment);
                $("#investment_id").val(response.investmentFormData.investment_id);
                $("#status_id").val(response.investmentFormData.status_id);
                $("#meeting_date").val(response.investmentFormData.meeting_date);
                $("#meeting_number").val(response.investmentFormData.meeting_number);
                $("#remark").val(response.investmentFormData.remark);
                investmentRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#investment-message').html('');
                    $('#investment-error').html(`
                    <div class="flex p-4 rounded-lg bg-red-50 text-red-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${errorResponse.message}
                        </div>
                    </div>
                `);
                } else {
                    console.log('Error occurred:', textStatus, errorThrown);
                }
            }
        });
    });

    // investment delete
    $(document).on('click', '.investment-delete', function (e) {
        const investmentId  = $(this).val();
        e.preventDefault()
        $('#investment_form_reject_modal').show();
        $('#investment_yes').val(investmentId);
    });

    $('#investment_yes').click(function () {
        const investmentId = $(this).val();
        $.ajax({
            type: "POST",
            url: "/investmentFormDelete/" + investmentId,
            success: function (response) {
                $('#investment-del-msg').show();
                $('.investment-form-del-alert').html(response.message);
                $('#investment_form_reject_modal').hide();
                investmentRender();
            }
        });
    });

    $('#investment-form-del-close').click(function () {
        $('#investment-del-msg').slideUp(400);
    });

    $('#investment_no, #investment_noIcon').click(function () {
        $('#investment_form_reject_modal').hide();
    });

    hideFunction();

    $("#status_id").on('change', function () {
        if ($(this).val() != 1) {
            $("#remark-div").show();
        } else {
            $("#remark-div").hide();
        }
    });

    $("#investment_id").on('change', function () {
        if ($(this).val() == 1) {
            $("#local_investment").val(0);
            $("#foreign_investment").val(0);
        }

        if ($(this).val() == 2) {
            $("#foreign_investment").val(0);
            $("#local_investment").val(0);
        }

        if ($(this).val() == 4) {
            $("#local-invest-div, #foreign-invest-div").show();
            localInvestmentCalculation();
            foreignInvestmentCalculation ();
        } else {
            $("#local-invest-div, #foreign-invest-div").hide();
        }
    });

    localInvestmentCalculation ();
    foreignInvestmentCalculation ();

    // local investment calculation
    function localInvestmentCalculation () {
        $("#local_investment").on('input', function () {
            let localValue = parseInt($(this).val() ) || 0;
            let result = 100 - localValue;
            $("#foreign_investment").val(result);
            if (isNaN(localValue)) {
                $(this).val(0);
            } else if (localValue < 0) {
                $(this).val(0);
            } else if (localValue >= 100) {
                $(this).val(100);
                $("#foreign_investment").val(0);
            }
        });
    }

    function foreignInvestmentCalculation () {
        $("#foreign_investment").on('input', function () {
            let foreignValue = $(this).val() || 0;
            let result = 100 - foreignValue;
            $("#local_investment").val(result);
            if (isNaN(foreignValue)) {
                $(this).val(0);
            } else if (foreignValue < 0) {
                $(this).val(0);
            } else if (foreignValue >= 100) {
                $(this).val(100);
                $("#local_investment").val(0);
            }
        });
    }

    function hideFunction() {
        $("#remark-div").hide();
        $("#local-invest-div, #foreign-invest-div").hide();
        $("#foreign_investment").val(0);
        $('#local_investment').val(0);
    }
});
