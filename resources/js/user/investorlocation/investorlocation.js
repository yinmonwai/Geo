//image preview
$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '#landArea_nope, #investment_location_nope', function (){
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#confirm_cancel_modal').hide();
    });

    $('#cover').on('change', function (e) {
        var file1 = e.target.files[0];
        var preview = $('.preview_cover');
        var url = URL.createObjectURL(file1);
        preview.removeClass('opacity-0');
        preview.prop('src', url);
    });
    $('#frontcover').on('change', function (e) {
        var file2 = e.target.files[0];
        var frontcover = $('.frontview_cover');
        var url = URL.createObjectURL(file2);
        frontcover.removeClass('opacity-0');
        frontcover.prop('src', url);
    });
    $('#insidecover').on('change', function (e) {
        var file3 = e.target.files[0];
        var insidecover = $('.insideview_cover');
        var url = URL.createObjectURL(file3);
        insidecover.removeClass('opacity-0');
        insidecover.prop('src', url);
    });
    $(document).ready(function () {
        $('#invloc-close').click(function () {
            $('#invloc-msg').slideUp(400);
        });
    });

    //ajax for district and townships
    var profiles = JSON.parse(document.getElementById('investor_profile').textContent);
    $('#region_id').change(function () {
        // console.log(profiles.district_id);
        var regionId = $(this).val();
        if (regionId) {
            $.ajax({
                url: "/district_businesszone/" + regionId,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    $('#district_id').empty();
                    $('#district_id').append('<option value="">Select a District</option>');
                    $('#businesszone_id').empty();
                    $('#businesszone_id').append('<option value="">Select a Business Zone</option>');
                    $.each(data.district, function (key, value) {
                        var option = `<option value="${value.id}" ${profiles.district_id == value.id ? 'selected ' : ''}>${value.name_mm}</option>`
                        $('#district_id').append(option);
                    });
                    $.each(data.businesszone, function (key, value) {
                        var businesszones = `<option value="${value.id}" ${profiles.businesszone_id == value.id ? 'selected ' : ''}>${value.name_mm}</option>`;
                        $('#businesszone_id').append(businesszones);
                    });
                    $('#district_id, #businesszone_id').change();
                }
            });
        } else {
            $('#township_id').empty();
            $('#township_id').append('<option value="">Select a Township</option>');
            $('#district_id').empty();
            $('#district_id').append('<option value="">Select a District</option>');
        }
    }).change();

    $('#district_id').change(function() {
        var districtId = $(this).val();
        if (districtId) {
            $.ajax({
                url: "/township/" + districtId,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    $('#township_id').empty();
                    $('#township_id').append('<option value="">Select a Township</option>');
                    $.each(data, function (key, value) {
                        var option = `<option value="${value.id}" ${profiles.township_id == value.id ? 'selected' : ''}>${value.name_mm}</option>`
                        $('#township_id').append(option);
                    });
                }
            });
        } else {
            $('#township_id').empty();
            $('#township_id').append('<option value="">Select a Township</option>');
        }
    });
    $('#landtype_id').change(function() {
        var selectedOption = $(this).find(':selected');
        if (selectedOption.hasClass('otherlandtype')) {
            console.log(selectedOption);
            $('#otherLandType').removeClass('hidden');
            $('.other_land_type').prop('required', true);
        } else {
          $('#otherLandType').addClass('hidden');
          $('.other_land_type').prop('required', false);
          $('.other_land_type').val('');
        }
    }).change();
    //land area
    $('#landArea-del-close').click(function () {
        $('#landArea-del-msg').slideUp(400);
    });

    $('#landArea_close, #landArea-close-btn').on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'landArea_cancel_confirm');
        $('.nope_btn').attr('id', 'landArea_nope');
    });

    $(document).on('click', '#landArea_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $('#landArea-modal').hide();
        $('.landArea_form')[0].reset();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $('#landArea_message, #landArea_error').html('');
    });

    $(document).on('click', '#landAreaSearch', function (e) {
        e.preventDefault();
        let data = $('#landAreaInput').val();
        $.ajax({
            method: 'GET',
            url: '/landarea_search',
            data: {'item': data},
            success:function(res){
                $('.landArea_table_data').html(res);
            }
        })
    });

    $(document).on('click','#landArea_add',function(){
        $('#landArea_save').removeClass('hidden');
        $('#landArea_update').addClass('hidden');
        $('#landArea-modal').show();
    });

    $('#landArea_save').on('click', function (){
        var form = document.getElementById('landArea_form_id');
        var formData = new FormData(form);
        $.ajax({
            method : 'POST',
            url: '/landarea-create',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res){
                $('#landArea_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${res.message}
                    </div>
                </div>
                `);
                $('#landArea_error').html('');
                $('.landArea_form')[0].reset();
                landAreaRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#landArea_message').html('');
                    $('#landArea_error').html(`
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

    function landAreaRender() {
        $.ajax({
            method: 'GET',
            url: '/fetch-landareas',
            success: function (res) {
                $('.landArea_table_data').html(res);
            }
        });
    };

    $(document).on('click', '.landArea_edit', function () {
        $('#landArea_update').removeClass('hidden');
        $('#landArea_save').addClass('hidden');
        var landArea_id = $(this).val();
        $.ajax({
            method: 'GET',
            url: '/landarea/' + landArea_id,
            success: function (res) {
                $('#landArea_id').val(res.id);
                $('#landArea_status_id').val(res.status_id);
                if (res.status_id == 1) {
                    $('#land_area_condition').hide();
                    $('#landArea_condition').val('');
                }
                else {
                    $('#land_area_condition').show();
                }
                $('#landArea_area').val(res.area);
                $('#landArea_condition').val(res.condition);
                $('#landArea_meeting_no').val(res.meeting_number);
                $('#landArea_meeting_date').val(res.meeting_date);
                $('landArea_area_square').val(res.area_square);
                $('#landArea_update').val(res.id);
                $('#landArea-modal').show();
            }
        })
    });
    $('#landArea_update').on('click', function () {
        var landArea_id = $(this).val();
        var form = document.getElementById('landArea_form_id');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/landarea-update/' + landArea_id,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#landArea_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div class="ml-3 text-sm font-arial">
                ${response.message}
                </div>
                </div>
                `);
                $('#landArea_error').html('');
                $('#landArea_status_id').val(response.landarea.status_id);
                $('#landArea_meeting_no').val(response.landarea.meeting_number);
                $('#landArea_meeting_date').val(response.landarea.meeting_date);
                $('#land_area_condition').val(response.landarea.condition);
                landAreaRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#landArea_message').html('');
                    $('#landArea_error').html(`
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

    $(document).on('click', '#landArea_delete', function (e) {
        const l_id = $(this).val();
        e.preventDefault()
        $('#landArea_reject_modal').show();
        $('#landArea_yes').val(l_id);
    });
    $('#landArea_yes').click(function () {
        const delete_id = $(this).val();
        $.ajax({
            method: 'DELETE',
            url: '/landarea-delete/' + delete_id,
            success: function (res) {
                $('#landArea-del-msg').show();
                $('.landArea_del_alert').html(res.message);
                $('#landArea_reject_modal').hide();
                landAreaRender();
            }
        });
    });

    $('#landArea_no, #landArea_noIcon').click(function () {
        $('#landArea_reject_modal').hide();
    });

    // pagination
    $(document).on('click', '.landArea_pagination a', function (e) {
        e.preventDefault();
        let landAreapage = $(this).attr('href').split('page=')[1]
        landArea_record(landAreapage)
    });

    function landArea_record(landAreapage) {
        $.ajax({
            url: "/landarea-paginate?page=" + landAreapage,
            success: function (res) {
                $('.landArea_table_data').html(res);
            }
        });
    }

    $(document).on('change', '#landArea_status_id', function(e){
        let status = $(this).val();
        console.log(status);
        if (status == 1 || status == '') {
            $('#land_area_condition').hide();
            $('#landArea_condition').val('');
        } else {
            $('#land_area_condition').show();
        }
    });

    $("#regionId").on('change', function () {
        var regionId = $(this).val();
        if (regionId) {
            $.ajax({
                url: "/districtBusinesszone/" + regionId,
                type: "GET",
                success: function (data) {
                    $('#districtId').empty();
                    $('#districtId').append('<option value="">Select a District</option>');
                    $('#industrialZonId').empty();
                    $('#industrialZonId').append('<option value="">Select an Option</option>');

                    $.each(data.district, function (key, value) {
                            var option = `<option value="${value.id}">${value.name_mm}</option>`
                            $('#districtId').append(option);
                    });
                    $.each(data.businesszone, function (key, value) {
                        var businesszones = `<option value="${value.id}">${value.name_mm}</option>`;
                        $('#industrialZonId').append(businesszones);
                    });
                    $('#districtId, #industrialZonId').change();
                }
            });
        } else {
            $('#townshipId').empty();
            $('#townshipId').append('<option value="">Select a Township</option>');
            $('#districtId').empty();
            $('#districtId').append('<option value="">Select a District</option>');
        }
    }).change();

    $("#districtId").on('change', function () {
        let districtId = $(this).val();
        if (districtId) {
        $.ajax({
            url: "/townShip/" + districtId,
            type: "GET",
            success: function(data) {
                $('#townshipId').empty();
                $('#townshipId').append('<option value="">Select a Township</option>');
                $.each(data, function (key, value) {
                    var option = `<option value="${value.id}">${value.name_mm}</option>`
                    $('#townshipId').append(option);
                });
            }
        });
        } else {
            $('#townshipId').empty();
            $('#townshipId').append('<option value="">Select a Township</option>');
        }
    });

    // investment_location
    $(document).on('click', "#invest_location_add", function () {
        $("#investment_place_modal").show();
        $("#investment_location_save").removeClass('hidden');
        $("#investment_location_update").addClass('hidden');
        $("#districtId").val('');
        $("#districtId").append(`<option>Select a District</option>`);
        $("#townshipId").empty();
        $("#townshipId").append(`<option>Select a Township</option>`);
    });

    // modal close
    $("#investment_location_close, #investment_location_close_btn").on('click', function () {
        $('#confirm_cancel_modal').show();
        $('.cancel_sure_btn').attr('id', 'investment_location_cancel_confirm');
        $('.nope_btn').attr('id', 'investment_location_nope');
    });

    $(document).on('click', '#investment_location_cancel_confirm', function (){
        $('#confirm_cancel_modal').hide();
        $("#investment_place_modal").hide();
        $(".investment_location_form")[0].reset();
        $('.cancel_sure_btn').removeAttr('id');
        $('.nope_btn').removeAttr('id');
        $("#investment_location_message, #investment_location_error").html('');
    });

    // placeOfinvestmentRender
    function placeOfInvestmentRender() {
        $.ajax({
            type: "GET",
            url: "/fetch-ivestmentPlaceRender",
            success: function (response) {
                console.log(response);
                $(".investment_location_table").html(response);
            }
        });
    }

    // pagination
    $(document).on('click', '.investment_place_pagination a', function (e) {
        e.preventDefault();
        let investmentPlacePaginationPage = $(this).attr('href').split('page=')[1];
        paginationRecord(investmentPlacePaginationPage);
    });

    function paginationRecord(investmentPlacePaginationPage) {
        $.ajax({
            type: "GET",
            url: "/investmentPlacePagination?page=" + investmentPlacePaginationPage,
            success: function (response) {
                $('.investment_location_table').html(response);
            }
        });
    }

    // search
    $(document).on('click', '#investment_place_search', function (e) {
        e.preventDefault();
        let investmentPlaceInput = $("#investment_place_input").val();
        console.log(investmentPlaceInput);
        $.ajax({
            type: "GET",
            url: "/investmentPlaceSearch",
            data: { item : investmentPlaceInput },
            success: function (response) {
                $(".investment_location_table").html(response);
            }
        });
    });

    // investment location create
    $('#investment_location_save').on('click', function () {
        var form = document.getElementById('investment_location_form');
        var formData = new FormData(form);
        $.ajax({
            method: 'POST',
            url: '/placeOfInvestmentCreate',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#investment_location_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $('#investment_location_error').html('');
                $('.investment_location_form')[0].reset();
                placeOfInvestmentRender();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    $('#investment_location_message').html('');
                    $('#investment_location_error').html(`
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

    // investment place edit
    $(document).on('click', '.investment_place_edit', function () {
        $('#investment_location_update').removeClass('hidden');
        $('#investment_location_save').addClass('hidden');
        $("#investment_place_modal").show();
        var investmentPlaceId = $(this).val();

        $.ajax({
            method: 'GET',
            url: '/investmentPlaceEdit/' + investmentPlaceId,
            success: function (response) {
                let regionId = $("#regionId").val();
                let dist = response.district_id;
                let town = response.township_id;

                $.ajax({
                    url: "/districtBusinesszone/" + regionId,
                    type: "GET",
                    success: function(data) {
                        $('#districtId').empty();
                        $("#districtId").append(`<option>Select a District</option>`)
                        var option = '';
                        $.each(data.district, function (key, value) {
                            if(value.id == dist){
                                option = `<option selected value="${value.id}">${value.name}</option>`;
                            }else{
                                option = `<option value="${value.id}">${value.name}</option>`;
                            }
                            $('#districtId').append(option);
                        });
                    }
                });

                $.ajax({
                    type: "GET",
                    url: "/townShip/" + dist,
                    success: function (data) {
                        $("#townshipId").empty();
                        $("#townshipId").append(`<option>Select a Township</option>`)
                        var option = ``;
                        $.each(data, function (key, value) {
                            if (value.id == town) {
                                option = `<option selected value=${value.id}>${value.name}</option>`
                            } else {
                                option = `<option value=${value.id}>${value.name}</option>`
                            }
                            $("#townshipId").append(option);
                        });
                    }
                });
                $("#investmentPlaceId").val(response.id);
                $("#status_id").val(response.status_id);
                $("#investment_plot_number").val(response.investment_plot_number);
                $("#myay_tai_number").val(response.myay_tai_number);
                $("#townshipId").val(response.township_id);
                $("#village_input").val(response.village);
                $("#industrialZonId").val(response.industrial_zone_id);
                $('#other_zone').val(response.other_zone);
                $('#industrialZonId').trigger('change');
                $("#investment_street_no").val(response.investment_street_no);
                $("#investment_street_name").val(response.investment_street_name);
                $("#ivplace_meeting_number").val(response.meeting_number);
                $("#ivplace_meeting_date").val(response.meeting_date);
                $("#investment_location_update").val(response.id);

            }
        });
    });

    // investment place update
    $('#investment_location_update').on('click', function () {
        var investmentPlaceId = $(this).val();
        var form = document.getElementById('investment_location_form');
        var formData = new FormData(form);
        console.log(formData);
        $.ajax({
            method: 'POST',
            url: `/updateInvestmentPlace/${investmentPlaceId}`,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                $('#investment_location_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${response.message}
                    </div>
                </div>
                `);
                $("#investmentPlaceId").val(response.placeOfInvestmentData.id);
                $("#status_id").val(response.placeOfInvestmentData.status_id);
                $("#investment_plot_number").val(response.placeOfInvestmentData.investment_plot_number);
                $("#myay_tai_number").val(response.placeOfInvestmentData.myay_tai_number);
                $("#regionId").val(response.placeOfInvestmentData.region_id);
                $("#districtId").val(response.placeOfInvestmentData.district_id);
                $("#townshipId").val(response.placeOfInvestmentData.township_id);
                $("#village_input").val(response.placeOfInvestmentData.village);
                $("#industrialZonId").val(response.placeOfInvestmentData.industrial_zone_id);
                $('#other_zone').val(response.placeOfInvestmentData.other_zone);
                $("#investment_street_no").val(response.placeOfInvestmentData.investment_street_no);
                $("#investment_street_name").val(response.placeOfInvestmentData.investment_street_name);
                $("#ivplace_meeting_number").val(response.placeOfInvestmentData.meeting_number);
                $("#ivplace_meeting_date").val(response.placeOfInvestmentData.meeting_date);
                $("#investment_location_update").val(response.placeOfInvestmentData.id);
                placeOfInvestmentRender();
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

    // investment delete
     $(document).on('click', '#investment_place_delete', function (e) {
        const investmentPlaceId = $(this).val();
        e.preventDefault()
        $('#investment_place_reject_model').show();
        $('#investment_place_yes').val(investmentPlaceId);
    });

    $('#investment_place_yes').click(function () {
        const delete_id = $(this).val();
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        console.log(csrfToken);
        $.ajax({
            method: 'POST',
            url: '/investmentPlaceDelete/' + delete_id,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function (res) {
                $('#investment_place_del_msg').show();
                $('.investment_place_del_alert').html(res.message);
                $('#investment_place_reject_model').hide();
                placeOfInvestmentRender();
            }
        });
    });

    $("#investment_place_no, #investment_place_noIcon").click(function () {
        $("#investment_place_reject_model").hide();
    });

    $("#investment_place_del_close").click(function () {
        $("#investment_place_del_msg").slideUp(400);
    });

    $('#land_lease_contract_stamp').change(function (e) {
        if (e.target.value == 1) {
            $('#land_lease_stamp_attach_div').removeClass('hidden');
            // $('#land_lease_contract_stamp_attach').prop('required', true);
            $('#stamp_select_div').addClass('w-1/2').removeClass('w-full');
        } else {
            $('#land_lease_stamp_attach_div').addClass('hidden');
            // $('#land_lease_contract_stamp_attach').prop('required', false);
            $('#stamp_select_div').removeClass('w-1/2').addClass('w-full');
        }
    }).trigger('change');

    $('#land_lease_contract_register').change(function (e) {
        if (e.target.value == 1) {
            $('#land_lease_register_attach_div').removeClass('hidden');
            // $('#land_lease_contract_register_attach').prop('required', true);
            $('#register_select_div').addClass('w-1/2').removeClass('w-full');
        } else {
            $('#land_lease_register_attach_div').addClass('hidden');
            // $('#land_lease_contract_register_attach').prop('required', false);
            $('#register_select_div').removeClass('w-1/2').addClass('w-full');
        }
    }).trigger('change');

    // $('#businesszone_id').on('change', function(){
    //     if ($(this).val() == 74) {
    //         $('.other_bz_wrap').removeClass('hidden');
    //         $('.sec, .bz').removeClass('w-1/2');
    //         $('.sec, .bz').addClass('w-1/3');
    //         $('#other_bz').prop('required', true);
    //     } else {
    //         $('.other_bz_wrap').addClass('hidden');
    //         $('.sec, .bz').removeClass('w-1/3');
    //         $('.sec, .bz').addClass('w-1/2');
    //         $('#other_bz').prop('required', false);
    //         $('#other_bz').val('');
    //     }
    // });

    // $('#industrialZonId').on('change', function(){
    //     if($(this).val() == 74){
    //         $('.other_zone_wrap').removeClass('hidden');
    //         $('#other_zone').prop('required', true);
    //     } else {
    //         $('.other_zone_wrap').addClass('hidden');
    //         $('#other_zone').prop('required', false);
    //         $('#other_zone').val('');
    //     }
    // });
});
