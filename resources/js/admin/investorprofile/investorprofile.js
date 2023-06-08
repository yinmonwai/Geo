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
        let input, filter, table, tr, i;
        input = document.getElementById("investorprofileSearchInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("investorprofile_table1");
        tr = table.getElementsByTagName("tr");
        for (i = 1; i < tr.length; i++) {
            let td1 = tr[i].getElementsByTagName("td")[0];
            let td2 = tr[i].getElementsByTagName("td")[1];
            let td3 = tr[i].getElementsByTagName("td")[2];
            let td4 = tr[i].getElementsByTagName("td")[3];
            let td5 = tr[i].getElementsByTagName("td")[4];

            if (td1) {
                let txtValue2 = td2.textContent || td2.innerText;
                let txtValue3 = td3.textContent || td3.innerText;
                let txtValue4 = td4.textContent || td4.innerText;
                let txtValue5 = td5.textContent || td5.innerText;
                if (txtValue2.toUpperCase().indexOf(filter) > -1 ||
                    txtValue3.toUpperCase().indexOf(filter) > -1 ||
                    txtValue4.toUpperCase().indexOf(filter) > -1 ||
                    txtValue5.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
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
        let input, filter, table, tr, i;
        input = document.getElementById("admindirectorInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("admindirector_table");
        tr = table.getElementsByTagName("tr");
        for (i = 1; i < tr.length; i++) {
            let td1 = tr[i].getElementsByTagName("td")[0];
            let td2 = tr[i].getElementsByTagName("td")[1];
            let td3 = tr[i].getElementsByTagName("td")[2];
            let td4 = tr[i].getElementsByTagName("td")[3];
            let td5 = tr[i].getElementsByTagName("td")[4];
            let td6 = tr[i].getElementsByTagName("td")[5];
            let td7 = tr[i].getElementsByTagName("td")[6];
            if (td1) {
                let txtValue1 = td1.textContent || td1.innerText;
                let txtValue2 = td2.textContent || td2.innerText;
                let txtValue3 = td3.textContent || td3.innerText;
                let txtValue4 = td4.textContent || td4.innerText;
                let txtValue5 = td5.textContent || td5.innerText;
                let txtValue6 = td6.textContent || td6.innerText;
                let txtValue7 = td7.textContent || td7.innerText;
                if (txtValue1.toUpperCase().indexOf(filter) > -1 || txtValue2.toUpperCase().indexOf(filter) > -1 || txtValue3.toUpperCase().indexOf(filter) > -1 || txtValue4.toUpperCase().indexOf(filter) > -1 || txtValue5.toUpperCase().indexOf(filter) > -1 || txtValue6.toUpperCase().indexOf(filter) > -1 || txtValue7.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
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
        let input, filter, table, tr, i;
        input = document.getElementById("adminshareholderInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("adminshareholder_table");
        tr = table.getElementsByTagName("tr");
        for (i = 1; i < tr.length; i++) {
            let td1 = tr[i].getElementsByTagName("td")[0];
            let td2 = tr[i].getElementsByTagName("td")[1];
            let td3 = tr[i].getElementsByTagName("td")[2];
            let td4 = tr[i].getElementsByTagName("td")[3];
            let td5 = tr[i].getElementsByTagName("td")[4];
            let td6 = tr[i].getElementsByTagName("td")[5];
            let td7 = tr[i].getElementsByTagName("td")[6];
            let td8 = tr[i].getElementsByTagName("td")[7];

            if (td1) {
                let txtValue1 = td1.textContent || td1.innerText;
                let txtValue2 = td2.textContent || td2.innerText;
                let txtValue3 = td3.textContent || td3.innerText;
                let txtValue4 = td4.textContent || td4.innerText;
                let txtValue5 = td5.textContent || td5.innerText;
                let txtValue6 = td6.textContent || td6.innerText;
                let txtValue7 = td7.textContent || td7.innerText;
                let txtValue8 = td8.textContent || td8.innerText;
                if (txtValue1.toUpperCase().indexOf(filter) > -1 || txtValue2.toUpperCase().indexOf(filter) > -1 || txtValue3.toUpperCase().indexOf(filter) > -1 || txtValue4.toUpperCase().indexOf(filter) > -1 || txtValue5.toUpperCase().indexOf(filter) > -1 || txtValue6.toUpperCase().indexOf(filter) > -1 || txtValue7.toUpperCase().indexOf(filter) > -1 || txtValue8.toUpperCase().indexOf(filter) > -1 ) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    });
})
