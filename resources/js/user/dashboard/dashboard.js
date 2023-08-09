$(document).ready(function () {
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
        $('#businessdetail-modal').hide();
        $('.businessdetail_form')[0].reset();
        $('#businessdetail_message, #businessdetail_error').html('');
    });

    // add
    $(document).on('click', '#businessdetail_add', function () {
        $('#businessdetail_save').removeClass('hidden');
        $('#businessdetail_update').addClass('hidden');
        $('#businessdetail-modal').show();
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
                `);7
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
        $('#reject_modal').show();
        $('#yes1_btn').click(function () {
            $.ajax({
                method: 'DELETE',
                url: '/businessdetail-delete/' + b_id,
                success: function (res) {
                    $('#businessdetail-del-msg').show();
                    $('.businessdetail_del_alert').html(res.message);
                    $('#reject_modal').hide();
                    businessdetailRender();
                }
            });
        });

        $('#no1_btn, #no1_icon').click(function () {
            $('#reject_modal').hide();
        });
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
        $('#companyname-modal').hide();
        $('.companyname_form')[0].reset();
        $('#companyname_message, #companyname_error').html('');
    });
    //add
    $(document).on('click', '#companyname_add', function () {
        $('#companyname_save').removeClass('hidden');
        $('#companyname_update').addClass('hidden');
        $('#companyname-modal').show();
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
                $('#companyname_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);7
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
    $(document).on('click', '#companyname_delete', function (e) {
        const c_id = $(this).val();
        e.preventDefault()
        $('#reject_modal').show();
        $('#yes1_btn').click(function () {
            $.ajax({
                method: 'DELETE',
                url: '/companyname-delete/' + c_id,
                success: function (res) {
                    $('#companyname-del-msg').show();
                    $('.companyname_del_alert').html(res.message);
                    $('#reject_modal').hide();
                    companynameRender();
                }
            });
        });

        $('#no1_btn, #no1_icon').click(function () {
            $('#reject_modal').hide();
        });
    });

    //director
    $('#director-del-close').click(function () {
        $('#director-del-msg').slideUp(400);
    });
    //pagination
    $(document).on('click', '.director_pagination a', function (e) {
        e.preventDefault();
        let directorpage = $(this).attr('href').split('page=')[1]
        director_record(directorpage)
    });

    function director_record(directorpage) {
        $.ajax({
            url: "/director-paginate?page=" + directorpage,
            success: function (res) {
                $('.director_table_data').html(res);
            }
        });
    }
    //Search
    $(document).on('click', '#directorSearch', function (e) {
        e.preventDefault();
        let data = $('#directorInput').val();
        $.ajax({
            method: 'GET',
            url: '/director_search',
            data: {'item': data},
            success:function(res){
                $('.director_table_data').html(res);
            }
        })
    });
    //modal close
    $('#director_close, #director-close-btn').on('click', function () {
        $('#director-modal').hide();
        $('.director_form')[0].reset();
        $('#director_message, #director_error').html('');
    });
    //add
    $(document).on('click', '#director_add', function () {
        $('#director_save').removeClass('hidden');
        $('#director_update').addClass('hidden');
        $('#director-modal').show();
        $('#director_save').on('click', function () {
            var form = document.getElementById('director_form_id');
            var formData = new FormData(form);
            $.ajax({
                method: 'POST',
                url: '/director-create',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    $('#director_message').html(`
                    <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                        <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Info</span>
                        <div class="ml-3 text-sm font-arial">
                            ${response.message}
                        </div>
                    </div>
                    `);
                    $('#director_error').html('');
                    $('.director_form')[0].reset();
                    directorRender();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    if (jqXHR.status == 422) {
                        var errorResponse = JSON.parse(jqXHR.responseText);
                        $('#director_message').html('');
                        $('#director_error').html(`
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
    });
    //edit
    $(document).on('click', '.director_edit', function () {
        $('#director_update').removeClass('hidden');
        $('#director_save').addClass('hidden');
        var director_id = $(this).val();
        console.log(director_id);
        $.ajax({
            method: 'GET',
            url: '/director/' + director_id,
            success: function (res) { //res is the return value from controller
                console.log(res);
                $('#director_name').val(res.name);
                $('#director_passport_nrc').val(res.passport_nrc);
                $('#director_address').val(res.address);
                $('#director_f_address').val(res.f_address);
                $('#director_phone').val(res.phone);
                $('#director_email').val(res.email);
                $('#director_nationality_id').val(res.nationality_id);
                $('#director_update').val(res.id);
                $('#director-modal').show();
            }
        })
    });
    $('#director_update').on('click', function () {
        var director_id = $(this).val();
        var form = document.getElementById('director_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/director-update/' + director_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#director_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#director_error').html('');
                $('#director_name').val(response.director.name);
                $('#director_passport_nrc').val(response.director.passport_nrc);
                $('#director_address').val(response.director.address);
                $('#director_f_address').val(response.director.f_address);
                $('#director_phone').val(response.director.phone);
                $('#director_email').val(response.director.email);
                $('#director_nationality_id').val(response.director.nationality_id);
                directorRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#director_message').html('');
                    $('#director_error').html(`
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
    function directorRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-directors',
            success: function (res) {
                $('.director_table_data').html(res);
            }
        });
    };
    //delete
    $(document).on('click', '#director_delete', function (e) {
        const d_id = $(this).val();
        e.preventDefault()
        $('#reject_modal').show();
        $('#yes1_btn').click(function () {
            $.ajax({
                method: 'DELETE',
                url: '/director-delete/' + d_id,
                success: function (res) {
                    $('#director-del-msg').show();
                    $('.director_del_alert').html(res.message);
                    $('#reject_modal').hide();
                    directorRender();
                }
            });
        });

        $('#no1_btn, #no1_icon').click(function () {
            $('#reject_modal').hide();
        });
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
        $('#shareholder-modal').hide();
        $('.shareholder_form')[0].reset();
        $('#shareholder_message, #shareholder_error').html('');
    });
    //add
    $(document).on('click', '#shareholder_add', function () {
        $('#shareholder_save').removeClass('hidden');
        $('#shareholder_update').addClass('hidden');
        $('#shareholder-modal').show();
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
                console.log(res);
                $('#shareholder_name').val(res.name);
                $('#shareholder_designation').val(res.designation);
                $('#shareholder_passport_nrc').val(res.passport_nrc);
                $('#shareholder_address').val(res.address);
                $('#shareholder_phone').val(res.phone);
                $('#shareholder_email').val(res.email);
                $('#shareholder_nationality_id').val(res.nationality_id);
                $('#shareholder_update').val(res.id);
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
                shareholderRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#director_message').html('');
                    $('#director_error').html(`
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
        console.log(s_id);
        e.preventDefault()
        $('#reject_modal').show();
        $('#yes1_btn').click(function () {
            $.ajax({
                method: 'DELETE',
                url: '/shareholder-delete/' + s_id,
                success: function (res) {
                    $('#reject_modal').hide();
                    $('#shareholder-del-msg').show();
                    $('.shareholder_del_alert').html(res.message);
                    shareholderRender();
                }
            })

        });

        $('#no1_btn, #no1_icon').click(function () {
            $('#reject_modal').hide();
        });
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
});
