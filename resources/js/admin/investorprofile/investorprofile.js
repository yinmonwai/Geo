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
    $("#popoverMenu").hide();

    $(".menuBtn").on('click', function (e) {
        e.preventDefault();
        $("#popoverMenu").show();
        $("#popoverMenu").removeClass('remove-pop-menu-animation').addClass('pop-menu-animation')
    });

    $("#closepopovermenu").on('click', function () {
        $("#popoverMenu").hide();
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

    // investment form search
    $("#adminInvestmentSearch").on('click', function (e) {
        e.preventDefault();
        let profileId = $("#profileId").val();
        let search = $("#adminInvestmentFormInput").val();

        $.ajax({
            type: "GET",
            url: "/admin/InvestmentForm/search/" + profileId,
            data: {item : search},
            success: function (response) {
                $(".admin_investform_table").html(response);
            }
        });
    });

    // investment form pagination
    $(document).on('click', '.investment_form_pagination a', function (e) {
        e.preventDefault();
        let paginationPageNumber = $(this).attr('href').split('page=')[1];
        let profileId = $("#profileId").val();

        $.ajax({
            type: "GET",
            url: "/investmentForm/pagination?page="+paginationPageNumber,
            data: {profileId : profileId},
            success: function (response) {
                $(".admin_investform_table").html(response);
            }
        });
    });

    // investment place search
    $(document).on('click', '#adminInvestmentPlaceSearch', function (e) {
        e.preventDefault();
        let profileId = $("#profileId").val();
        let investmentplaceInput = $("#adminInvestmentPlaceInput").val();

        $.ajax({
            type: "GET",
            url: "/admin/investmentplace/search/" + profileId,
            data: {item : investmentplaceInput},
            success: function (response) {
                $(".investment_place_table").html(response);
            }
        });
    });

    // investment place pagination
    $(document).on('click', '.investment_place_pagination a', function (e) {
        e.preventDefault();
        let paginationPageNumber = $(this).attr('href').split('page=')[1];
        let profileId = $("#profileId").val();

        $.ajax({
            type: "GET",
            url: "/admin/investmentPlace/pagination?page=" + paginationPageNumber,
            data: {profileId : profileId},
            success: function (response) {
                $(".investment_place_table").html(response);
            }
        });
    });

    // general amend search
    $(document).on('click', '#adminGeneralAmendSearch', function (e) {
        e.preventDefault();
        let generalAmendInput = $("#adminGeneralAmendInput").val();
        let profileId = $("#profileId").val();

        $.ajax({
            type: "GET",
            url: "/admin/generalAmend/search/" + profileId,
            data: {item : generalAmendInput},
            success: function (response) {
                $(".general_amend_table").html(response);
            }
        });
    });

    // general amend pagination
    $(document).on('click', '.general_amend_pagination a', function (e) {
        e.preventDefault();
        let paginationPageNumber = $(this).attr('href').split('page=')[1];
        let profileId = $("#profileId").val();

        $.ajax({
            type: "GET",
            url: "/generalAmend/pagination?page=" + paginationPageNumber,
            data: {profileId : profileId},
            success: function (response) {
                $(".general_amend_table").html(response);
            }
        });
    });

    // landarea search
    $(document).on('click', '#adminLandAreaSearch', function (e) {
        e.preventDefault();
        let landAreaInput = $("#adminLandAreaInput").val();
        let profileId = $("#profileId").val();

        $.ajax({
            type: "GET",
            url: "/admin/landarea/search/" + profileId,
            data: {item : landAreaInput},
            success: function (response) {
                $('.land_area_table').html(response);
            }
        });
    });

    // land area pagination
    $(document).on('click', '.land_area_pagination a', function (e) {
        e.preventDefault();
        let paginationPageNumber = $(this).attr('href').split('page=')[1];
        let profileId = $("#profileId").val();

        $.ajax({
            type: "GET",
            url: "/landArea/pagination?page=" + paginationPageNumber,
            data: {profileId : profileId},
            success: function (response) {
                $(".land_area_table").html(response);
            }
        });
    });

    // appointed labour search
    $(document).on('click', '#adminAppointedLabourSearch', function (e) {
        e.preventDefault();
        let profileId = $("#profileId").val();
        let labourInput = $("#adminAppointedLabourInput").val();

        $.ajax({
            type: "GET",
            url: "/appointedLabour/search/" + profileId,
            data: {item:labourInput},
            success: function (response) {
                $(".appointed_labour_table").html(response);
            }
        });
    });

    $(document).on('click', '.appointed_labour_pagination a', function (e) {
        e.preventDefault();
        let profileId = $("#profileId").val();
        let paginationPageNumber = $(this).attr('href').split('page=')[1];

        $.ajax({
            type: "GET",
            url: "/appointedLabour/pagination?page=" + paginationPageNumber,
            data: {profileId : profileId},
            success: function (response) {
                $(".appointed_labour_table").html(response);
            }
        });
    });

    // shareholder view
    $(document).on('click', '#shareholder_detail_btn', function () {
        $("#admin_share_holder_modal").show();
        let shareholderId = $(this).val();

        $.ajax({
            type: "GET",
            url: "/admin/shareholder/modal/" + shareholderId,
            success: function (response) {
                $("#shareholder_name").val(response.name);
                $("#shareholder_designation").val(response.designation)
                $("#shareholder_passport_nrc").val(response.passport_nrc);
                $("#shareholder_address").val(response.address);
                $("#shareholder_phone").val(response.phone);
                $("#shareholder_email").val(response.email);
                $("#shareholder_meeting_no").val(response.meeting_number);
                $("#shareholder_meeting_date").val(response.meeting_date);
                $("#shareholder_nationality_id").val(response.nationality.name);
            }
        });
    });


    $("#admin_shareholder_close, #admin_shareholder_close_btn").on('click', function (e) {
        e.preventDefault();
        $("#admin_share_holder_modal").hide();
    });

    // investment place view
    $(document).on('click', '#investment_place_detail_btn', function (e) {
        e.preventDefault();
        let investmentPlaceId = $(this).val();
        $("#admin_investment_place_modal").show();

        $.ajax({
            type: "GET",
            url: "/admin/investmentPlace/modal/" + investmentPlaceId,
            success: function (response) {
                $("#status_id").val(response.status.name);
                $("#investment_street_no").val(response.investment_street_no);
                $("#investment_street_name").val(response.investment_street_name);
                $("#investment_plot_number").val(response.investment_plot_number);
                $("#myay_tai_number").val(response.myay_tai_number);
                $("#regionId").val(response.region.name_mm);
                $("#districtId").val(response.district.name_mm);
                $("#townshipId").val(response.township.name_mm);
                $("#village").val(response.village);
                $("#industrialZonId").val(response.industrial_zone.name_mm);
                $("#meeting_number").val(response.meeting_number);
                $("#meeting_date").val(response.meeting_date);
            }
        });
    });

    $("#admin_investment_place_close_btn, #investment_location_close").on('click', function (e) {
        e.preventDefault();
        $("#admin_investment_place_modal").hide();
    });

    // appointed labour modal
    $(".foreign_skill_labour").hide();
    $(".director_only").hide();
    $(".dependent_only").hide();
    $(document).on('click', '#appointed_labour_btn', function (e) {
        e.preventDefault();
        $("#admin_appointed_labour_modal").show();
        let appointeLabourId = $(this).val();

        $.ajax({
            type: "GET",
            url: "/admin/appointedLabour/modal/" + appointeLabourId,
            success: function (response) {
                let imageName = `http://127.0.0.1:8000/storage/${response.image}`;
                let formCAttachment = `http://127.0.0.1:8000/storage/${response.formc}`;
                let labourCard = `http://127.0.0.1:8000/storage/${response.labour_card}`;
                let micAttachment = `http://127.0.0.1:8000/storage/${response.mic_approve_letter}`;
                let extractAttachment = `http://127.0.0.1:8000/storage/${response.extract_form}`;

                $("#labour_image").attr('src', imageName);
                $("#form_c_attachment_view").attr('href', formCAttachment);
                $("#appointedlabour_labourtype_id").val(response.labour_type.name);
                $("#appointedlabour_honorific_id").val(response.honorific.name);
                $("#appointedlabour_name").val(response.name);
                $("#appointedlabour_rank").val(response.rank);
                $("#appointedlabour_qualification").val(response.qualification);
                $("#appointedlabour_passport").val(response.passport);
                $("#appointedlabour_phone").val(response.phone);
                $("#appointedlabour_dateofbirth").val(response.dateofbirth);
                $("#appointedlabour_formcaddress").val(response.formcaddress);
                $("#appointedlabour_permanent_address").val(response.permanent_address);

                if (response.gender == 0) {
                    $("#appointedlabour_gender").val('Male');
                } else {
                    $("#appointedlabour_gender").val('Female');
                }

                if (response.labourtype_id == 1) {
                    $(".foreign_skill_labour").show();
                    $(".director").hide();
                    $(".dependent_only").hide();
                    $("#labour_card_attachment_view").attr('href', labourCard);
                    $("#mic_attachment_view").attr('href', micAttachment);

                }

                if (response.labourtype_id == 2) {
                    $(".director_only").show();
                    $(".foreign_skill_labour").hide();
                    $(".dependent_only").hide();
                    $("#extract_attachment_view").attr('href', extractAttachment);
                    $("#appointedlabour_meeting_number").val(response.meeting_number);
                    $("#appointedlabour_meeting_date").val(response.meeting_date);
                }

                if (response.labourtype_id == 3) {
                    $(".dependent_only").show();
                    $(".director_only").hide();
                    $(".foreign_skill_labour").hide();
                    $("#appointedlabour_relation").val(response.relation);
                }
            }
        });
    });

    $("#admin_appointed_labour_close, #appointed_labour_close_btn").on('click', function (e) {
        e.preventDefault();
        $("#admin_appointed_labour_modal").hide();
    })
})
