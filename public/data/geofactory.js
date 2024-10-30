// Create the factoryjson object
function geoajax() {
    // Show the loader
    showLoader();

    $.ajax({
        url: '/map',
        type: 'GET',
        success: function (res) {
            // Process the data
            const features = res.map(function (profile) {
                // console.log('this is profile',profile.geolocation);
                var coordinates = profile.geolocation;
                var sectorName = profile.sector.name;
                var selectedSize;
                $('input[name="size"]').on('change', function() {
                    selectedSize = $('input[name="size"]:checked').val();
                }).trigger('change');
                var sectorIcon = L.icon({
                    iconSize: JSON.parse(selectedSize),
                    iconUrl: '/storage/' + profile.sector.icon,
                    iconAnchor: [25, 25],
                });
                var totalAmountUSD = 0;
                var totalAmountMMK = 0;
                profile.capitals.forEach(item => {
                    if (item.is_proposal == 1) {
                        totalAmountUSD += item.amount;
                        totalAmountMMK += item.amount_mmk;
                    }
                });
                return {
                    "type": "Feature",
                    "properties": {
                        "id": profile.id,
                        "company_name": profile.company_name ? profile.company_name : '' ,
                        "company_reg_no": profile.company_reg_no ? profile.company_reg_no : '' ,
                        'company_reg_date': profile.company_reg_date ? profile.company_reg_date : '' ,
                        'commercial_date': profile.commercial_date ? profile.commercial_date : '' ,
                        'permit_no': profile.permit_no ? profile.permit_no : '' ,
                        'permit_date': profile.permit_date ? profile.permit_date : '' ,
                        'permit_type': profile.permit_type ? profile.permit_type.name : '' ,
                        'formOfInvest': profile.form_of_invest_id ? profile.form_of_invest_id : '' ,
                        'form_of_invest': profile.form_of_invest ? profile.form_of_invest.name : '' ,
                        'investor_name': profile.investor_name ? profile.investor_name : '' ,
                        'contact_name' : profile.contact_person_name ? profile.contact_person_name : '' ,
                        'contact_email' : profile.contact_person_email ? profile.contact_person_email : '' ,
                        'contact_phone' : profile.contact_person_phone ? profile.contact_person_phone : '' ,
                        "businesstype": profile.type_of_business ? profile.type_of_business : '' ,
                        "sector": sectorName ? sectorName : '',
                        "icon": sectorIcon ? sectorIcon : '',
                        "icon_url": profile.sector ? profile.sector.icon : '' ,
                        'country': profile.country ? profile.country.name : '' ,
                        'region': profile.region ? profile.region.name : '' ,
                        'district': profile.districts ? profile.districts.name : '',
                        'township': profile.townships ? profile.townships.name : '',
                        "TS": profile.townships ? profile.townships.id : '',
                        "DT": profile.districts ? profile.districts.id : '',
                        "RG": profile.region_id ? profile.region_id : '' ,
                        "zone": profile.businesszone ? profile.businesszone.name : '',
                        'land_area': profile.land_area ? profile.land_area : '',
                        'land_plot_no': profile.land_plot_no ? profile.land_plot_no : '',
                        'land_measure_no': profile.land_measure_no ? profile.land_measure_no : '',
                        'street_no': profile.street_no ? profile.street_no : '',
                        'street_name': profile.street_name ? profile.street_name : '',
                        'land_type': profile.landtype ? profile.landtype.name : '',
                        "image": profile.cover ? '/storage/' + profile.cover : '',
                        "frontimage": profile.frontcover ? '/storage/' + profile.frontcover : '',
                        "insideimage": profile.insidecover ? '/storage/' + profile.insidecover : '',
                        "contribution_usd": totalAmountUSD,
                        "contribution_mmk": totalAmountMMK,
                        "terminate" : profile.terminate,
                    },
                    "geometry": {
                        "type": "Point",
                        "coordinates": coordinates
                    }
                };
            });
            const geojson =  {
                "type": "FeatureCollection",
                features
            }
            main(geojson);
            // console.log('this is the geojson data for companies',geojson)
        },
        complete: function() {
            // Hide the loader after the AJAX call is complete
            hideLoader();
        }
    });
}


