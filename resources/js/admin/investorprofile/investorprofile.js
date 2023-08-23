$(document).ready(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    //terminate
    $(document).on('click', '#terminate_trigger', function(){
        let profile_id = $(this).val();
        $('#investorprofile_reject_modal').show();
        $('#investorprofile_yes').val(profile_id);
    });

    $('#investorprofile_noIcon, #investorprofile_no').click(function(){
        $('#investorprofile_reject_modal').hide();
        $('#investorprofile_yes').val('');
    });

    $('#investorprofile_yes').click(function(e){
        e.preventDefault();
        let profile_id = $(this).val();
        $.ajax({
            method: 'POST',
            url: '/terminate/' + profile_id,
            success: function(res){
                $('#investorprofile_reject_modal').hide();
                $('#terminate-msg').show();
                $('#terminate_wrapper').removeClass('hidden');
                $('#terminate_success_alert').html(res.message);
            },
            error: function(jqXHR, textStatus, errorThrown){
                console.log(textStatus ,errorThrown);
            }
        })
    });

    $('#terminate-close').click(function(){
        $('#terminate-msg').slideUp(400);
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
    // investor
    $(document).on('click','.admininvestor_pagination a', function(e){
        e.preventDefault();
        let investorpage = $(this).attr('href').split('page=')[1]
        investor_record(investorpage)
    });
    function investor_record(investorpage){
        var profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        $.ajax({
            url: "/admininvestor-paginate?page=" + investorpage + "&id=" + profile_info.id,
            success:function(res){
                $('.admininvestor_table_data').html(res);
            }
        });
    }

    $(document).on('click', '#admininvestorSearch', function(e){
        e.preventDefault();
        let profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        let profile_id = profile_info.id;
        let data = $('#admininvestorInput').val();
        $.ajax({
            method: 'GET',
            url: '/admininvestor_search',
            data: {'item': data, 'id':profile_id},
            success:function(res){
                $('.admininvestor_table_data').html(res);
            }
        });
    });

    //business type
    $(document).on('click','.adminbusiness_pagination a', function(e){
        e.preventDefault();
        let businesspage = $(this).attr('href').split('page=')[1]
        business_record(businesspage)
    });
    function business_record(businesspage){
        var profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        $.ajax({
            url: "/adminbusiness-paginate?page=" + businesspage + "&id=" + profile_info.id,
            success:function(res){
                $('.adminbusiness_table_data').html(res);
            }
        });
    }

    $(document).on('click', '#adminbusinessSearch', function(e){
        e.preventDefault();
        let profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        let profile_id = profile_info.id;
        let data = $('#adminbusinessInput').val();
        $.ajax({
            method: 'GET',
            url: '/adminbusiness_search',
            data: {'item': data, 'id':profile_id},
            success:function(res){
                $('.adminbusiness_table_data').html(res);
            }
        });
    });

    //company name
    $(document).on('click','.admincompanyName_pagination a', function(e){
        e.preventDefault();
        let companyNamepage = $(this).attr('href').split('page=')[1]
        companyName_record(companyNamepage)
    });
    function companyName_record(companyNamepage){
        var profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        $.ajax({
            url: "/admincompanyName-paginate?page=" + companyNamepage + "&id=" + profile_info.id,
            success:function(res){
                $('.admincompanyName_table_data').html(res);
            }
        });
    }

    $(document).on('click', '#admincompanyNameSearch', function(e){
        e.preventDefault();
        let profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        let profile_id = profile_info.id;
        let data = $('#admincompanyNameInput').val();
        $.ajax({
            method: 'GET',
            url: '/admincompanyName_search',
            data: {'item': data, 'id':profile_id},
            success:function(res){
                $('.admincompanyName_table_data').html(res);
            }
        });
    });

    // HR Manager
    $(document).on('click','.adminhrmanager_pagination a', function(e){
        e.preventDefault();
        let hrmanagerpage = $(this).attr('href').split('page=')[1]
        hrmanager_record(hrmanagerpage)
    });
    function hrmanager_record(hrmanagerpage){
        var profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        $.ajax({
            url: "/adminhrmanager-paginate?page=" + hrmanagerpage + "&id=" + profile_info.id,
            success:function(res){
                $('.adminhrmanager_table_data').html(res);
            }
        });
    }

    $(document).on('click', '#adminhrmanagerSearch', function(e){
        e.preventDefault();
        let profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        let profile_id = profile_info.id;
        let data = $('#adminhrmanagerInput').val();
        $.ajax({
            method: 'GET',
            url: '/adminhrmanager_search',
            data: {'item': data, 'id':profile_id},
            success:function(res){
                $('.adminhrmanager_table_data').html(res);
            }
        });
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
    // Construction Period
    $(document).on('click','.adminconstruction_pagination a', function(e){
        e.preventDefault();
        let constructionpage = $(this).attr('href').split('page=')[1]
        construction_record(constructionpage)
    });
    function construction_record(constructionpage){
        var profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        $.ajax({
            url: "/adminconstruction-paginate?page=" + constructionpage + "&id=" + profile_info.id,
            success:function(res){
                $('.adminconstruction_table_data').html(res);
            }
        });
    }

    $(document).on('click', '#adminconstructionSearch', function(e){
        e.preventDefault();
        let profile_info = JSON.parse(document.getElementById('profile_info').textContent);
        let profile_id = profile_info.id;
        let data = $('#adminconstructionInput').val();
        $.ajax({
            method: 'GET',
            url: '/adminconstruction_search',
            data: {'item': data, 'id':profile_id},
            success:function(res){
                $('.adminconstruction_table_data').html(res);
            }
        });
    });

    // floating action menu button
    const popoverButton = document.getElementById('popoverButton');
    const popoverMenu = document.getElementById('popoverMenu');

    popoverButton.addEventListener('click', () => {
        popoverMenu.style.display = 'block';
        const buttonRect = popoverButton.getBoundingClientRect();
        popoverMenu.style.top = `${buttonRect.top + buttonRect.height -40}px`;
        popoverMenu.style.left = `${buttonRect.right}px`;
    });

    // Close the popover menu when clicking outside
    document.addEventListener('click', (event) => {
        if (!popoverMenu.contains(event.target) && event.target !== popoverButton) {
            popoverMenu.style.display = 'none';
        }
    });

    // Smooth scroll function
    function smoothScroll(target) {
        const targetElement = $(target);
        if (targetElement.length) {
            $('html, body').animate({
                scrollTop: targetElement.offset().top
            }, 1,function(){
                $('#popoverMenu').css('display', 'none');
            });
        }
    }
    // Add click event listeners to menu items
    $('#popoverMenu a').on('click', function(event) {
        event.preventDefault();
        const target = $(this).attr('href');
        smoothScroll(target);
    });

    // end floating action menu button
})
