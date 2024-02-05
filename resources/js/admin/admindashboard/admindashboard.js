var companies_info = JSON.parse(document.getElementById('user_info').textContent);
var option;
var chartDom = document.getElementById('chart');
var myChart = echarts.init(chartDom);
var permitTypeOption;
var chartDom2 = document.getElementById('chart2');
var myChart2 = echarts.init(chartDom2);

//investment type
var localCount = 0;
var foreignCount = 0;
var jointventure = 0;
companies_info.forEach(function(company) {
  if (company.profile.form_of_invest_id == 1) {
    localCount++;
  } else if (company.profile.form_of_invest_id == 2) {
    foreignCount++;
  } else if (company.profile.form_of_invest_id == 4) {
    jointventure++
  }
});
option = {
    title: {
        text: '',
        subtext: '',
        left: 'center',
    },
    tooltip: {
        trigger: 'item',
        textStyle: {
            fontFamily: 'Arial',
        }
    },
    legend: {
        orient: 'vertical',
        left: 'left',
        textStyle: {
            fontFamily: 'Arial',
        }
    },
    series: [
        {
            name: 'Investment',
            type: 'pie',
            radius: '50%',
            data: [
                { value: localCount, name: 'Local Company' },
                { value: foreignCount, name: 'Foreign Company' },
                { value: jointventure, name: 'Joint Venture Company' },
            ],
            emphasis: {
                itemStyle: {
                    shadowBlur: 10,
                    shadowOffsetX: 0,
                    shadowColor: 'rgba(0, 0, 0, 0.5)'
                }
            },
            label: {
                show: true,
                textStyle: {
                    fontStyle: 'italic',
                    fontFamily: 'Arial',
                    fontWeight: 'bold',
                }
            }
        }
    ],
    color: ['#16a34a', '#1d4ed8', '#c026d3']
};
let Investment_type_name = 'invesment_type.png'
$('#export_investment_type_data').on('click', () => {
    let investment_type_url = myChart.getDataURL({
        type: 'png',
        pixelRatio: 2,
        excludeComponents: ['toolbox'],
    });
    download_link(investment_type_url, Investment_type_name);
});
//permit type
var permit_MIC = 0
var permit_MIC_endorsement = 0
var permit_YRIC = 0
companies_info.forEach(function(company){
    if(company.profile.permit_type_id == 1){
        permit_MIC++
    }else if(company.profile.permit_type_id == 2){
        permit_MIC_endorsement++
    }else if(company.profile.permit_type_id == 16){
        permit_YRIC++
    }
});
permitTypeOption = {
    tooltip: {
        trigger: 'item',
        textStyle: {
            fontFamily: 'Arial',
        }
    },
    legend: {
        top: '5%',
        left: 'center',
        textStyle: {
            fontFamily: 'Arial',
        }
    },
    series: [
        {
            name: 'Number of Companies',
            type: 'pie',
            radius: ['25%', '52%'],
            avoidLabelOverlap: false,
            label: {
                show: false,
                position: 'center',
            },
            emphasis: {
                label: {
                    show: true,
                    fontSize: 40,
                    fontFamily: 'Arial',
                    fontWeight: 'bold',
                }
            },
            labelLine: {
                show: false,
            },
            data: [
                { value: permit_MIC, name: 'MIC Permit' },
                { value: permit_MIC_endorsement, name: 'MIC Endorsement' },
                { value: permit_YRIC, name: 'YRIC Endorsement' },
            ]
        }
    ],
    color: ['#16a34a', '#1d4ed8', '#c026d3',]
};

let permit_type_data_name = "permit_type_chart.png"
$('#export_permit_type_data').on('click', function () {
    var permit_type_data = myChart2.getDataURL({
        type: 'png',
        pixelRatio: 2,
        // backgroundColor: 'white',
        excludeComponents: ['toolbox']
    });
    download_link(permit_type_data, permit_type_data_name);
});

option && myChart.setOption(option);
permitTypeOption && myChart2.setOption(permitTypeOption);

//sector
var sectorInfo = JSON.parse(document.getElementById('sector_info').textContent);
var chartDomSector = document.getElementById('sectorChart');
var myChartSector = echarts.init(chartDomSector);
var sectorOption;
var sector_name = [];
sectorOption = {
    dataset: [
        {
            dimensions: ['sectors', 'companies'],
            source: sectorInfo,
        },
        {
            transform: {
                type: 'sort',
                config: { dimension: 'sectors', order: 'asc' }
            }
        }
    ],
    xAxis: {
        type: 'category',
        axisLabel: {
            interval: 0,
            rotate: -45,
            formatter: function (value) {
                return value.length > 13 ? value.substring(0, 13) + '...' : value;
            },
            textStyle: {
                fontFamily: 'Arial'
            }
        },
        name: 'Sector',
        nameTextStyle: {
            fontFamily: 'Arial'
        }
    },
    yAxis: {
        name: 'Companies',
        nameTextStyle: {
            fontFamily: 'Arial'
        },
        axisLabel: {
            textStyle: {
                fontFamily: 'Arial'
            }
        },
        minInterval: 1,
        max: Math.max(...sectorInfo.map((v) => v[1] + 1)),
    },
    tooltip: {
        textStyle: {
            fontFamily: 'Arial'
        }
    },
    series: {
        type: 'bar',
        encode: { x: 'name', y: 'score' },
        datasetIndex: 1,
        itemStyle: {
            color: function (params) {
                var colors = ['#6610f2', '#ffbf00', '#f6e84e', '#E91E63', '#f5460c', '#6610f3', '#ffbf05', '#f6e84f', '#E91E66', '#f5460d', '#E91E68', '#f5460e'];
                return colors[params.dataIndex % colors.length];
            }
        }
    }
};

let sector_data_name = "sector_chart.png"
$('#export_sector_data').on('click', function () {
    var sector_data = myChartSector.getDataURL({
        type: 'png',
        pixelRatio: 2,
        // backgroundColor: 'white',
        excludeComponents: ['toolbox']
    });
    download_link(sector_data, sector_data_name);
});

sectorOption && myChartSector.setOption(sectorOption);

//yearly
function yearly_chart(years_param, by_year_param) {
    var chartDomLine = document.getElementById('lineChart');
    var myChartLine = echarts.init(chartDomLine);
    var lineChartOption;

    lineChartOption = {
        title: {
            text: 'Investment Companies Since ' + Math.min(...years_param),
            textStyle: {
                fontFamily: 'Arial'
            }
        },
        tooltip: {
            trigger: 'axis',
            textStyle: {
                fontFamily: 'Arial'
            },
        },
        dataset:{
            source: by_year_param,
        },
        xAxis: {
            type: 'category',
        },
        yAxis: {
        },
        series: [
            // {
            //     type: 'line',
            // },
            {
                type: 'line',
            },
            {
                type: 'line',
            },
            {
                type: 'line',
            },
        ]
    };

    lineChartOption && myChartLine.setOption(lineChartOption);
    let yearly_data_name = "yearly_data_chart.png"
    $('#export_yearly_data').on('click', function () {
        var dataURL = myChartLine.getDataURL({
            type: 'png',
            pixelRatio: 2,
            // backgroundColor: 'white',
            excludeComponents: ['toolbox']
        });
        download_link(dataURL, yearly_data_name);
    });
}

yearly_chart(years, by_year);

// Yearly Filter
$(document).on('click', '#yearFilter', function (e) {
    e.preventDefault();
    let form = document.getElementById('filter_form');
    let formData = new FormData(form);
    $.ajax({
        method: "POST",
        url: "/admindashboard_filter",
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            yearly_chart(response.years, response.by_year);
        },
        error: function (error) {
            console.log(error);
        }
    });
});

// Yearly Filter Refresh
$(document).on('click', '#refreshButton', function (e) {
    e.preventDefault();
    $.ajax({
        type: "GET",
        url: "/admindashboard_getAllData",
        success: function (response) {
            yearly_chart(response.years, response.by_year);
            $("#startYear, #endYear").val('');
        }
    });
});

//foreign country
var chartDomCountry = document.getElementById('foreignChart');
var myChartCountry = echarts.init(chartDomCountry);
var CountryOption;

CountryOption = {
    dataset: [
        {
            dimensions: ['countries', 'companies'],
            source: by_country,
        },
        {
            transform: {
                type: 'sort',
                config: { dimension: 'companies', order: 'asc' }
            }
        }
    ],
    yAxis: {
        type: 'category',
        axisLabel: {
            interval: 0,
            textStyle: {
                fontFamily: 'Arial'
            }
        },
        name: 'Country',
        nameTextStyle: {
            fontFamily: 'Arial'
        }
    },
    xAxis: {
        name: 'Companies',
        nameTextStyle: {
            fontFamily: 'Arial'
        },
        axisLabel: {
            textStyle: {
                fontFamily: 'Arial'
            }
        }
    },
    tooltip: {
        textStyle: {
            fontFamily: 'Arial'
        }
    },
    series: [
        {
            type: 'bar',
            encode: { y: 'countries', x: 'companies' },
            datasetIndex: 0,
            itemStyle: {
                color: function (params) {
                    var colors = ['#6610f2', '#ffbf00', '#f6e84e', '#E91E63', '#f5460c', '#6610f3', '#ffbf05', '#f6e84f', '#E91E66', '#f5460d', '#E91E68', '#f5460e'];
                    return colors[params.dataIndex % colors.length];
                }
            }
        }
    ]
};

let foreign_country_data_name = "foreign_country_chart.png"
$('#export_foreign_country_data').on('click', function () {
    var foreign_country_data = myChartCountry.getDataURL({
        type: 'png',
        pixelRatio: 2,
        // backgroundColor: 'white',
        excludeComponents: ['toolbox']
    });
    download_link(foreign_country_data, foreign_country_data_name);
});
CountryOption && myChartCountry.setOption(CountryOption);

function download_link(url, name){
    var link = document.createElement('a');
    link.download = name;
    link.href = url;
    link.click();
}
