$(document).ready(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click','.paginate1 a', function(e){
        e.preventDefault();
        let pg = $(this).attr('href').split('page=')[1]
        record1(pg)
    });

    function record1(pg){
        $.ajax({
            url: "/users-paginate?page=" + pg,
            success:function(result){
                $('.table-data1').html(result);
            }
        })
    }

    $('#usersaccept-close').click(function(){
        $('#usersaccept-msg').slideUp(400);
    });

    $('#usersreject-close').click(function(){
        $('#usersreject-msg').slideUp(400);
    });
    //Search
    $(document).on('click','#usersSearch', function(e){
        e.preventDefault();
        let data = $('#searchInput1').val();
        $.ajax({
            method: 'GET',
            url: '/users_search',
            data: {'item':data},
            success:function(res){
                $('.table-data1').html(res);
            }
        })
    });
    //approve modal
    $(document).on('click', '#company_approve', function(e){
        e.preventDefault()
        $('#confirm_modal').show();
    });

    $('#yes_btn').click(function(){
        $('#approve_mail').submit();
        $('#confirm_modal').hide();
    });

    $('#no_btn, #no_icon').click(function(){
        $('#confirm_modal').hide();
    });

    //reject modal
    $(document).on('click', '#company_reject', function(e){
        e.preventDefault()
        $('#reject_modal').show();
    });

    $('#yes1_btn').click(function(){
        $('#reject_mail').submit();
        $('#reject_modal').hide();
    });

    $('#no1_btn, #no1_icon').click(function(){
        $('#reject_modal').hide();
    });

    // terminate Search
    $(document).on('click', '#terminateSearch', function (e) {
        e.preventDefault();
        let searchInput = $("#termnateSearchInput").val();
        
        $.ajax({
            type: "GET",
            url: "/terminateCompany/search",
            data: {item: searchInput},
            success: function (response) {
                $(".terminate_list_table").html(response);
            }
        });
    });

    // terminate pagination
    $(document).on('click', '.terminate_list_pagination a', function (e) {
        e.preventDefault();
        let paginationPageNumber = $(this).attr('href').split('page=')[1];
        
        $.ajax({
            type: "GET",
            url: "/terminateCompany/pagination?page=" + paginationPageNumber,
            success: function (response) {
                $(".terminate_list_table").html(response);
            }
        });
    });
})
