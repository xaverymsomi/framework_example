
var app = angular.module("mxdashboard.modal", ['angularUtils.directives.dirPagination']);

app.controller("DashboardController", function ($scope, $http) {
    $('#loader').css('display', '');

    var url = app_url + '/dashboard/fetch_dashboard_data';
    fetchData(url);
    setInterval(function () {
        fetchData(url)
    }, 120000);

    function fetchData(url) {
        $http({
            method: 'GET',
            url: url
        }).then(function successCallback(response) {

            updateSuperDash(response);
        }, function errorCallback(response) {
            console.log('Fetch Super Data Error: ', response);
        });
    }
    let updateSuperDash = function (e) {
        let data = e.data;

        $scope.insurance_summary = data.insurance_summary; // SUMMARY
        $scope.insurance_application_summary = data.insurance_application_summary; // SUMMARY
        $scope.income_summary_by_month_yearly = data.income_summary_by_month_yearly; // BAR CHARTCHART
        $scope.allApplicationToday = data.allApplicationToday;
        $scope.getTotalApplicationsToday = data.getTotalApplicationsToday;
        $scope.getArrivedVisitors = data.getArrivedVisitors;
        $scope.getExpectedVisitorsNextMonth = data.getExpectedVisitorsNextMonth;
        $scope.getDepartedVisitors = data.getDepartedVisitors;
        $scope.getExpectedVisitors = data.getExpectedVisitors;
        $scope.getIndividualApplicationDetails = data.getIndividualApplicationDetails;
        $scope.getFamilyApplicationDetails = data.getFamilyApplicationDetails;
        $scope.getGroupApplicationDetails = data.getGroupApplicationDetails;
        $scope.getTodayDepartedVisitors = data.getTodayDepartedVisitors;
        $scope.getTodayArrivedVisitors = data.getTodayArrivedVisitors;
        $scope.getTotalPaidApplications = data.getTotalPaidApplications;
        $scope.getTotalApplications = data.getTotalApplications;
        $scope.payment_summary = data.payment_summary;
        $scope.payment_summary_by_today = data.payment_summary_by_today;
        $scope.payment_summary_by_monthly = data.payment_summary_by_monthly;
        $scope.vistor_summary = data.vistor_summary;
        $scope.Insurance_status = data.Insurance_status;
        $scope.getTop5Applications = data.getTop5Applications;
        $scope.getApplication_Types = data.getApplication_Types;
        $scope.getPercentageForSentAXA = data.getPercentageForSentAXA;
        $scope.getPercentageForSentZIC = data.getPercentageForSentZIC;

        $scope.application_summary_by_month_labels = [];
        $scope.income_summary_by_month = [];

        $scope.insurance_line_chart_labels = [];
        $scope.insurance_line_chart_datasets = [];


        //vistors Doughnut Chart Variable
        $scope.vistor_doughnut_chart_labels = [];
        $scope.vistor_doughnut_chart_colors = [];
        $scope.vistor_doughnut_chart_counts =[];
        var percentageDataAXA = 0;
        $scope.axaLables = ['Sent', 'Pending'];
        if (data.getPercentageForSentAXA && data.getPercentageForSentAXA.length > 0) {
            percentageDataAXA = data.getPercentageForSentAXA[0];
            // Assign the values to the scope variables
            $scope.axaDataSuccess = percentageDataAXA.percentage_success_axa;
            $scope.axaDataSuccessValue = percentageDataAXA.sent_axa;
            $scope.axaDataFailed = percentageDataAXA.percentage_failed_axa;
            $scope.axaDataFailedValue = percentageDataAXA.failed_axa;
        }

        var percentageDataZIC = 0;
        if (data.getPercentageForSentZIC && data.getPercentageForSentZIC.length > 0) {
            percentageDataZIC = data.getPercentageForSentZIC[0];

            // Assign the values to the scope variables
            $scope.zicDataSuccess = percentageDataZIC.percentage_success_zic;
            $scope.zicDataSuccessValue = percentageDataZIC.sent_zic;
            $scope.zicDataFailed = percentageDataZIC.percentage_failed_zic;
            $scope.zicDataFailedValue = percentageDataZIC.failed_zic;

        }

        angular.forEach($scope.vistor_summary,(value,key) =>{
            if(key >= 0){
                $scope.vistor_doughnut_chart_labels.push(value.status_name);
                $scope.vistor_doughnut_chart_colors.push(value.applicant_color);
                $scope.vistor_doughnut_chart_counts.push(value.applicant);
            }
        });

        //Insurance Application Doughnut Chart Variable
        $scope.insurance_doughnut_chart_labels = [];
        $scope.insurance_doughnut_chart_colors = [];
        $scope.insurance_doughnut_chart_applications = [];

        angular.forEach($scope.insurance_application_summary, (value, key) => {
            if (key >= 0) {
                $scope.insurance_doughnut_chart_labels.push(value.status_name);
                $scope.insurance_doughnut_chart_colors.push(value.insurance_application_color);
                $scope.insurance_doughnut_chart_applications.push(value.insurance_application);
            }
        });

        angular.forEach($scope.income_summary_by_month_yearly, (value, key) => {
            if (key >= 0) {
                // console.log(value.insurance_applications);
                $scope.application_summary_by_month_labels.push(value.MonthName);
                $scope.income_summary_by_month.push(value.total_payments);
            }
        });


        var statusData = {};

        angular.forEach($scope.Insurance_status, function(value) {
            // Ensure the month is added to labels
            if ($scope.insurance_line_chart_labels.indexOf(value.MonthName) === -1) {
                $scope.insurance_line_chart_labels.push(value.MonthName);
            }

            // Initialize status data if not already present
            if (!statusData[value.StatusName]) {
                statusData[value.StatusName] = {
                    label: value.StatusName,
                    data: new Array($scope.insurance_line_chart_labels.length).fill(0),
                    backgroundColor: value.Color, // Use color from the query
                    borderColor: value.Color,     // Use color from the query
                    fill: true,
                    tension: 0.1
                };
            }

            // Update data for the specific month
            var monthIndex = $scope.insurance_line_chart_labels.indexOf(value.MonthName);
            if (monthIndex !== -1) {
                statusData[value.StatusName].data[monthIndex] = value.ApplicationCount;
            }
        });

// Convert statusData object to array of datasets
        angular.forEach(statusData, function(dataset) {
            $scope.insurance_line_chart_datasets.push(dataset);
        });

        $scope.drawSummaryLineChart();
    }


    $scope.drawSummaryLineChart = function () {

        // BAR CHART
        let element10 = document.getElementById('yearly_income_summary_chart');
        if (element10 !== null) {

            let config10 = {
                data: {
                    labels: $scope.application_summary_by_month_labels,
                    borderColor: 'rgb(75, 192, 192)',
                    datasets: [
                        {
                            label: 'Income',
                            fill: true,
                            backgroundColor: 'rgba(112,120,133,0.95)',
                            borderColor: 'rgb(29,54,91)',
                            lineTension: 0.3,
                            data: $scope.income_summary_by_month,
                            type: 'bar',
                            maintainAspectRatio: false,
                            pointStyle: 'circle',
                            pointRadius: 5,
                            pointHoverRadius: 7,
                        },
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    title: {
                        display: false,
                        text: ''
                    },
                    interaction: {
                        mode: 'point',
                        intersect: false
                    },
                    hover: {
                        mode: 'nearest',
                        intersect: true
                    },
                    scales: {
                        xAxes: [{
                            display: true,
                            scaleLabel: {
                                display: false,
                                labelString: 'Month',
                            },
                        }],
                        yAxes: [{
                            ticks: {beginAtZero: true, maximumValue: 500},
                            display: true,
                            scaleLabel: {
                                display: false,
                                labelString: 'Value'
                            },
                        }]
                    },
                    legend: {
                        display: false,
                        position: 'bottom'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                    },
                    animation: {duration: 0}
                }
            };

            let ctx10 = element10.getContext('2d');
            new Chart(ctx10, config10);
        }

        // pie chart vistors
        var element12 = document.getElementById('vistor_monthly_summary_pie_chart');
        if (element12 !== null) {
            var config12 = {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: $scope.vistor_doughnut_chart_counts,
                        backgroundColor: $scope.vistor_doughnut_chart_colors,
                        label: 'Visitors Summary',
                        hoverOffset: 4
                    }],
                    labels: $scope.vistor_doughnut_chart_labels,
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            enabled: false
                        },
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                generateLabels: (chart) => {
                                    const data = chart.data;
                                    return data.labels.map((label, i) => ({
                                        text: `${label}: ${data.datasets[0].data[i]}`,
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        strokeStyle: data.datasets[0].backgroundColor[i],
                                        lineWidth: 1,
                                        hidden: false,
                                        index: i
                                    }));
                                }
                            }
                        },
                        animation: {
                            animateScale: true,
                            animateRotate: true,
                            duration: 0
                        }
                    }
                },
                // Remove the ChartDataLabels plugin to prevent labels from being displayed
                plugins: []
            };

            var ctx12 = element12.getContext('2d');
            new Chart(ctx12, config12);
        }


        var element12 = document.getElementById('insurance_monthly_summary_doughnut_chart');
        if (element12 !== null) {
            var config12 = {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: $scope.insurance_doughnut_chart_applications,
                        backgroundColor: $scope.insurance_doughnut_chart_colors,
                        label: 'Insurance Application Summary',
                        hoverOffset: 4
                    }],
                    labels: $scope.insurance_doughnut_chart_labels,
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            enabled: false
                        },
                        legend: {
                            display: true,
                            position: 'right',
                            labels: {
                                generateLabels: (chart) => {
                                    const data = chart.data;
                                    return data.labels.map((label, i) => ({
                                        text: `${label}: ${data.datasets[0].data[i]}`,
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        strokeStyle: data.datasets[0].backgroundColor[i],
                                        lineWidth: 1,
                                        hidden: false,
                                        index: i
                                    }));
                                }
                            }
                        },
                        animation: {
                            animateScale: true,
                            animateRotate: true,
                            duration: 0
                        }
                    }
                },
                plugins: []
            };

            var ctx12 = element12.getContext('2d');
            new Chart(ctx12, config12);
        }


        var element12 = document.getElementById('AXAdonutChart');
        if (element12 !== null) {
            var data = {
                labels: $scope.axaLables,
                datasets: [{
                    label: 'Application Status',
                    data: [$scope.axaDataSuccessValue, $scope.axaDataFailedValue],
                    backgroundColor: ['rgb(82,148,207)', 'rgb(203,64,64)'], // Colors for each segment
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            };

            // Configuration for the donut chart
            var donutChartConfig = {
                type: 'doughnut',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(tooltipItem) {
                                    var value = tooltipItem.raw;
                                    // Get the label for the current segment
                                    var label = data.labels[tooltipItem.dataIndex];
                                    // Return the label and its corresponding value
                                    return `${label}: ${value}`;
                                }
                            }
                        },
                        legend: {
                            display: true,
                            position: 'bottom'
                        },
                        // Plugin to draw text in the center
                        centerText: {
                            display: true,
                            text: `${$scope.axaDataSuccess}% sent`
                        }
                    }
                },
                plugins: [{
                    id: 'centerText',
                    beforeDraw: function(chart) {
                        if (chart.config.options.plugins.centerText.display) {
                            var ctx = chart.ctx;
                            var centerText = chart.config.options.plugins.centerText.text;
                            var centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                            var centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;

                            ctx.save();

                            // Draw the percentage text
                            // Larger font size for percentage
                            ctx.font = 'bold 20px Arial';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillStyle = '#000'; // Text color
                            // Split the centerText for proper formatting
                            ctx.fillText($scope.axaDataSuccess + '%', centerX, centerY - 10); // Percentage text

                            // Draw the word 'sent' with smaller font size

                            ctx.font = '15px Arial'; // Smaller font size for 'sent'
                            ctx.fillText('sent', centerX, centerY + 15); // 'sent' text

                            ctx.restore();
                        }
                    }
                }]
            };

            var ctxDonutChart = document.getElementById('AXAdonutChart').getContext('2d');
            new Chart(ctxDonutChart, donutChartConfig);
        }

        var element12 = document.getElementById('ZicdonutChart');
        if (element12 !== null) {
            var data = {
                labels: $scope.axaLables,
                datasets: [{
                    label: 'Application Status',
                    data: [$scope.zicDataSuccessValue, $scope.zicDataFailedValue],
                    backgroundColor: ['rgb(42,162,107)', 'rgb(146,15,15)'], // Colors for each segment
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            };

            // Configuration for the donut chart
            var donutChartConfig = {
                type: 'doughnut',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(tooltipItem) {
                                    var value = tooltipItem.raw;
                                    // Get the label for the current segment
                                    var label = data.labels[tooltipItem.dataIndex];
                                    // Return the label and its corresponding value
                                    return `${label}: ${value}`;
                                }
                            }
                        },
                        legend: {
                            display: true,
                            position: 'bottom'
                        },
                        // Plugin to draw text in the center
                        centerText: {
                            display: true,
                            text: `${$scope.zicDataSuccess}% sent`
                        }
                    }
                },
                plugins: [{
                    id: 'centerText',
                    beforeDraw: function(chart) {
                        if (chart.config.options.plugins.centerText.display) {
                            var ctx = chart.ctx;
                            var centerText = chart.config.options.plugins.centerText.text;
                            var centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                            var centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;

                            ctx.save();

                            // Draw the percentage text
                            // Larger font size for percentage
                            ctx.font = 'bold 20px Arial';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillStyle = '#000'; // Text color
                            ctx.fillText($scope.zicDataSuccess + '%', centerX, centerY - 10); // Percentage text

                            // Draw the word 'sent' with smaller font size

                            ctx.font = '15px Arial'; // Smaller font size for 'sent'
                            ctx.fillText('sent', centerX, centerY + 15); // 'sent' text

                            ctx.restore();
                        }
                    }
                }]
            };

            // Create the donut chart
            var ctxDonutChart = document.getElementById('ZicdonutChart').getContext('2d');
            new Chart(ctxDonutChart, donutChartConfig);
        }

        var element12 = document.getElementById('line_graph');
        if (element12 !== null) {
            var config12 = {
                type: 'line',
                data: {
                    labels: $scope.insurance_line_chart_labels,
                    datasets: $scope.insurance_line_chart_datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            enabled: true
                        },
                        legend: {
                            display: true,
                            position: 'right'
                        },
                        animation: {
                            animateScale: true,
                            animateRotate: true,
                            duration: 1000
                        }
                    }
                },
                plugins: []
            };

            // Set `fill` property to false for each dataset
            config12.data.datasets.forEach(function(dataset) {
                dataset.fill = false;
            });

            var ctx12 = element12.getContext('2d');
            new Chart(ctx12, config12);
        }


    }

});

