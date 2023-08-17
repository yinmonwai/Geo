$(document).ready(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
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

    // $('#local_labour_male, #local_labour_female, #foreign_director_male, #foreign_director_female, #foreign_technician_male, #foreign_technician_female, #foreign_dependent_male, #foreign_dependent_female').on('input', function() {
    //     const l_male = parseInt($('#local_labour_male').val()) || 0;
    //     const l_female = parseInt($('#local_labour_female').val()) || 0;
    //     const f_dir_male = parseInt($('#foreign_director_male').val()) || 0;
    //     const f_dir_female = parseInt($('#foreign_director_female').val()) || 0;
    //     const f_t_male = parseInt($('#foreign_technician_male').val()) || 0;
    //     const f_t_female = parseInt($('#foreign_technician_female').val()) || 0;
    //     const f_de_male = parseInt($('#foreign_dependent_male').val()) || 0;
    //     const f_de_female = parseInt($('#foreign_dependent_female').val()) || 0;
    //     const l_sum = l_male + l_female;
    //     const f_dir_sum = f_dir_male + f_dir_female;
    //     const f_t_sum = f_t_male + f_t_female;
    //     const f_de_sum = f_de_male + f_de_female;
    //     $('#local_labour_total').val(l_sum);
    //     $('#foreign_director_total').val(f_dir_sum);
    //     $('#foreign_technician_total').val(f_t_sum);
    //     $('#foreign_dependent_total').val(f_de_sum);
    // });

    //Employee List
    //alert
    $('#employee-del-close').click(function () {
        $('#employee-del-msg').slideUp(400);
    });
    //search
    $(document).on('click', '#employeeSearch', function (e) {
        e.preventDefault();
        let data = $('#employeeInput').val();
        $.ajax({
            method: 'GET',
            url: '/employee_search',
            data: {'item': data},
            success:function(res){
                $('.employee_table_data').html(res);
            }
        })
    });

    //modal close
    $('#employee_close, #employee-close-btn').on('click', function () {
        $('#employee-modal').hide();
        $('.employee_form')[0].reset();
        $('#employee_id').val('');
        $('#employee_message, #employee_error').html('');
    });

    // add
    $(document).on('click', '#employee_add', function () {
        $('#employee_save').removeClass('hidden');
        $('#employee_update').addClass('hidden');
        $('#employee_status_id').change();
        $('#employee-modal').show();
    });
    $('#employee_save').on('click', function () {
        var form = document.getElementById('employee_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/employee-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#employee_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#employee_error').html('');
                $('.employee_form')[0].reset();
                employeeRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#employee_message').html('');
                    $('#employee_error').html(`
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
    $(document).on('click', '.employee_edit', function () {
        $('#employee_update').removeClass('hidden');
        $('#employee_save').addClass('hidden');
        var employee_id = $(this).val();
        $.ajax({
            method: 'GET',
            url: '/employee/' + employee_id,
            success: function (res) {
                $('#employee_id').val(res.id);
                $('#employee_status_id').val(res.status_id);
                $('#employee_local').val(res.e_local);
                $('#employee_foreign').val(res.e_foreign);
                $('#employee_local_condition').val(res.el_condition);
                $('#employee_foreign_condition').val(res.ef_condition);
                $('#employee_meeting_no').val(res.meeting_number);
                $('#employee_meeting_date').val(res.meeting_date);
                $('#employee_update').val(res.id);
                $('#employee-modal').show();
                if (res.status_id == 1) {
                    $('#employee_local_div').hide();
                    $('#employee_foreign_div').hide();
                    $('#employee_local_condition').val('');
                    $('#employee_foreign_condition').val('');
                }
                else {
                    $('#employee_local_div').show();
                    $('#employee_foreign_div').show();
                }
            }
        })
    });
    $('#employee_update').on('click', function () {
        var employee_id = $(this).val();
        var form = document.getElementById('employee_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/employee-update/' + employee_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#employee_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#employee_error').html('');
                $('#employee_status_id').val(response.employee.status_id);
                $('#employee_local').val(response.employee.e_local);
                $('#employee_foreign').val(response.employee.e_foreign);
                $('#employee_local_condition').val(response.employee.el_condition);
                $('#employee_foreign_condition').val(response.employee.ef_condition);
                $('#employee_meeting_no').val(response.employee.meeting_number);
                $('#employee_meeting_date').val(response.employee.meeting_date);
                employeeRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#employee_message').html('');
                    $('#employee_error').html(`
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
    function employeeRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-employees',
            success: function (res) {
                $('.employee_table_data').html(res);
            }
        });
    };
    //delete
    $(document).on('click', '#employee_delete', function (e) {
        const b_id = $(this).val();
        e.preventDefault()
        $('#employee_reject_modal').show();
        $('#employee_yes').val(b_id);
    });
    $('#employee_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/employee-delete/' + delete_id,
            success: function (res) {
                $('#employee-del-msg').show();
                $('.employee_del_alert').html(res.message);
                $('#employee_reject_modal').hide();
                employeeRender();
            }
        });
    });

    $('#employee_no, #employee_noIcon').click(function () {
        $('#employee_reject_modal').hide();
    });
    // pagination
    $(document).on('click', '.employee_pagination a', function (e) {
        e.preventDefault();
        let employeepage = $(this).attr('href').split('page=')[1]
        employee_record(employeepage)
    });

    function employee_record(employeepage) {
        $.ajax({
            url: "/employee-paginate?page=" + employeepage,
            success: function (res) {
                $('.employee_table_data').html(res);
            }
        });
    }
    $(document).on('change', '#employee_status_id', function(e){
        let status = $(this).val();
        if (status == 1 || status == '') {employee_id
            $('#employee_local_div').hide();
            $('#employee_foreign_div').hide();
            $('#employee_local_condition').val('');
            $('#employee_foreign_condition').val('');
        } else {
            $('#employee_local_div').show();
            $('#employee_foreign_div').show();
        }
    });

    $("#construct_BBC").change(function (e) {
        e.preventDefault();
        $(this).val() == 1 ? $("#construct_attach_div").show() : $("#construct_attach_div").hide();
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

    // general amend add
    $(document).on('click', '#general_amend_add', function () {
        $("#general_amend_modal").show();
        $("#general_amend_save").removeClass('hidden');
        $("#general_ammmand_update").addClass('hidden');
    });

    // general amend close and close btn
    $("#general_amend_close_btn, #general_amend_close").on('click', function () {
        $("#general_amend_modal").hide();
        $(".general_amend_form")[0].reset();
        $("#general_amend_id").val('');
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
                $("#meeting_number").val(response.meeting_number);
                $("#meeting_date").val(response.meeting_date);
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
                $("#meeting_number").val(response.generalAmendData.meeting_number);
                $("#meeting_date").val(response.generalAmendData.meeting_date);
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
});
