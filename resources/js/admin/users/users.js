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
    $(document).on('click', '.company_approve', function(e){
        e.preventDefault()
        var userID = $(this).val();
        $('#users_confirm_modal').show();
        $('#admin_remark_textarea').val('');
        $('#users_yes_btn').val(userID);
    });

    $('#users_yes_btn').click(function(){
        var userId = $(this).val();
        var formId = '#approve_mail_' + userId;
        var remark = $('#admin_remark_textarea').val();
        $(formId).find('input[name="admin_remark"]').val(remark);
        $(formId).submit();
        $('#admin_remark_textarea').val('');
        $('#users_confirm_modal').hide();
    });

    $('#users_no_btn, #users_no_icon').click(function(){
        $('#admin_remark_textarea').val('');
        $('#users_confirm_modal').hide();
    });

    //reject modal
    $(document).on('click', '.company_reject', function(e){
        e.preventDefault()
        var user_id = $(this).val();
        $('#users_reject_modal').show();
        $('#users_yes').val(user_id);
    });

    $('#users_yes').click(function(){
        var userId = $(this).val();
        var formId = '#reject_mail_' + userId;
        let rejectMsg = $('#user_reject_msg').val();
        $(formId).append('<input type="hidden" name="reject_msg" />');
        $(formId).find('input[name="reject_msg"]').val(rejectMsg);
        $(formId).submit();
        $('#users_reject_modal').hide();
    });

    $('#users_no, #users_noIcon').click(function(){
        $('#users_reject_modal').hide();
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

    // history Search
     $(document).on('click', '#history_search', function (e) {
        e.preventDefault();
        let searchInput = $("#history_search_input").val();

        $.ajax({
            type: "GET",
            url: "/history/search",
            data: {item: searchInput},
            success: function (response) {
                $(".history-table-data").html(response);
            }
        });
    });

    // history pagination
    $(document).on('click', '.history_paginate a', function (e) {
        e.preventDefault();
        let paginationPageNumber = $(this).attr('href').split('page=')[1];

        $.ajax({
            type: "GET",
            url: "/history/pagination?page=" + paginationPageNumber,
            success: function (response) {
                $(".history-table-data").html(response);
            }
        });
    });
})
