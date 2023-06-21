$(document).ready(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click','.investorprofile_paginate a', function(e){
        e.preventDefault();
        let pg = $(this).attr('href').split('page=')[1]
        record1(pg)
    });
    function record1(pg){
        $.ajax({
            url: "/investorprofile-paginate?page=" + pg,
            success:function(result){
                $('.investorprofile-data1').html(result);
            }
        })
    }

    //Search
    $(document).on('click','#investorprofileSearch', function(e){
        e.preventDefault();
        let data = $('#investorprofileSearchInput').val();
        $.ajax({
            method: 'GET',
            url: '/investorprofile_search',
            data: {'item': data},
            success:function(res){
                $('.investorprofile-data1').html(res);
            }
        })
    });
    //director
    $(document).on('click','.admindirector_pagination a', function(e){
        e.preventDefault();
        let directorpage = $(this).attr('href').split('page=')[1]
        director_record(directorpage)
    });

    function director_record(directorpage){
        var profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        $.ajax({
            url: "/admindirector-paginate?page=" + directorpage + "&id=" + profile_info.id,
            success:function(res){
                $('.admindirector_table_data').html(res);
            }
        });
    }
    $(document).on('click', '#admindirectorSearch', function(e){
        e.preventDefault();
        let profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        let profile_id = profile_info.id;
        let data = $('#admindirectorInput').val();
        $.ajax({
            method: 'GET',
            url: '/admindir_search',
            data: {'item': data, 'id':profile_id},
            success:function(res){
                $('.admindirector_table_data').html(res);
            }
        })
    });
    //shareholder
    $(document).on('click','.adminshareholder_pagination a', function(e){
        e.preventDefault();
        let shareholderpage = $(this).attr('href').split('page=')[1]
        shareholder_record(shareholderpage)
    });

    function shareholder_record(shareholderpage){
        var profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        $.ajax({
            url: "/adminshareholder-paginate?page=" + shareholderpage + "&id=" + profile_info.id,
            success:function(res){
                $('.adminshareholder_table_data').html(res);
            }
        })
    }

    $(document).on('click', '#adminshareholderSearch', function(e){
        e.preventDefault();
        let profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        let profile_id = profile_info.id;
        let data = $('#adminshareholderInput').val();
        $.ajax({
            method: 'GET',
            url: '/adminshare_search',
            data: {'item': data, 'id':profile_id},
            success:function(res){
                $('.adminshareholder_table_data').html(res);
            }
        })
    });
})
