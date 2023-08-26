$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).on('click', '.pagination a', function (e)
{
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1]
    record(page)
});

function record(page)
{
    $.ajax({
        url: "/userdata?page=" + page,
        success: function (res)
        {
            $('.table-data').html(res);
        }
    })
}
//Search
$(document).on('click', '#userDataSearch', function (e)
{
    e.preventDefault();
    let data = $('#searchInput').val();
    $.ajax({
        method: 'GET',
        url: '/userdata_search',
        data: { 'item': data },
        success: function (res)
        {
            console.log(res);
            $('.table-data').html(res);
        }
    })
});

//success fail alerts
$('#userdata-close').click(function ()
{
    $('#userdata-msg').slideUp(400);
});

$('#userdatadel-close').click(function ()
{
    $('#userdatadel-msg').slideUp(400);
});

//confirmation modal
$(document).on('click', '#userdata-delete', function (e)
{
    e.preventDefault();
    var deleteId = $(this).attr("data-id");
    $('#deleteId').val(deleteId);
    $('#reject_modal').show();
});

$('#yes1_btn').click(function ()
{
    var deleteId = $('#deleteId').val();
    $('#userdata-deleteform' + deleteId).submit();
    $('#reject_modal').hide();
});

$('#no1_btn, #no1_icon').click(function ()
{
    $('#reject_modal').hide();
});

// report filter
$(document).on('click', '#allDataButton', function (e) {
    e.preventDefault();
    $.ajax({
        type: "GET",
        url: "/getAllData",
        success: function (response) {
            $(".report_table").html(response);
            $("#companyName").val('');
            $("#investmentForm").val('');
            $("#permitNo").val('');
            $("#permitType").val('');
            $("#businessType").val('');
            $("#permitDate").val('');
            $("#permitMonth").val('');
            $("#permitYear").val('');
            $("#districtId").val('');
            $("#townshipId").val('');
            $("#village").val('');
            $("#industrialZone").val('');
        }
    });
});

$(document).on('click', '#filterButton', function (e)
{
    e.preventDefault();
    let form = document.getElementById('report_form');
    let formData = new FormData(form);
    $.ajax({
        type: "POST",
        url: "/filterReport",
        data: formData,
        contentType: false,
        processData: false,
        success: function (response)
        {
            $(".report_table").html(response);
        }
    });
});

let months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

for (let i = 0; i < months.length; i++) {
    const month = months[i];
    let option = `<option value=${i + 1}>${month}</option>`;
    $("#permitMonth").append(option);
}

$("#regionId").on('change', function ()
{
    var regionId = $(this).val();
    if (regionId) {
        $.ajax({
            url: "/filterDistrictBusinessZone/" + regionId,
            type: "GET",
            success: function (data)
            {
                $('#districtId').empty();
                $('#districtId').append('<option value="">Select a District</option>');
                $('#industrialZonId').empty();
                $('#industrialZonId').append('<option value="">Select a Business Zone</option>');

                $.each(data.district, function (key, value)
                {
                    var option = `<option value="${value.id}">${value.name_mm}</option>`
                    $('#districtId').append(option);
                });
                $.each(data.businesszone, function (key, value)
                {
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

$("#districtId").on('change', function ()
{
    let districtId = $(this).val();
    if (districtId) {
        $.ajax({
            url: "/filterTownship/" + districtId,
            type: "GET",
            success: function (data)
            {
                console.log(data);
                $('#townshipId').empty();
                $('#townshipId').append('<option value="">Select a Township</option>');
                $.each(data, function (key, value)
                {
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

$(document).on('click', '.pagination a', function(e) {
    e.preventDefault();
    let paginationPage = $(this).attr('href').split('page=')[1];

    $.ajax({
        type: "GET",
        url: "/reportPagination?page=" + paginationPage,
        success: function (response) {
            console.log(response);
            $(".report_table").html(response);
        }
    });
});



