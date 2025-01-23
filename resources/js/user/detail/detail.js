$(document).ready(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '#appointedlabour_nope, #general_amend_nope, #raw_nope, #product_nope', function (){
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#confirm_cancel_modal').hide();
    });

    $('#detail-close').click(function() {
        $('#detail-msg').slideUp(400);
    });

    $('#environment_plan').change(function(){
        var environment_plan_value = $(this).val();
        if(environment_plan_value == 1){
            $('.enplan_date').removeClass('hidden');
            $('.enplan_letterno').removeClass('hidden');
            $('#environment_plan_date').prop('required', true);
            $('#environment_letterNo').prop('required', true);
            $("#enviromental_manage_plan_div").show();
        }else{
            $('#environment_plan_date').prop('required', false);
            $('#environment_letterNo').prop('required', false);
            $('#environment_plan_date').val('');
            $('#environment_letterNo').val('');
            $('.enplan_date').addClass('hidden');
            $('.enplan_letterno').addClass('hidden');
            $("#enviromental_manage_plan_div").hide();
        }
    }).change();

    $('#industry_reg').change(function(){
        var industry_reg_value = $(this).val();
        if(industry_reg_value == 1){
            $('.ind_reg_no, .ind_reg_date').removeClass('hidden');
            $('#industry_reg_no').prop('required', true);
            $('#industry_reg_date').prop('required', true);
            $("#industry_reg_attach_div").show();
        }else{
            $('#industry_reg_no').prop('required', false);
            $('#industry_reg_date').prop('required', false);
            $('#industry_reg_no, #industry_reg_date').val('');
            $('.ind_reg_no, .ind_reg_date').addClass('hidden');
            $("#industry_reg_attach_div").hide();
        }
    }).change();

    $('#fire_insurance').change(function(){
        var fire_insurance_value = $(this).val();
        if(fire_insurance_value == 1){
            $('.fire_ins').removeClass('hidden');
            $('#fire_insurance_com').prop('required', true);
        }else{
            $('#fire_insurance_com').prop('required', false);
            $('#fire_insurance_com').val('');
            $('.fire_ins').addClass('hidden');
        }
    }).change();

    $('#local_appointed_male, #local_appointed_female, #foreign_appointed_male, #foreign_appointed_female').on('input', function() {
        const l_appoint_male = parseInt($('#local_appointed_male').val()) || 0;
        const l_appoint_female = parseInt($('#local_appointed_female').val()) || 0;
        const f_appoint_male = parseInt($('#foreign_appointed_male').val()) || 0;
        const f_appoint_female = parseInt($('#foreign_appointed_female').val()) || 0;
        const l_appoint_sum = l_appoint_male + l_appoint_female;
        const f_appoint_sum = f_appoint_male + f_appoint_female;
        $('#local_appointed_total').val(l_appoint_sum);
        $('#foreign_appointed_total').val(f_appoint_sum);
    }).trigger('input');

      $('#proposal_local, #local_increased, #proposal_foreign, #foreign_increased').on('input', function() {
        const proposal_local = parseInt($('#proposal_local').val()) || 0;
        const local_increased = parseInt($('#local_increased').val()) || 0;
        const proposal_foreign = parseInt($('#proposal_foreign').val()) || 0;
        const foreign_increased = parseInt($('#foreign_increased').val()) || 0;
        const l_sum = proposal_local + local_increased;
        const f_sum = proposal_foreign + foreign_increased;
        $('#proposal_total').val(l_sum);
        $('#foreign_proposal_total').val(f_sum);
    }).trigger('input');

    //AppointedLabour List
    //alert
    $('#appointedlabour-del-close').click(function () {
        $('#appointedlabour-del-msg').slideUp(400);
    });
    //search
    $(document).on('click', '#appointedlabourSearch', function (e) {
        e.preventDefault();
        let data = $('#appointedlabourInput').val();
        $.ajax({
            method: 'GET',
            url: '/appointedlabour_search',
            data: {'item': data},
            success:function(res){
                $('.appointedlabour_table_data').html(res);
            }
        })
    });

    //modal close
    $('#appointedlabour_close, #appointedlabour-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'appointedlabour_cancel_confirm');
        $('.nope_btn').attr('id', 'appointedlabour_nope');
    });

    $(document).on('click', '#appointedlabour_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#appointedlabour-modal').hide();
        $('.appointedlabour_form')[0].reset();
        $('#appointedlabour_id').val('');
        $('#appointedlabour_message, #appointedlabour_error').html('');
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#formc_attach, #labour_card_attach, #mic_approve_letter_attach, #extract_form_attach').hide();
    });

    // add
    $(document).on('click', '#appointedlabour_add', function () {
        $('.labour_image').prop('src', '');
        $('#appointedlabour_save').removeClass('hidden');
        $('#appointedlabour_update').addClass('hidden');
        $('#appointedlabour_labourtype_id').change();
        $('#appointedlabour-modal').show();
        $('#formc_attach, #labour_card_attach, #mic_approve_letter_attach, #extract_form_attach').hide();
    });

    $('#appointedlabour_save').on('click', function () {
        var form = document.getElementById('appointedlabour_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/appointedlabour-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('.labour_image').prop('src', '');
                $('#appointedlabour_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#appointedlabour_error').html('');
                $('.appointedlabour_form')[0].reset();
                appointedlabourRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#appointedlabour_message').html('');
                    $('#appointedlabour_error').html(`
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
    $(document).on('click', '.appointedlabour_edit', function () {
        $('#appointedlabour_update').removeClass('hidden');
        $('#appointedlabour_save').addClass('hidden');
        var appointedlabour_id = $(this).val();
        $.ajax({
            method: 'GET',
            url: '/appointedlabour/' + appointedlabour_id,
            success: function (res) {
                console.log(res.image);
                $('.labour_image').prop('src', 'storage/' + res.image);
                $('#appointedlabour_id').val(res.id);
                $('#appointedlabour_labourtype_id').val(res.labourtype_id).trigger('change');
                $('#appointedlabour_honorific_id').val(res.honorific_id);
                $('#appointedlabour_name').val(res.name);
                $('#appointedlabour_rank').val(res.rank);
                $('#appointedlabour_qualification').val(res.qualification);
                $('#appointedlabour_passport').val(res.passport);
                $('#appointedlabour_phone').val(res.phone);
                $('#appointedlabour_dateofbirth').val(res.dateofbirth);
                $('#appointedlabour_formcaddress').val(res.formcaddress);
                $('#appointedlabour_permanent_address').val(res.permanent_address);
                $('#appointedlabour_relation').val(res.relation);
                $('#appointedlabour_meeting_number').val(res.meeting_number);
                $('#appointedlabour_meeting_date').val(res.meeting_date);
                $('#appointedlabour_gender').val(res.gender);
                $('#appointedlabour_update').val(res.id);

                if (res.formc) {
                    $('#formc_attach').prop('href', 'storage/' + res.formc);
                    $('#formc_attach').show();
                } else {
                    $('#formc_attach').prop('href', '');
                    $('#formc_attach').hide();
                }

                if (res.labour_card) {
                    $('#labour_card_attach').prop('href', 'storage/' + res.labour_card);
                    $('#labour_card_attach').show();
                } else {
                    $('#labour_card_attach').prop('href', '');
                    $('#labour_card_attach').hide();
                }

                if (res.mic_approve_letter) {
                    $('#mic_approve_letter_attach').prop('href', 'storage/' + res.mic_approve_letter);
                    $('#mic_approve_letter_attach').show();
                } else {
                    $('#mic_approve_letter_attach').prop('href', '');
                    $('#mic_approve_letter_attach').hide();
                }

                if (res.extract_form) {
                    $('#extract_form_attach').prop('href', 'storage/' + res.extract_form);
                    $('#extract_form_attach').show();
                } else {
                    $('#extract_form_attach').prop('href', '');
                    $('#extract_form_attach').hide();
                }

                $('#appointedlabour-modal').show();
            }
        })
    });
    $('#appointedlabour_update').on('click', function () {
        var appointedlabour_id = $(this).val();
        var form = document.getElementById('appointedlabour_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/appointedlabour-update/' + appointedlabour_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#appointedlabour_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#appointedlabour_error').html('');
                $('.labour_image').prop('src', 'storage/' + response.appointedlabour.image);
                $('#appointedlabour_labourtype_id').val(response.appointedlabour.labourtype_id).trigger('change');
                $('#appointedlabour_honorific_id').val(response.appointedlabour.honorific_id);
                $('#appointedlabour_name').val(response.appointedlabour.name);
                $('#appointedlabour_rank').val(response.appointedlabour.rank);
                $('#appointedlabour_qualification').val(response.appointedlabour.qualification);
                $('#appointedlabour_passport').val(response.appointedlabour.passport);
                $('#appointedlabour_phone').val(response.appointedlabour.phone);
                $('#appointedlabour_dateofbirth').val(response.appointedlabour.dateofbirth);
                $('#appointedlabour_formcaddress').val(response.appointedlabour.formcaddress);
                $('#appointedlabour_permanent_address').val(response.appointedlabour.permanent_address);
                $('#appointedlabour_relation').val(response.appointedlabour.relation);
                $('#appointedlabour_meeting_number').val(response.appointedlabour.meeting_number);
                $('#appointedlabour_meeting_date').val(response.appointedlabour.meeting_date);
                $('#appointedlabour_gender').val(response.appointedlabour.gender);
                appointedlabourRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#appointedlabour_message').html('');
                    $('#appointedlabour_error').html(`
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
    function appointedlabourRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-appointedlabours',
            success: function (res) {
                $('.appointedlabour_table_data').html(res);
            }
        });
    };
    //delete
    $(document).on('click', '#appointedlabour_delete', function (e) {
        const b_id = $(this).val();
        e.preventDefault()
        $('#appointedlabour_reject_modal').show();
        $('#appointedlabour_yes').val(b_id);
    });
    $('#appointedlabour_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/appointedlabour-delete/' + delete_id,
            success: function (res) {
                $('#appointedlabour-del-msg').show();
                $('.appointedlabour_del_alert').html(res.message);
                $('#appointedlabour_reject_modal').hide();
                appointedlabourRender();
            }
        });
    });

    $('#appointedlabour_no, #appointedlabour_noIcon').click(function () {
        $('#appointedlabour_reject_modal').hide();
    });
    // pagination
    $(document).on('click', '.appointedlabour_pagination a', function (e) {
        e.preventDefault();
        let appointedlabourpage = $(this).attr('href').split('page=')[1]
        appointedlabour_record(appointedlabourpage)
    });

    function appointedlabour_record(appointedlabourpage) {
        $.ajax({
            url: "/appointedlabour-paginate?page=" + appointedlabourpage,
            success: function (res) {
                $('.appointedlabour_table_data').html(res);
            }
        });
    }

    $('#appointedlabour_labourtype_id').on('change', function(){
        let labourtype = $(this).val();
        if (labourtype == 1) {
            $('.foreigntech_only').show();
            $('.foreigntech_director').show();
            $('.director_only').hide();
            $('.dependent_only').hide();
            $('#extract_form, #appointedlabour_meeting_number, #appointedlabour_meeting_date, #appointedlabour_relation').val('');
        } else if (labourtype == 2) {
            $('.foreigntech_only').hide();
            $('.foreigntech_director').show();
            $('.director_only').show();
            $('.dependent_only').hide();
            $('#labour_card, #mic_approve_letter, #appointedlabour_relation').val('');
        } else if (labourtype == 3) {
            $('.foreigntech_only').hide();
            $('.director_only').hide();
            $('.foreigntech_director').hide();
            $('.dependent_only').show();
            $('#extract_form, #appointedlabour_meeting_number, #appointedlabour_meeting_date, #labour_card, #mic_approve_letter, .foreigntech_director').val('');
        } else {
            $('.foreigntech_only').hide();
            $('.director_only').hide();
            $('.dependent_only').hide();
            $('.foreigntech_director').hide();
            $('#extract_form, #appointedlabour_meeting_number, #appointedlabour_meeting_date, #labour_card, #mic_approve_letter, #appointedlabour_relation, .foreigntech_director').val('');
        }
    }).trigger('change');

    $('#image').on('change', function(e){
        var file = e.target.files[0];
        var preview = $('.labour_image');
        var url = URL.createObjectURL(file);
        preview.removeClass('opacity-0');
        preview.prop('src', url);
    });

    $("#construct_BCC").change(function (e) {
        e.preventDefault();
        $(this).val() == 1 ? $("#construct_attach_div").show() : $("#construct_attach_div").hide();
    }).change();

    $("#construct_permit").change(function (e) {
        e.preventDefault();
        $(this).val() == 1 ? $("#construct_permit_attach").show() : $("#construct_permit_attach").hide();
    }).change();

    $('#fire_insurance').change(function (e) {
        e.preventDefault();
        $(this).val() == 1 ?  $("#fire_insu_attach_div").show() :  $("#fire_insu_attach_div").hide();
    }).change();

    $("#municipal_business_license").change(function (e) {
        e.preventDefault();
        $(this).val() == 1 ? $("#municipal_attach_div").show() : $("#municipal_attach_div").hide();

    }).change();

    $('#export_import_license').change(function (e) {
        e.preventDefault();
        $(this).val() == 1 ? $("#export_inport_attach_div").show() : $("#export_inport_attach_div").hide();
    }).change();

    $('#fire_recommendation').change(function (e) {
        e.preventDefault();
        $(this).val() == 1 ? $("#recommendation_attach_div").show() : $("#recommendation_attach_div").hide();
    }).change();

    $('#hotel_license_complete').change(function (e) {
        e.preventDefault();
        $(this).val() == 1 ? $("#hotel_license_attach_div").show() : $("#hotel_license_attach_div").hide();
    }).change();

    // general amend add
    $(document).on('click', '#general_amend_add', function () {
        $("#general_amend_modal").show();
        $("#general_amend_save").removeClass('hidden');
        $("#general_ammmand_update").addClass('hidden');
    });

    // general amend close and close btn
    $("#general_amend_close_btn, #general_amend_close").on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'general_amend_cancel_confirm');
        $('.nope_btn').attr('id', 'general_amend_nope');
    });

    $(document).on('click', '#general_amend_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $("#general_amend_modal").hide();
        $(".general_amend_form")[0].reset();
        $("#general_amend_id").val('');
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $("#general_amend_msg, #general_amend_error").html('');
    });

    // general Rander
    function generalAmendRender () {
        $.ajax({
            type: "GET",
            url: "/generalAmendRender",
            success: function (response) {
                $(".general_amend_table").html(response);
            }
        });
    }

    // pagination
    $(document).on('click', '.general_amend_pagination a', function (e) {
        e.preventDefault();
        let paginationPage = $(this).attr('href').split('page=')[1];
        generalAmendRecord(paginationPage);
    });

    function generalAmendRecord(paginationPage) {
        $.ajax({
            type: "GET",
            url: "/generalAmendPagination?page=" + paginationPage,
            success: function (response) {
                console.log(response);
                $(".general_amend_table").html(response);
            }
        });
    }

    // general amend search
    $("#generalAmendSearch").on('click', function (e) {
        e.preventDefault();
        let generalAmendInput = $("#generalAmendInput").val();
        $.ajax({
            type: "POST",
            url: "/generalAmendSearch",
            data: {item: generalAmendInput},
            success: function (response) {
                $(".general_amend_table").html(response);
            }
        });
    });

    // general amend create
    $("#general_amend_save").on('click', function () {
        let form = document.getElementById('general_amend_form');
        let formData = new FormData(form);

        $.ajax({
            type: "POST",
            url: "/generalAmendCreate",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#general_amend_error').html('');
                $('#general_amend_msg').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $(".general_amend_form")[0].reset();
                generalAmendRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#general_amend_msg').html('');
                    $('#general_amend_error').html(`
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


    // general amend edit
    $(document).on('click', '.general_amend_edit', function (e) {
        e.preventDefault();
        let id = $(this).val();
        $("#general_amend_modal").show();
        $("#general_ammmand_update").removeClass('hidden');
        $("#general_amend_save").addClass('hidden');

        $.ajax({
            type: "GET",
            url: "/generalAmendEdit/" + id,
            success: function (response) {
                $("#general_amend_id").val(response.id);
                $("#status_id").val(response.status_id);
                $("#general_amend_information").val(response.general_amend_information);
                $("#general_meeting_number").val(response.meeting_number);
                $("#general_meeting_date").val(response.meeting_date);
            }
       });
    });

    $(document).on('click', "#general_ammmand_update", function () {
        let id = $("#general_amend_id").val();
        let form = document.getElementById('general_amend_form');
        let formData = new FormData(form)

        $.ajax({
            type: "POST",
            url: "/generalAmend/" + id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#general_amend_msg').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $("#general_amend_id").val(response.generalAmendData.id);
                $("#status_id").val(response.generalAmendData.status_id);
                $("#general_amend_information").val(response.generalAmendData.general_amend_information);
                $("#general_meeting_number").val(response.generalAmendData.meeting_number);
                $("#general_meeting_date").val(response.generalAmendData.meeting_date);
                $('#general_amend_error').html('');
                generalAmendRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#general_amend_msg').html('');
                    $('#general_amend_error').html(`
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

    // general amend delete
    $(document).on('click', '#general_amend_delete', function (e) {
        e.preventDefault();
        let id = $(this).val();
        $("#general_amend_yes").val(id);
        $("#general_amend_reject_modal").show();
    });

    $("#general_amend_modal_noIcon, #general_amend_no").on('click', function (e) {
        e.preventDefault();
        $("#general_amend_reject_modal").hide();
    });

    $(document).on('click', '#general_amend_yes', function (e) {
        let generalAmendId = $(this).val();

        $.ajax({
            type: "POST",
            url: "/generalAmendDelete/" + generalAmendId,
            success: function (response) {
                $('#general_amend_del_msg').show();
                $('.general_amend_del_alert').html(response.message);
                $('#general_amend_reject_modal').hide();
                generalAmendRender();
            }
        });
    });

    $("#general_amend_alert_close").click('click', function () {
        $("#general_amend_del_msg").slideUp(400);
    });

    //raw_material
    $('#raw_alert_close').click(function () {
        $('#raw_del_msg').slideUp(400);
    });

    //pagination
    $(document).on('click', '.raw_pagination a', function (e) {
        e.preventDefault();
        let rawpage = $(this).attr('href').split('page=')[1]
        raw_record(rawpage)
    });

    function raw_record(rawpage) {
        $.ajax({
            url: "/raw-paginate?page=" + rawpage,
            success: function (res) {
                $('.raw_table_wrapper').html(res);
            }
        });
    }
    //Search
    $(document).on('click', '#raw_search', function (e) {
        e.preventDefault();
        let data = $('#raw_input').val();
        $.ajax({
            method: 'GET',
            url: '/raw_search',
            data: {'item': data},
            success:function(res){
                $('.raw_table_wrapper').html(res);
            }
        })
    });

    //modal close
    $('#raw_close, #raw_close_btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'raw_cancel_confirm');
        $('.nope_btn').attr('id', 'raw_nope');
    });

    $(document).on('click', '#raw_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#raw_modal').hide();
        $('.raw_form')[0].reset();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#raw_id').val('');
        $('#raw_msg, #raw_error').html('');
    });

    //add
    $(document).on('click', '#raw_add', function () {
        $('#raw_save').removeClass('hidden');
        $('#raw_update').addClass('hidden');
        $('#raw_modal').show();
    });
    $('#raw_save').on('click', function () {
        var form = document.getElementById('raw_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/raw-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#raw_msg').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#raw_error').html('');
                $('.raw_form')[0].reset();
                rawRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#raw_msg').html('');
                    $('#raw_error').html(`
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
    $(document).on('click', '.raw_edit', function () {
        $('#raw_update').removeClass('hidden');
        $('#raw_save').addClass('hidden');
        var raw_id = $(this).val();
        console.log(raw_id);
        $.ajax({
            method: 'GET',
            url: '/raw/' + raw_id,
            success: function (res) { //res is the return value from controller
                console.log(res);
                $('#raw_id').val(res.id);
                $('#raw_status_id').val(res.raw_status_id);
                if (res.raw_attach) {
                    $('#raw_material_attach').prop('href', 'storage/' + res.raw_attach);
                    $('#raw_material_attach').show();
                } else {
                    $('#raw_material_attach').prop('href', '');
                    $('#raw_material_attach').hide();
                }
                $('#raw_update').val(res.id);
                $('#raw_modal').show();
            }
        })
    });
    $('#raw_update').on('click', function () {
        var raw_id = $(this).val();
        var form = document.getElementById('raw_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/raw-update/' + raw_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#raw_msg').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#raw_error').html('');
                $('#raw_status_id').val(response.raw.raw_status_id);
                $('#raw_material_attach').prop('href', 'storage/' + response.raw.raw_attach);
                rawRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#raw_msg').html('');
                    $('#raw_error').html(`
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

    function rawRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-raws',
            success: function (res) {
                $('.raw_table_wrapper').html(res);
            }
        });
    };

    //delete
    $(document).on('click', '.raw_delete', function (e) {
        const c_id = $(this).val();
        e.preventDefault()
        $('#raw_reject_modal').show();
        $('#raw_yes').val(c_id);
    });

    $('#raw_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/raw-delete/' + delete_id,
            success: function (res) {
                $('#raw_del_msg').show();
                $('.raw_del_alert').html(res.message);
                $('#raw_reject_modal').hide();
                rawRender();
            }
        });
    });

    $('#raw_no, #raw_noIcon').click(function () {
        $('#raw_reject_modal').hide();
    });

    //product_list
    $('#product_alert_close').click(function () {
        $('#product_del_msg').slideUp(400);
    });

    //pagination
    $(document).on('click', '.product_pagination a', function (e) {
        e.preventDefault();
        let productpage = $(this).attr('href').split('page=')[1]
        product_record(productpage)
    });

    function product_record(productpage) {
        $.ajax({
            url: "/product-paginate?page=" + productpage,
            success: function (res) {
                $('.product_table_wrapper').html(res);
            }
        });
    }

    //Search
    $(document).on('click', '#product_search', function (e) {
        e.preventDefault();
        let data = $('#product_input').val();
        $.ajax({
            method: 'GET',
            url: '/product_search',
            data: {'item': data},
            success:function(res){
                $('.product_table_wrapper').html(res);
            }
        })
    });

    //modal close
    $('#product_close, #product_close_btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'product_cancel_confirm');
        $('.nope_btn').attr('id', 'product_nope');
    });

    $(document).on('click', '#product_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#product_modal').hide();
        $('.product_form')[0].reset();
        $('#product_id').val('');
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#product_msg, #product_error').html('');
    });

    //add
    $(document).on('click', '#product_add', function () {
        $('#product_save').removeClass('hidden');
        $('#product_update').addClass('hidden');
        $('#product_modal').show();
    });
    $('#product_save').on('click', function () {
        var form = document.getElementById('product_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/product-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#product_msg').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#product_error').html('');
                $('.product_form')[0].reset();
                productRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#product_msg').html('');
                    $('#product_error').html(`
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
    $(document).on('click', '.product_edit', function () {
        $('#product_update').removeClass('hidden');
        $('#product_save').addClass('hidden');
        var product_id = $(this).val();
        console.log(product_id);
        $.ajax({
            method: 'GET',
            url: '/product/' + product_id,
            success: function (res) { //res is the return value from controller
                console.log(res);
                $('#product_id').val(res.id);
                $('#product_status_id').val(res.product_status_id);
                if (res.product_attach) {
                    $('#product_list_attach').prop('href', 'storage/' + res.product_attach);
                    $('#product_list_attach').show();
                } else {
                    $('#product_list_attach').prop('href', '');
                    $('#product_list_attach').hide();
                }
                $('#product_update').val(res.id);
                $('#product_modal').show();
            }
        })
    });
    $('#product_update').on('click', function () {
        var product_id = $(this).val();
        var form = document.getElementById('product_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/product-update/' + product_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#product_msg').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#product_error').html('');
                $('#product_status_id').val(response.product.product_status_id);
                $('#product_list_attach').prop('href', 'storage/' + response.product.product_attach);
                productRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#product_msg').html('');
                    $('#product_error').html(`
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

    function productRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-products',
            success: function (res) {
                $('.product_table_wrapper').html(res);
            }
        });
    };

    //delete
    $(document).on('click', '.product_delete', function (e) {
        const c_id = $(this).val();
        e.preventDefault()
        $('#product_reject_modal').show();
        $('#product_yes').val(c_id);
    });

    $('#product_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/product-delete/' + delete_id,
            success: function (res) {
                $('#product_del_msg').show();
                $('.product_del_alert').html(res.message);
                $('#product_reject_modal').hide();
                productRender();
            }
        });
    });

    $('#product_no, #product_noIcon').click(function () {
        $('#product_reject_modal').hide();
    });

});
