//image preview
$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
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
        console.log(profiles.district_id);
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
                        var option = `<option value="${value.id}" ${profiles.district_id == value.id ? 'selected ' : ''}>${value.name}</option>`
                        $('#district_id').append(option);
                        // console.log(option);
                    });
                    $.each(data.businesszone, function (key, value) {
                        var businesszones = `<option value="${value.id}" ${profiles.businesszone_id == value.id ? 'selected ' : ''}>${value.name}</option>`;
                        $('#businesszone_id').append(businesszones);
                        // console.log(businesszones);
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
                        var option = `<option value="${value.id}" ${profiles.township_id == value.id ? 'selected' : ''}>${value.name}</option>`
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
        $('#landArea-modal').hide();
        $('.landArea_form')[0].reset();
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
});
