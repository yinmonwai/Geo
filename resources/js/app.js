import "./bootstrap";

import $ from 'jquery';
import _ from "lodash";
import L from 'leaflet';  // Import Leaflet
import 'leaflet/dist/leaflet.css';  // Import Leaflet CSS
import { LocateControl } from "leaflet.locatecontrol";
import "leaflet.locatecontrol/dist/L.Control.Locate.min.css";
import geojsonvt from 'geojson-vt';
import RBush from 'rbush';
import * as turf from '@turf/turf';
import * as echarts from 'echarts';
// import 'leaflet.vectorgrid/dist/leaflet.vectorgrid.js';

//import L from leaflet
window.geojsonvt = geojsonvt;
window.L = L;
window.LocateControl = LocateControl;
window.RBush = RBush;
window.turf = turf;
window.echarts = echarts;

// import jQuery from 'jquery';
window.$ = $;
window.jQuery = $;
//for app.blade.php and guest.blade.php
$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    //navigation remark
    $(document).on('click', '#remark_btn', () => {
        $('#remarkinfo_modal').show();
    });

    $('#remarkinfo_no_btn, #remarkinfo_no_icon').on('click', () => {
        $('#remarkinfo_modal').hide();
    });

    $('#remarkinfo_submit_btn').on('click', () => {
        var select = $('#remark_status').val();
        $.ajax({
            method : 'POST',
            url : '/remarkStatus',
            data : {'select': select},
            success : function(res){
                $('#remark_message').html(`
                <div class="flex p-4 rounded-lg bg-green-50 text-green-800" role="alert">
                    <svg aria-hidden="true" class="flex-shrink-0 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    <span class="sr-only">Info</span>
                    <div class="ml-3 text-sm font-arial">
                        ${res.message}
                    </div>
                </div>
                `);
                $('#remark_error').html('');
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status == 422) {
                    var errorResponse = JSON.parse(jqXHR.responseText);
                    console.log(errorResponse.message);
                    $('#remark_message').html('');
                    $('#remark_error').html(`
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

    //scroll button
    $(window).scroll(function() {
        if ($(this).scrollTop() > 200) {
           $('#scrollToTopButton').fadeIn();
        } else {
            $('#scrollToTopButton').fadeOut();
        }
    });

    $('#scrollToTopButton').click(function() {
        $('html, body').animate({ scrollTop: 0 }, 'slow');
    });

    //guest.blade.php
    const placeholder = 'ဥပမာ - ၀၀၀၁';
    const permit_year_placeholder = 'ဥပမာ - ၂၀၁၇';
    // const placeholder = 'ဥပမာ - ရကတ - ၀၀၀၁/၂၀၁၇';
    const inputElement = $("#permit_no");
    const permitYearElement = $('#permit_year');
    const marqueePlaceholder = $(".marquee-placeholder");
    const marquee_permit_year = $('.marquee_permit_year');
    marqueePlaceholder.attr("data-placeholder", placeholder);
    marquee_permit_year.attr('data-placeholder', permit_year_placeholder);

    inputElement.on("input", function() {
        inputElement.val() ? marqueePlaceholder.removeAttr("data-placeholder") : marqueePlaceholder.attr("data-placeholder", placeholder);
    }).trigger('input');

    permitYearElement.on("input", function() {
        permitYearElement.val() ? marquee_permit_year.removeAttr("data-placeholder") : marquee_permit_year.attr("data-placeholder", permit_year_placeholder);
    }).trigger('input');

    $('#reload').click(function () {
        $.ajax({
            type: 'GET',
            url: 'reload-captcha',
            success: function (data) {
                $(".captcha span").html(data.captcha);
            }
        });
    });

    const latitude_placeholder = 'Example Format - 16.806082002226475';
    const latitudeInput = $('#latitude');
    const latitudeMarqueePlaceholder = $('.marquee-placeholder-latitude');
    latitudeMarqueePlaceholder.attr("data-placeholder", latitude_placeholder);
    latitudeInput.on('input', function() {
        latitudeInput.val() ? latitudeMarqueePlaceholder.removeAttr("data-placeholder") : latitudeMarqueePlaceholder.attr('data-placeholder', latitude_placeholder);
    }).trigger('input');

    const longitude_placeholder = 'Example Format - 96.15280422424587';
    const longitudeInput = $('#longitude');
    const longitudeMarqueePlaceholder = $('.marquee-placeholder-longitude');
    longitudeMarqueePlaceholder.attr("data-placeholder", longitude_placeholder);
    longitudeInput.on('input', function() {
        longitudeInput.val() ? longitudeMarqueePlaceholder.removeAttr("data-placeholder") : longitudeMarqueePlaceholder.attr('data-placeholder', longitude_placeholder);
    }).trigger('input');

    $('#permit_type_id').on('change', function(){
        const permit_type_id = $(this).val();

        $.ajax({
            type: "GET",
            url: `permit_short_type/${permit_type_id}`,
            success: function (res)
            {
                $('#permit_short_type').val(res.permitType.short_type)
            }
        });
    })
    //admin.blade.php
    $(window).scroll(function() {
        if ($(this).scrollTop() > 200) {
           $('#scrollToTopButton').fadeIn();
        } else {
            $('#scrollToTopButton').fadeOut();
        }
    });

    $('#scrollToTopButton').click(function() {
       $('html, body').animate({ scrollTop: 0 }, 'slow');
    });
    //user_remark_show
    $('#alert_btn').on('click', function(){
        $('#user_remarkinfo_modal').show();
        $('#user_remark_search_input').val('');
    });

    $('#user_remarkinfo_no_icon, #user_remarkinfo_no_btn').on('click', function(){
        $('#user_remarkinfo_modal').hide();
    });

    $(document).on('click', '.submitted_remarks_pagination a', function (e) {
        e.preventDefault();
        let paginationPageNumber = $(this).attr('href').split('page=')[1];

        $.ajax({
            type: "GET",
            url: "/user_remark_show/pagination?page=" + paginationPageNumber,
            success: function (response) {
                $(".user_remarkinfo_table_data").html(response);
            }
        });
    });

    $(document).on('click', '#user_remark_search', function (e){
        e.preventDefault();
        let searchItem = $('#user_remark_search_input').val();
        $.ajax({
            method: 'GET',
            url: "/user_remark/search",
            data: {item: searchItem},
            success: function (response) {
                $(".user_remarkinfo_table_data").html(response);
            }
        });
    })
});

window._ = _;

import Alpine from "alpinejs";
import collapse from "@alpinejs/collapse";
import focus from "@alpinejs/focus";
import intersect from "@alpinejs/intersect";
import mask from "@alpinejs/mask";
import morph from "@alpinejs/morph";
import persist from "@alpinejs/persist";

import flatpickr from "flatpickr";
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect";
import "flatpickr/dist/flatpickr.min.css";
import "flatpickr/dist/plugins/monthSelect/style.css";

Alpine.plugin(collapse);
Alpine.plugin(focus);
Alpine.plugin(intersect);
Alpine.plugin(mask);
Alpine.plugin(morph);
Alpine.plugin(persist);

window.Alpine = Alpine;

addEventListener("alpine:init", () => {
    Alpine.directive("flatpickr-month", (el, directive, { Alpine }) => {
        const instance = flatpickr(el, {
            plugins: [new monthSelectPlugin()],
        });
        el.readOnly = false;
        Alpine.effect(() => {
            Alpine.evaluate(el, el.getAttribute("x-model"));
            instance.updateValue();
        });
    });
});

Alpine.start();
