// Default map include
var map = L.map('map', {
    preferCanvas: true,
    selectArea: true
}).setView([16.8409, 96.1735], 11);

// Tile Layers
var googleStreets = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
});
var googleHybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
}).addTo(map);

var googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
});

var googleTerrain = L.tileLayer('http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
});
var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
});

// var offline = L.vectorGrid.protobuf('http://localhost:8080/api/tiles/maptiler-osm/{z}/{x}/{y}', {
//     rendererFactory: L.canvas.tile,
//     crossOrigin: true,
//     vectorTileLayerStyles: {
//         water: {
//             color: "#a2d5f2",
//             weight: 1,
//             opacity: 0.8,
//         },
//         waterway: {
//             color: "#89bde6",
//             weight: 1,
//             dashArray: "4 2",
//             opacity: 0.7,
//         },
//         water_name: {
//             color: "#467ebc",
//             fontSize: 12,
//             fontWeight: "bold",
//             opacity: 0.9,
//         },
//         boundary: {
//             color: "#d987d7",
//             weight: 2,
//             dashArray: "6 3",
//             opacity: 0.8,
//         },
//         transportation: {
//             color: "#f3c678",
//             weight: 1.5,
//             opacity: 0.9,
//         },
//         transportation_name: {
//             color: "#8fbc8b",
//             fontSize: 10,
//             fontWeight: "bold",
//             opacity: 0.8,
//         },
//         place: function (properties, zoom) {
//             return {
//                 radius: Math.max(1, 5 - (20 - zoom) / 2), // Adjust size dynamically
//                 weight: 0,
//                 color: "#e94e77",
//                 fill: true,
//                 fillColor: "#e94e77",
//                 fillOpacity: 0.9,
//             };
//         },
//         poi: function (properties, zoom) {
//             return {
//                 radius: Math.max(1, 5 - (20 - zoom) / 2),
//                 weight: 0,
//                 color: "#4caf50",
//                 fill: true,
//                 fillColor: "#4caf50",
//                 fillOpacity: 0.9,
//             };
//         },
//         housenumber: function (properties, zoom) {
//             return {
//                 radius: Math.max(1, 4 - (20 - zoom) / 2),
//                 weight: 0,
//                 color: "#ff69b4",
//                 fill: true,
//                 fillColor: "#ff69b4",
//                 fillOpacity: 0.9,
//             };
//         },
//         landcover: {
//             color: "#a8e6a3",
//             opacity: 0.6,
//         },
//         landuse: {
//             color: "#f5d8a2",
//             weight: 0.5,
//             opacity: 0.5,
//         },
//         park: {
//             color: "#86c991",
//             weight: 1,
//             opacity: 0.7,
//         },
//         aeroway: {
//             color: "#c0d8e2",
//             weight: 1,
//             dashArray: "3 3",
//             opacity: 0.6,
//         },
//         aerodrome_label: function (properties, zoom) {
//             return {
//                 radius: Math.max(1, 4 - (20 - zoom) / 2),
//                 weight: 0,
//                 color: "#3065c0",
//                 fill: true,
//                 fillColor: "#3065c0",
//                 fillOpacity: 0.9,
//             };
//         },
//         mountain_peak: function (properties, zoom){
//             return {
//                 radius: Math.max(1, 4 - (20 - zoom) / 2),
//                 weight: 0,
//                 color: "#81efe7",
//                 fill: true,
//                 fillColor: "#81efe7",
//                 fillOpacity: 0.9,
//             }
//         },
//         building: {
//             color: "#b8a089",
//             weight: 1,
//             opacity: 0.8,
//         },
//     },
//     maxZoom: 14,
//     minZoom: 0,
//     interactive: false,
// }).addTo(map);

// var localTiles = L.tileLayer('http://localhost:8080/api/tiles/maptiler-satellite/{z}/{x}/{y}', {
//     crossOrigin: true,
// }).addTo(map);

// icons
var agricultureIcon = L.icon({
    iconUrl: "img/icons/agriculture-icon.png",
    iconSize: [50, 50],
})
var miningIcon = L.icon({
    iconUrl: "img/icons/mining-icon.png",
    iconSize: [50, 50],
})
var industryIcon = L.icon({
    iconUrl: "img/icons/icon1.png",
    iconSize: [50, 50],
})

// Show loader function
function showLoader() {
    document.getElementById('loader').style.display = 'flex'; // Show loader
}

// Hide loader function
function hideLoader() {
    document.getElementById('loader').style.display = 'none'; // Hide loader
}

//marker example
// var junctionSquare = L.marker([16.8171,96.1307], {icon: junctionSquareIcon ,draggable: false});

//geojson
var factoryGroup = L.geoJSON({
    "type": "FeatureCollection",
    "features": []
}, {
    pointToLayer: function (feature, latlng) {
        return L.marker(latlng, {
            icon: feature.properties.icon
        });
    },
    onEachFeature: function (feature, layer) {
        // console.log(layer);
        const { lat, lng } = layer.getLatLng();
        layer.bindPopup(`
        <div class="containerstyle w-48">
            <strong class="header">${feature.properties.company_name}</strong>
            ${feature.properties.image ? `
            <div class="w-full h-44 rounded-2xl">
                <img class="image w-48 h-44" src="${feature.properties.image}"/>
            </div>` : ''}
            <table class="tb">
                <tr>
                    <td class="text">Sector </td>
                    <td>| ${feature.properties.sector}</td>
                </tr>
                <tr>
                    <td class="text">Area </td>
                    <td>| ${feature.properties.land_area}</td>
                </tr>
            </table>
            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-3 rounded detail">View More</button>
        </div>`)

        layer.bindTooltip(feature.properties.company_name, {
            permanent: true,
            direction: 'top',
            offset: L.point(0, -15),
            className: 'custom-tooltip', 
            style: {
                color: "#009900",
                fillColor: "#19fadc",
                background: "transparent",
                fillOpacity: 0.1,
            }
        })  
       
        $(document).on('change', '#tooltip-checkbox', function () {
            let isChecked = $(this).is(':checked');
            if (isChecked) {
                layer.bindTooltip(feature.properties.company_name, {
                    permanent: true,
                    direction: 'top',
                    offset: L.point(0, -15),
                    style: {
                        color: "#19fadc",
                        fillColor: "#19fadc",
                        background: "transparent",
                        fillOpacity: 0.1
                    }
                })
            } else {
                layer.unbindTooltip();
            }
        });
        feature.properties.searchFactories = feature.properties.company_name + ', ' + feature.properties.sector  + ', ' + feature.properties.company_reg_no;
    }
});
map.addLayer(factoryGroup);
var selectedSize;
$('#iconSize').on('click', function(e){
    e.stopPropagation();
    map.doubleClickZoom.disable();
})
$('input[name="size"]').on('change', function(e) {
    selectedSize = $('input[name="size"]:checked').val();
    $('input[name="size"]').each(function() {
        var label = $(this).next('label');
        if ($(this).is(':checked')) {
            label.addClass('bg-greenprimary');
        } else {
            label.removeClass('bg-greenprimary');
        }
    });
    factoryGroup.eachLayer(function(layer) {
        var newIcon = L.icon({
            iconUrl: '/storage/' + layer.feature.properties.icon_url,
            iconSize: JSON.parse(selectedSize),
            iconAnchor: [JSON.parse(selectedSize)[0] / 2, JSON.parse(selectedSize)[1] / 2]
        });
        layer.setIcon(newIcon);
    });
}).trigger('change');
// map.on('zoomend', function () { //this is for the error of markercluster library and search library
//     var currentZoom = map.getZoom();

//     if (currentZoom >= 13) {
//     }
// });

//layerGroup
// var allFactories = L.featureGroup([industries, agriculture, mining]);

factoryGroup
    .on('click', L.DomEvent.stopPropagation)
    .on('popupopen', function (e) {
        $('.detail').on('click', function () {
            // Initialize variables
            let currentIndex = 0;
            const images = [
                e.layer.feature.properties.image,
                e.layer.feature.properties.frontimage,
                e.layer.feature.properties.insideimage,
            ];
            slideMenu.setContents(`
                <div class="relative w-full h-auto">
                    <div class="slider overflow-hidden">
                        <div class="slider-inner flex transition-transform duration-500 ease-in-out">
                            ${images
                            .map(
                                (image, index) => `
                                    <div class="cursor-pointer w-full" style="height: 20rem;" onclick="openFullScreen(this)">
                                        <img class="w-full" style="height: 20rem;" src="${image}">
                                    </div>
                                `
                            ).join('')}
                        </div>
                        <div class="image-count absolute bottom-0 left-0 text-white text-sm font-arial font-bold border border-white bg-gray-900 rounded px-2 py-1 ml-2 mb-2">
                        </div>
                    </div>
                    <button class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 slider-back absolute top-1/2 left-0 border border-white bg-blue-700 text-white px-1 py-1 rounded-md ml-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </button>
                    <button class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 slider-next absolute top-1/2 right-0 border border-white bg-blue-700 text-white px-1 py-1 rounded-md mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </div>
                <div class="container content">
                    <h3 class="uppercase font-arial mb-2 mt-2 font-semibold text-blue-600 text-lg">${e.layer.feature.properties.company_name}</h3>
                    <p1 class= "font-arial mb-1 font-semibold text-gray-900 text-sm">${e.layer.feature.properties.sector} Sector</p1>
                    <p2 class= "font-arial font-semibold text-gray-900 text-sm">${e.layer.feature.properties.form_of_invest}</p2>
                    <table class="table-auto border-separate mt-3">
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-telephone" viewBox="0 0 16 16">
                                    <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${e.layer.feature.properties.contact_phone}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-envelope" viewBox="0 0 16 16">
                                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${e.layer.feature.properties.contact_email}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-map" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M15.817.113A.5.5 0 0 1 16 .5v14a.5.5 0 0 1-.402.49l-5 1a.502.502 0 0 1-.196 0L5.5 15.01l-4.902.98A.5.5 0 0 1 0 15.5v-14a.5.5 0 0 1 .402-.49l5-1a.5.5 0 0 1 .196 0L10.5.99l4.902-.98a.5.5 0 0 1 .415.103zM10 1.91l-4-.8v12.98l4 .8V1.91zm1 12.98 4-.8V1.11l-4 .8v12.98zm-6-.8V1.11l-4 .8v12.98l4-.8z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${e.layer.feature.properties.zone}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-building" viewBox="0 0 16 16">
                                    <path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1ZM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1ZM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1ZM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Z"/>
                                    <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V1Zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3V1Z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${e.layer.feature.properties.land_type}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-geo" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999zm2.493 8.574a.5.5 0 0 1-.411.575c-.712.118-1.28.295-1.655.493a1.319 1.319 0 0 0-.37.265.301.301 0 0 0-.057.09V14l.002.008a.147.147 0 0 0 .016.033.617.617 0 0 0 .145.15c.165.13.435.27.813.395.751.25 1.82.414 3.024.414s2.273-.163 3.024-.414c.378-.126.648-.265.813-.395a.619.619 0 0 0 .146-.15.148.148 0 0 0 .015-.033L12 14v-.004a.301.301 0 0 0-.057-.09 1.318 1.318 0 0 0-.37-.264c-.376-.198-.943-.375-1.655-.493a.5.5 0 1 1 .164-.986c.77.127 1.452.328 1.957.594C12.5 13 13 13.4 13 14c0 .426-.26.752-.544.977-.29.228-.68.413-1.116.558-.878.293-2.059.465-3.34.465-1.281 0-2.462-.172-3.34-.465-.436-.145-.826-.33-1.116-.558C3.26 14.752 3 14.426 3 14c0-.599.5-1 .961-1.243.505-.266 1.187-.467 1.957-.594a.5.5 0 0 1 .575.411z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${e.layer._latlng.lat}, ${e.layer._latlng.lng}</td>
                        </tr>
                    </table>
                    <div class="flex flex-row items-center justify-center mt-4">
                        <p class="font-arial font-semibold text-gray-900 text-md">Terminate : <span class="bg-greenprimary text-white text-xs font-medium px-3 py-0.5 rounded">${e.layer.feature.properties.terminate == 0 ? 'No' : 'Yes'}</span></p>
                    </div>
                    <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-3 mt-4 rounded show_all_details" value=${e.layer.feature.properties.id}>Show All Details</button>
                </div>`)
                function updateImageCount() {
                    $('.image-count').text(`${currentIndex + 1} of ${images.length}`);
                    if (e.layer.feature.properties.image == '' && e.layer.feature.properties.frontimage == '' && e.layer.feature.properties.insideimage == '') {
                        $('.slider-back, .slider-next, .image-count, .slider').hide();
                    } else {
                        $('.slider-back, .slider-next, .image-count, .slider').show();
                    }
                }

                // Function to display the current image
                function displayImage() {
                    console.log('click');
                    const currentImage = images[currentIndex];
                    $('.slider-inner').html(`
                        <div class="cursor-pointer w-full" style="height: 20rem;" onclick="openFullScreen(this)">
                            <img class="w-full" style="height: 20rem;" src="${currentImage}">
                        </div>
                    `);
                    updateImageCount();
                }

                // Function to go to the next image
                function slideNext() {
                    currentIndex = (currentIndex + 1) % images.length;
                    displayImage();
                }

                // Function to go back to the previous image
                function slideBack() {
                    currentIndex = (currentIndex - 1 + images.length) % images.length;
                    displayImage();
                }

                // Initial display
                displayImage();

                // Attach click events to Next and Back buttons
                $('.slider-next').click(slideNext);
                $('.slider-back').click(slideBack);
                slideMenu.show();
            });
        });
        function openFullScreen(element) {
            const imageSrc = $(element).find('img').attr('src');

            const fullscreenContainer = $('<div class="fixed top-0 left-0 right-0 bottom-0 flex items-center justify-center bg-white" style="z-index: 9999;"></div>');
            const fullscreenImage = $('<img class="max-w-full max-h-full">');

            fullscreenImage.attr('src', imageSrc);

            fullscreenContainer.click(function (e) {
                e.stopPropagation();
                fullscreenContainer.remove();
            });

            fullscreenContainer.append(fullscreenImage);
            $('#map').append(fullscreenContainer);
        }
//layerController
var layers = {
    "Hybrid View": googleHybrid,
    "Satellite View": googleSat,
    "Map View": osm,
    "Streets View": googleStreets,
    "Terrain View": googleTerrain,
}
var markerGroup = {
    // "All Factories" : factoryGroup,
}
var layerControl = L.control.layers(layers, markerGroup, { sortLayers: false }).addTo(map);

//Scale
var scale = L.control.scale().addTo(map);

//Events
var coordinate = document.getElementsByClassName('coordinate');
map.on('mousemove', function (e) {
    coordinate[0].innerHTML = '<strong>' + 'Lattitude: ' + e.latlng.lat + ', ' + 'Longitude: ' + e.latlng.lng + '</strong>';
});
var selectedColor;
$('#colorDiv').on('click', function(e){
    e.stopPropagation();
    map.doubleClickZoom.disable();
});
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
$(document).on('input', '#area_color', function(event) {
    event.stopPropagation();
    map.doubleClickZoom.disable();
    selectedColor = $(this).val();
    console.log('Selected color:', selectedColor);
    country.setStyle({
        color: selectedColor,
        fillColor: selectedColor
    });
    stateandregion.setStyle({
        color: selectedColor,
        fillColor: selectedColor
    })
    district.setStyle({
        color: selectedColor,
        fillColor: selectedColor
    });
    township.setStyle({
        color: selectedColor,
        fillColor: selectedColor
    });
    $.ajax({
        method: 'POST',
        url: '/area_color',
        data: {'color': selectedColor},
        success:function(res){
            console.log('color is updated successfully' , res);
        }
    })
});
var user_info = JSON.parse(document.getElementById('user_info').value);
var country = L.geoJSON(countrylayer, {
    style: {
        color: user_info.area_color || '#2436db',
        fillColor: user_info.area_color || '#2436db',
    }
}).bindTooltip('<b>Myanmar</b>');

var district = L.geoJSON(districtlayer, {
    filter: function (feature) {
        return feature.properties.ST === "Yangon";
    },
    onEachFeature: function (feature, layer) {
        layer.bindPopup("<b>" + feature.properties.DT + "</b>")
    },
    style: {
        stroke: true,
        color: user_info.area_color || '#2436db',
        fillColor: user_info.area_color || '#2436db',
    }
});

var stateandregion = L.geoJSON(stateandregionlayer, {
    filter: function (feature) {
        return feature.properties.ST === "Yangon";
    },
    onEachFeature: function (feature, layer) {
        layer.bindPopup("<b>" + feature.properties.ST + "</b>");
    },
    style: {
        stroke: true,
        color: user_info.area_color || '#2436db',
        fillColor: user_info.area_color || '#2436db',
    }
});

var township = L.geoJSON(townshiplayer, {
    filter: function (feature) {
        return feature.properties.ST === "Yangon";
    },
    onEachFeature: function (feature, layer) {
        layer.feature = feature;
        layer.bindPopup("<b>" + feature.properties.TS + "</b>");
        layer.bindTooltip("<b>" + feature.properties.TS + "</b>");
    },
    style: {
        color: user_info.area_color || '#2436db',
        fillColor: user_info.area_color || '#2436db',
        stroke: true,
    }
});
var clustermarkers = L.markerClusterGroup({
    disableClusteringAtZoom: 13,
});

$('#Country').on('click', function (event) {
    country.addTo(map);
    country.eachLayer(function(layer){
        let countrypolygon = layer.toGeoJSON();
        let factoryCount = 0;
        let localCount = 0;
        let foreignCount = 0;
        let jointVentureCount = 0;
        let contribution_mmk = 0;
        let contribution_usd = 0;
        factoryGroup.eachLayer(function(factoryLayer){
            factorymarkers = factoryLayer.toGeoJSON();
            if(turf.booleanPointInPolygon(factorymarkers,countrypolygon)){
                factoryCount++
                let property = factoryLayer.feature.properties;
                if(property.formOfInvest == 1){
                    localCount++
                }else if(property.formOfInvest == 2){
                    foreignCount++
                }else if(property.formOfInvest == 4){
                    jointVentureCount++
                }
                contribution_mmk += property.contribution_mmk;
                contribution_usd += property.contribution_usd;
            }
        });
        let popupContent = `<div class="font-arial"><b>${layer.feature.properties.Name}</b><br>`
        if(factoryCount>0){
            popupContent += `
            <b>Factories: </b>${factoryCount}<br>
            <b>Local: </b>${localCount}<br>
            <b>Foreign: </b>${foreignCount}<br>
            <b>Joint Venture: </b>${jointVentureCount}<br>
            `
            // <b>Investment (In Million): </b>${contribution_mmk} MMK<br>
            // <b>Investment (In Million): </b>${contribution_usd} USD<br>
        }else{
            popupContent += `No factories found in this district`;
        }
        popupContent += `</div>`;
        layer.bindPopup(popupContent);
    });
    map.removeLayer(district);
    map.removeLayer(township);
    map.removeLayer(stateandregion);
    event.stopPropagation();
    map.doubleClickZoom.disable();
});

$('#District').on('click', function (event) {
    district.addTo(map);
    district.eachLayer(function (layer) {
        let districtPolygon = layer.toGeoJSON();
        let factoryCount = 0;
        let localCount = 0;
        let foreignCount = 0;
        let jointVentureCount = 0;
        let contribution_mmk = 0;
        let contribution_usd = 0;
        factoryGroup.eachLayer(function (factoryLayer) {
            let factoryPoint = factoryLayer.toGeoJSON();

            // Check if the factory point is within the district polygon
            if (turf.booleanPointInPolygon(factoryPoint, districtPolygon)) {
                factoryCount++;
                let property = factoryLayer.feature.properties;
                if (property.formOfInvest == 1) {
                    localCount++;
                } else if (property.formOfInvest == 2) {
                    foreignCount++;
                } else if (property.formOfInvest == 4) {
                    jointVentureCount++;
                }
                contribution_mmk += property.contribution_mmk;
                contribution_usd += property.contribution_usd;
            }
        });

        let popupContent = `<div class="font-arial"><b>${layer.feature.properties.DT}</b><br>`;
        if (factoryCount > 0) {
            popupContent += `<b>Factories:</b> ${factoryCount}<br>`;
            popupContent += `<b>Local:</b> ${localCount}<br>`;
            popupContent += `<b>Foreign:</b> ${foreignCount}<br>`;
            popupContent += `<b>Joint Venture:</b> ${jointVentureCount}<br>`;
            // popupContent += `<b>Investment (In Million): </b>${contribution_mmk} MMK<br>`;
            // popupContent += `<b>Investment (In Million): </b>${contribution_usd} USD<br>`;
        } else {
            popupContent += `No factories found in this district`;
        }
        popupContent += `</div>`;
        layer.bindPopup(popupContent);
    });

    map.removeLayer(country);
    map.removeLayer(township);
    map.removeLayer(stateandregion);
    event.stopPropagation();
    map.doubleClickZoom.disable();
});

$('#State').on('click', function (event) {
    stateandregion.addTo(map);
    stateandregion.eachLayer(function(layer){
        let stateandregionpolygon = layer.toGeoJSON();
        let factoryCount = 0;
        let localCount = 0;
        let foreignCount = 0;
        let jointVentureCount = 0;
        let contribution_mmk = 0;
        let contribution_usd = 0;
        factoryGroup.eachLayer(function(factoryLayer){
            factorymarkers = factoryLayer.toGeoJSON();
            if(turf.booleanPointInPolygon(factorymarkers,stateandregionpolygon)){
                factoryCount++
                let property = factoryLayer.feature.properties;
                if(property.formOfInvest == 1){
                    localCount++
                }else if(property.formOfInvest == 2){
                    foreignCount++
                }else if(property.formOfInvest == 4){
                    jointVentureCount++
                }
                contribution_mmk += property.contribution_mmk;
                contribution_usd += property.contribution_usd;
            }
        });
        let popupContent = `<div class="font-arial"><b>${layer.feature.properties.ST}</b><br>`
        if(factoryCount>0){
            popupContent += `
            <b>Factories: </b>${factoryCount}<br>
            <b>Local: </b>${localCount}<br>
            <b>Foreign: </b>${foreignCount}<br>
            <b>Joint Venture: </b>${jointVentureCount}<br>
            `
            // <b>Investment (In Million): </b>${contribution_mmk} MMK<br>
            // <b>Investment (In Million): </b>${contribution_usd} USD<br>
        }else{
            popupContent += `No factories found in this district`;
        }
        popupContent += `</div>`;
        layer.bindPopup(popupContent);
    });
    map.removeLayer(district);
    map.removeLayer(township);
    map.removeLayer(country);
    event.stopPropagation();
    map.doubleClickZoom.disable();
});

$('#Township').on('click', function (event) {
    township.addTo(map);
    township.eachLayer(function(layer){
        let townshippolygon = layer.toGeoJSON();
        let factoryCount = 0;
        let localCount = 0;
        let foreignCount = 0;
        let jointVentureCount = 0;
        let contribution_mmk = 0;
        let contribution_usd = 0;
        factoryGroup.eachLayer(function(factoryLayer){
            factorymarkers = factoryLayer.toGeoJSON();
            if(turf.booleanPointInPolygon(factorymarkers,townshippolygon)){
                factoryCount++
                let property = factoryLayer.feature.properties;
                if(property.formOfInvest == 1){
                    localCount++
                }else if(property.formOfInvest == 2){
                    foreignCount++
                }else if(property.formOfInvest == 4){
                    jointVentureCount++
                }
                contribution_mmk += property.contribution_mmk;
                contribution_usd += property.contribution_usd;
            }
        });
        let popupContent = `<div class="font-arial"><b>${layer.feature.properties.TS}</b><br>`
        if(factoryCount>0){
            popupContent += `
            <b>Factories: </b>${factoryCount}<br>
            <b>Local: </b>${localCount}<br>
            <b>Foreign: </b>${foreignCount}<br>
            <b>Joint Venture: </b>${jointVentureCount}<br>
            `
            // <b>Investment (In Million): </b>${contribution_mmk} MMK<br>
            // <b>Investment (In Million): </b>${contribution_usd} USD<br>
        }else{
            popupContent += `No factories found in this township`;
        }
        popupContent += `</div>`;
        layer.bindPopup(popupContent);
    });
    map.removeLayer(district);
    map.removeLayer(country);
    map.removeLayer(stateandregion);
    event.stopPropagation();
    map.doubleClickZoom.disable();
});

$('#Clear').on('click', function (event) {
    map.removeLayer(township);
    map.removeLayer(district);
    map.removeLayer(country);
    map.removeLayer(stateandregion);
    event.stopPropagation();
    map.doubleClickZoom.disable();
});

$('#Reset').on('click', function(event) {
    map.setView([16.8409, 96.1735], 11);
    geoajax();

    $('#sel1').val(null);
    $('#sel2').val(null);
    $('#sel3').val(null);
    $('#sel4').val(null);
    $('#sel5').val(null);
    $('#sel6').val(null);
    // $('#sel4').empty();
    // sel4.loadOptions();
    $('.multiselect-dropdown span.optext').html('').css('background-color', 'transparent');
    $('.multiselect-dropdown-all-selector, .multiselect-dropdown-list input, #area_checkbox').prop('checked', false);

    if (myClick) {
        myClick.remove();
    }
    map.removeLayer(selectedDTLayer);
    map.removeLayer(selectedTSLayer);
    selectedDTLayer = '';
    selectedTSLayer = '';
    event.stopPropagation();
    map.doubleClickZoom.disable();
});

var mapID = document.getElementById('map');
$('#ScreenSize').on('click', function (event) {
    mapID.requestFullscreen();
    event.stopPropagation();
    map.doubleClickZoom.disable();
});

var myClick;
map.on('click', function (e) {
    if (e.originalEvent.ctrlKey) {
        return;
    }else if (e.originalEvent.altKey){
        myClick && map.removeLayer(myClick);
        myClick = L.marker([e.latlng.lat, e.latlng.lng], { draggable: true });
        myClick.bindPopup('<strong>Location: </strong>' + myClick.getLatLng()).addTo(map);
    }
});

var filteredMarkers;
map.on('areaselected', (e) => {
    // console.log(e); // lon, lat, lon, lat

    // Get the bounds of the selected area
    var bounds = e.bounds;

    // Filter the markers in each layer and add them to an array
    filteredMarkers = [];
    factoryGroup.eachLayer((layer) => {
        if (bounds.contains(layer.getLatLng())) {
            filteredMarkers.push(layer);
        }
    });

    // Do something with the filtered markers
    if (filteredMarkers.length > 0) {
        backEventHandler();
        slideMenu.show();
    }
});

function backEventHandler() {
    var specificMarker = ``;
    for (let i = 0; i < filteredMarkers.length; i++) {
        specificMarker += `
            <div>
                <div style="flex-direction: row; display:flex; align-items:center; margin:10px; background-color:white;">
                    <button value="${filteredMarkers[i].feature.properties.id}" type="button" class="w-full font-arial bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-3 mx-2 rounded specificDetail">${filteredMarkers[i].feature.properties.company_name}, ${filteredMarkers[i].feature.properties.sector}, ${filteredMarkers[i].feature.properties.form_of_invest}</button>
                </div>
            </div>`
    }
    slideMenu.setContents(`<div style="margin: 20px;">
            <h2 class="font-arial text-gray-900 text-xl font-medium">Selected Areas List</h2>
        </div>`
        + specificMarker
    );
}

$(document).on('click', '.specificDetail', function () {
    var clickedId = $(this).val();
    var matchedMarker = filteredMarkers.find(function (marker) {
        return marker.feature.properties.id == clickedId;
    });
    // Initialize variables
    let currentIndex = 0;
    const images = [
        matchedMarker.feature.properties.image,
        matchedMarker.feature.properties.frontimage,
        matchedMarker.feature.properties.insideimage,
    ];
    slideMenu.setContents(`
                <div class="relative w-full h-auto">
                    <div class="slider overflow-hidden">
                        <div class="slider-inner flex transition-transform duration-500 ease-in-out">
                            ${images
                            .map(
                                (image, index) => `
                                    <div class="cursor-pointer w-full" style="height: 20rem;" onclick="openFullScreen(this)">
                                        <img class="w-full" style="height: 20rem;" src="${image}">
                                    </div>
                                `
                            ).join('')}
                        </div>
                        <div class="image-count absolute bottom-0 left-0 text-white text-sm font-arial font-bold border border-white bg-gray-900 rounded px-2 py-1 ml-2 mb-2">
                        </div>
                    </div>
                    <button class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 slider-back absolute top-1/2 left-0 border border-white bg-blue-700 text-white px-1 py-1 rounded-md ml-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </button>
                    <button class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 slider-next absolute top-1/2 right-0 border border-white bg-blue-700 text-white px-1 py-1 rounded-md mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </div>
                <div class="container content">
                    <h3 class="uppercase font-arial mb-2 mt-2 font-semibold text-blue-600 text-xl">${matchedMarker.feature.properties.company_name}</h3>
                    <p1 class= "font-arial mb-1 font-semibold text-gray-900 text-sm">${matchedMarker.feature.properties.sector} Sector</p1>
                    <p2 class= "font-arial font-semibold text-gray-900 text-sm">${matchedMarker.feature.properties.form_of_invest} Investment</p2>
                    <table class="table-auto border-separate mt-3">
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-telephone" viewBox="0 0 16 16">
                                    <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${matchedMarker.feature.properties.contact_phone}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-envelope" viewBox="0 0 16 16">
                                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${matchedMarker.feature.properties.contact_email}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-map" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M15.817.113A.5.5 0 0 1 16 .5v14a.5.5 0 0 1-.402.49l-5 1a.502.502 0 0 1-.196 0L5.5 15.01l-4.902.98A.5.5 0 0 1 0 15.5v-14a.5.5 0 0 1 .402-.49l5-1a.5.5 0 0 1 .196 0L10.5.99l4.902-.98a.5.5 0 0 1 .415.103zM10 1.91l-4-.8v12.98l4 .8V1.91zm1 12.98 4-.8V1.11l-4 .8v12.98zm-6-.8V1.11l-4 .8v12.98l4-.8z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${matchedMarker.feature.properties.zone}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-building" viewBox="0 0 16 16">
                                    <path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1ZM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1ZM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1ZM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Z"/>
                                    <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V1Zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3V1Z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${matchedMarker.feature.properties.land_type}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 border-r-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#1a73e8" class="bi bi-geo" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999zm2.493 8.574a.5.5 0 0 1-.411.575c-.712.118-1.28.295-1.655.493a1.319 1.319 0 0 0-.37.265.301.301 0 0 0-.057.09V14l.002.008a.147.147 0 0 0 .016.033.617.617 0 0 0 .145.15c.165.13.435.27.813.395.751.25 1.82.414 3.024.414s2.273-.163 3.024-.414c.378-.126.648-.265.813-.395a.619.619 0 0 0 .146-.15.148.148 0 0 0 .015-.033L12 14v-.004a.301.301 0 0 0-.057-.09 1.318 1.318 0 0 0-.37-.264c-.376-.198-.943-.375-1.655-.493a.5.5 0 1 1 .164-.986c.77.127 1.452.328 1.957.594C12.5 13 13 13.4 13 14c0 .426-.26.752-.544.977-.29.228-.68.413-1.116.558-.878.293-2.059.465-3.34.465-1.281 0-2.462-.172-3.34-.465-.436-.145-.826-.33-1.116-.558C3.26 14.752 3 14.426 3 14c0-.599.5-1 .961-1.243.505-.266 1.187-.467 1.957-.594a.5.5 0 0 1 .575.411z"/>
                                </svg>
                            </td>
                            <td class="font-arial font-medium text-gray-900 text-sm px-4 py-2">${matchedMarker._latlng.lat}, ${matchedMarker._latlng.lng}</td>
                        </tr>
                    </table>
                    <div class="flex flex-row items-center justify-center mt-4">
                        <p class="font-arial font-semibold text-gray-900 text-md">Terminate : <span class="bg-greenprimary text-white text-xs font-medium px-3 py-0.5 rounded">${matchedMarker.feature.properties.terminate == 0 ? 'No' : 'Yes'}</span></p>
                    </div>
                    <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-3 mt-4 rounded show_all_details" value=${matchedMarker.feature.properties.id}>Show All Details</button>
                    <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-3 mt-1 rounded back">Back</button>
                </div>
        `);
        function updateImageCount() {
            $('.image-count').text(`${currentIndex + 1} of ${images.length}`);
            if (matchedMarker.feature.properties.image == '' && matchedMarker.feature.properties.frontimage == '' && matchedMarker.feature.properties.insideimage == '') {
                $('.slider-back, .slider-next, .image-count, .slider').hide();
            } else {
                $('.slider-back, .slider-next, .image-count, .slider').show();
            }
        }
        // Function to display the current image
        function displayImage() {
            console.log('click');
            const currentImage = images[currentIndex];
            $('.slider-inner').html(`
                <div class="cursor-pointer w-full" style="height: 20rem;" onclick="openFullScreen(this)">
                    <img class="w-full" style="height: 20rem;" src="${currentImage}">
                </div>
            `);
            updateImageCount();
        }

        // Function to go to the next image
        function slideNext() {
            currentIndex = (currentIndex + 1) % images.length;
            displayImage();
        }

        // Function to go back to the previous image
        function slideBack() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            displayImage();
        }

        // Initial display
        displayImage();

        // Attach click events to Next and Back buttons
        $('.slider-next').click(slideNext);
        $('.slider-back').click(slideBack);
});

$(document).on('click', '.back', function () {
    // console.log('this button is clicked');
    backEventHandler();
});

//Print
L.control.browserPrint().addTo(map);

//currentUser
new LocateControl().addTo(map);

//attribute
map.attributionControl.setPrefix(false);

//Search
let selected_profile_geo = JSON.parse($('#selected_profile_geo').val());

if (selected_profile_geo) {
    let selected_profile_lat = selected_profile_geo[1];
    let selected_profile_lng = selected_profile_geo[0];
    map.setView([selected_profile_lat, selected_profile_lng], 18);
}

// Custom Search control
var CustomSearchControl = L.Control.Search.extend({
    onAdd: function (map) {
        // Create the search control but don't add the layer initially
        var searchControl = L.Control.Search.prototype.onAdd.call(this, map);
        // Remove the layer from the map
        if (clustermarkers.getLayers().length !== 1) {
            map.removeLayer(this.options.layer);
        }
        return searchControl;
    }
});

// Create the custom search control instance
var customSearchController = new CustomSearchControl({
    layer: factoryGroup,
    zoom: '18',
    propertyName: 'searchFactories',
    autoCollapse: false,
    hideMarkerOnCollapse: true,
    initial: false,
    marker: {
        icon: false, // Disable the default icon
        circle: {
            radius: 25, // Set the radius of the circle
            color: '#ff7800', // Border color
            weight: 3, // Border thickness
            fillColor: '#ff7800', // Fill color
            fillOpacity: 0.5, // Fill opacity
        },
    },
});

// Add the custom search control to the map
map.addControl(customSearchController);

// customSearchController.on('search:locationfound', function(e) {
//     clustermarkers.eachLayer(function(layer) {
//         if (layer !== e.layer) {
//             clustermarkers.removeLayer(layer);
//         }
//     });
// });

// Fetch back all layers after the search bar expands back
// customSearchControl.on('search:expanded', function() {
//     console.log('fetching...');
// });


//Side Menu
var slideMenu = L.control.slideMenu('', {
    width: '450px',
}).addTo(map);

// multiselect
$('.multisearch').on('click', function (event) {
    // event.stopPropagation();
    map.doubleClickZoom.disable();
});
var selectedDTLayer;
var selectedTSLayer;
$(".searchBtn").click(function () {
    var fformOfInvest = $('#sel1').val();
    var fsector = $('#sel2').val();
    var fdistrict = $('#sel3').val();
    var ftownship = $('#sel4').val();
    var fbusinesszone = $('#sel5').val();
    var fpermit_type = $('#sel6').val();
    var fpermit_start = $('#permitStartDate').val();
    var fpermit_end = $('#permitEndDate').val();
    var data = [];
    $.each($(".multiSelect option:selected"), function () {
        data.push($(this).val());
    });
    console.log('search array', data);
    if (data.length === 0 && !fpermit_start && !fpermit_end) {
        alert('You need to choose at least 1 data to filter.');
        return;
    }
    $.ajax({
        url: '/filter',
        method: 'GET',
        data: {"formOfInvest":fformOfInvest, "sector":fsector, "district":fdistrict, "township":ftownship, 'businesszone':fbusinesszone, 'permit_type':fpermit_type, 'permit_start':fpermit_start, 'permit_end':fpermit_end},
        success: function (res) {
            // Process the data
            if(selectedDTLayer){
                map.removeLayer(selectedDTLayer);
            }
            var filteredDT = L.geoJSON(districtlayer, {
                filter: function(feature){
                    return fdistrict.includes(feature.properties.ID.toString());
                },
                style: {
                    stroke: true,
                    color: 'red',
                    fillColor: 'red',
                }
            });
            selectedDTLayer = filteredDT;
            selectedDTLayer.eachLayer(function (layer) {
                let districtPolygon = layer.toGeoJSON();
                let factoryCount = 0;
                let localCount = 0;
                let foreignCount = 0;
                let jointVentureCount = 0;
                let contribution_mmk = 0;
                let contribution_usd = 0;
                factoryGroup.eachLayer(function (factoryLayer) {
                    let factoryPoint = factoryLayer.toGeoJSON();

                    // Check if the factory point is within the district polygon
                    if (turf.booleanPointInPolygon(factoryPoint, districtPolygon)) {
                        factoryCount++;
                        let property = factoryLayer.feature.properties;
                        if (property.formOfInvest == 1) {
                            localCount++;
                        } else if (property.formOfInvest == 2) {
                            foreignCount++;
                        } else if (property.formOfInvest == 4) {
                            jointVentureCount++;
                        }
                        contribution_mmk += property.contribution_mmk;
                        contribution_usd += property.contribution_usd;
                    }
                });

                let popupContent = `<div class="font-arial"><b>${layer.feature.properties.DT}</b><br>`;
                if (factoryCount > 0) {
                    popupContent += `<b>Factories:</b> ${factoryCount}<br>`;
                    popupContent += `<b>Local:</b> ${localCount}<br>`;
                    popupContent += `<b>Foreign:</b> ${foreignCount}<br>`;
                    popupContent += `<b>Joint Venture:</b> ${jointVentureCount}<br>`;
                    popupContent += `<b>Investment (In Million): </b>${contribution_mmk} MMK<br>`;
                    popupContent += `<b>Investment (In Million): </b>${contribution_usd} USD<br>`;
                } else {
                    popupContent += `No factories found in this district`;
                }
                popupContent += `</div>`;
                layer.bindPopup(popupContent);
            });

            if (selectedTSLayer) {
                map.removeLayer(selectedTSLayer);
            }
            var filteredTS = L.geoJSON(townshiplayer, {
                filter: function(feature){
                    return ftownship.includes(feature.properties.ID.toString());
                },
                style: {
                    stroke: true,
                    color: 'blue',
                    fillColor: 'blue',
                }
            });

            selectedTSLayer = filteredTS;
            selectedTSLayer.eachLayer(function(layer){
                let townshippolygon = layer.toGeoJSON();
                let factoryCount = 0;
                let localCount = 0;
                let foreignCount = 0;
                let jointVentureCount = 0;
                let contribution_mmk = 0;
                let contribution_usd = 0;
                factoryGroup.eachLayer(function(factoryLayer){
                    factorymarkers = factoryLayer.toGeoJSON();
                    if(turf.booleanPointInPolygon(factorymarkers,townshippolygon)){
                        factoryCount++
                        let property = factoryLayer.feature.properties;
                        if(property.formOfInvest == 1){
                            localCount++
                        }else if(property.formOfInvest == 2){
                            foreignCount++
                        }else if(property.formOfInvest == 4){
                            jointVentureCount++
                        }
                        contribution_mmk += property.contribution_mmk;
                        contribution_usd += property.contribution_usd;
                    }
                });
                let popupContent = `<div class="font-arial"><b>${layer.feature.properties.TS}</b><br>`
                if(factoryCount>0){
                    popupContent += `
                    <b>Factories: </b>${factoryCount}<br>
                    <b>Local: </b>${localCount}<br>
                    <b>Foreign: </b>${foreignCount}<br>
                    <b>Joint Venture: </b>${jointVentureCount}<br>
                    <b>Investment (In Million): </b>${contribution_mmk} MMK<br>
                    <b>Investment (In Million): </b>${contribution_usd} USD<br>`
                }else{
                    popupContent += `No factories found in this township`;
                }
                popupContent += `</div>`;
                layer.bindPopup(popupContent);
            });

            const features = res.map(function (profile) {
                var coordinates = profile.geolocation;
                var sectorName = profile.sector.name;
                var selectedSize1;
                $('input[name="size"]').on('change', function() {
                    selectedSize1 = $('input[name="size"]:checked').val();
                }).trigger('change');
                var sectorIcon = L.icon({
                    iconSize: JSON.parse(selectedSize1),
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
                        "terminate": profile.terminate,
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
            console.log(geojson);
            $('#area_checkbox').change();
            factoryGroup.clearLayers();
            clustermarkers.clearLayers();
            factoryGroup.addData(geojson);
            clustermarkers.addLayer(factoryGroup);
            map.addLayer(clustermarkers);
        }
    })
});
$('#area_checkbox').change(function () {
    if ($(this).is(":checked")) {
      // Show layers
      map.addLayer(selectedDTLayer);
      map.addLayer(selectedTSLayer);
    } else {
      // Hide layers
      map.removeLayer(selectedDTLayer);
      map.removeLayer(selectedTSLayer);
    }
});

$(".remove").click(function () {
    $('#sel1').val(null);
    $('#sel2').val(null);
    $('#sel3').val(null);
    $('#sel4').val(null);
    $('#sel5').val(null);
    $('#sel6').val(null);
    // $('#sel4').empty();
    // sel4.loadOptions();
    $('.multiselect-dropdown span.optext').html('').css('background-color', 'transparent');
    $('.multiselect-dropdown-all-selector, .multiselect-dropdown-list input, #area_checkbox').prop('checked', false);
    $(".multisearch").addClass('hidden');
    selectedDTLayer ? map.removeLayer(selectedDTLayer) : '';
    selectedTSLayer ? map.removeLayer(selectedTSLayer) : '';
    selectedDTLayer = '';
    selectedTSLayer = '';
});

$(".navbtn").click(function (event) {
    event.stopPropagation();
    map.doubleClickZoom.disable();
    $(".multisearch").removeClass('hidden');
});

$(".removesetting").click(function () {
    $("#iconSize").addClass('hidden');
});
$("#Setting").click(function (event) {
    event.stopPropagation();
    map.doubleClickZoom.disable();
    $("#iconSize").removeClass('hidden');
});

$('#Layer').click((e) => {
    e.stopPropagation();
    map.doubleClickZoom.disable();
    $('#layers').removeClass('hidden');
});

$(document).on('click', '#exit', () => {
    $('#layers').addClass('hidden');
});

function main(geofactoryjson) {
    factoryGroup.clearLayers();
    clustermarkers.clearLayers();
    factoryGroup.addData(geofactoryjson);
    clustermarkers.addLayer(factoryGroup);
    // if (clustermarkers.getLayers().length !== 1) {
    map.addLayer(clustermarkers);
    // }
}

$(document).on('change', '#cluster-checkbox', function (){
    let isChecked = $(this).is(':checked');
    if (isChecked) {
        map.removeLayer(factoryGroup);
        map.addLayer(clustermarkers);
    } else {
        map.addLayer(factoryGroup);
        map.removeLayer(clustermarkers);
    }
});

geoajax();

//ajax for district and townships
$('#sel3').change(function () {
    var dt = $(this).val();
    $.ajax({
        url: "/tsp",
        type: "GET",
        data: {"district":dt},
        success: function (data) {
            $('#sel4').empty();
            $.each(data, function (index, value) {
                var option = `<option value="${value.id}"}>${value.name}</option>`
                $('#sel4').append(option);
                sel4.loadOptions();
            });
        }
    });
});

//detail modal for factories
$(document).on('click', '.show_all_details', function(e) {
    e.stopPropagation();
    map.dragging.disable();
    const detail_factoryid = $(this).val();
    let detail_factory;
    factoryGroup.eachLayer(function(layer) {
        if (layer.feature.properties.id == detail_factoryid) {
            detail_factory = layer;
        }
    });
    if (detail_factory) {
        map.doubleClickZoom.disable();
        $('#map-modal').on('click',function(e){
            e.stopPropagation();
        })
        //open modal
        $('#map-modal').show();
        //close modal
        $('#map_close, #map-close-btn').on('click', function(e){
            e.stopPropagation();
            map.dragging.enable();
            $('#map-modal').hide();
        });
        $('#company_header').html(detail_factory.feature.properties.company_name + "'s Information")
        $('#map_company_name').val(detail_factory.feature.properties.company_name);
        $('#map_company_reg_no').val(detail_factory.feature.properties.company_reg_no);
        $('#map_company_reg_date').val(detail_factory.feature.properties.company_reg_date);
        $('#map_permit_no').val(detail_factory.feature.properties.permit_no);
        $('#map_permit_date').val(detail_factory.feature.properties.permit_date);
        $('#map_permit_type').val(detail_factory.feature.properties.permit_type);
        $('#map_form_of_invest').val(detail_factory.feature.properties.form_of_invest);
        $('#map_investor_name').val(detail_factory.feature.properties.investor_name);
        $('#map_contact_name').val(detail_factory.feature.properties.contact_name);
        $('#map_contact_phone').val(detail_factory.feature.properties.contact_phone);
        $('#map_contact_email').val(detail_factory.feature.properties.contact_email);
        $('#map_businesstype').val(detail_factory.feature.properties.businesstype);
        $('#map_sector').val(detail_factory.feature.properties.sector);
        $('#map_region').val(detail_factory.feature.properties.region);
        $('#map_district').val(detail_factory.feature.properties.district);
        $('#map_township').val(detail_factory.feature.properties.township);
        $('#map_zone').val(detail_factory.feature.properties.zone);
        $('#map_land_area').val(detail_factory.feature.properties.land_area);
        $('#map_land_type').val(detail_factory.feature.properties.land_type);
    }
});
