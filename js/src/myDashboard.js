/**
 * Live metrics for the custom dashboard.
 */

var myDashboardRuntime = {
    active: false,
    request: null,
    timeout: null,
    points: [],
    previousCpu: null,
    previousQuestions: null,
    previousTimestamp: null
};

function myDashboardNumber (value) {
    var number = Number(value);

    return value !== null && value !== '' && isFinite(number) ? number : null;
}

function myDashboardFormat (value, fractionDigits) {
    return value.toLocaleString(undefined, {
        maximumFractionDigits: fractionDigits,
        minimumFractionDigits: fractionDigits
    });
}

function myDashboardSetCpu (value) {
    if (value === null) {
        return;
    }

    value = Math.max(0, Math.min(100, value));
    $('#myDashboardCpu').text(myDashboardFormat(value, 0));
    $('#myDashboardCpuBar').css('width', value + '%');
    $('#myDashboardCpuBar').closest('.progress').attr('aria-valuenow', value);
}

function myDashboardSetMemory (used, total) {
    if (used === null || total === null || total <= 0) {
        return;
    }

    var percentage = Math.max(0, Math.min(100, used / total * 100));
    var gigabyte = 1024 * 1024 * 1024;
    $('#myDashboardMemoryUsed').text(myDashboardFormat(used / gigabyte, 1));
    $('#myDashboardMemoryTotal').text(myDashboardFormat(total / gigabyte, 1));
    $('#myDashboardMemoryBar').css('width', percentage + '%');
    $('#myDashboardMemoryBar').closest('.progress').attr('aria-valuenow', percentage);
}

function myDashboardPoint (data, chart, series) {
    if (!data || !data[chart] || !data[chart][series] || !data[chart][series][0]) {
        return null;
    }

    var point = data[chart][series][0];

    return point.value !== undefined ? myDashboardNumber(point.value) : null;
}

function myDashboardUpdateChart () {
    var range = Number($('#myDashboardRange').val()) || 60;
    var cutoff = Date.now() - range * 60 * 1000;
    var points = myDashboardRuntime.points.filter(function (point) {
        return point.timestamp >= cutoff;
    });
    var maxValue = 1;
    var coordinates = [];
    var chartTop = 25;
    var chartBottom = 185;
    var chartLeft = 55;
    var chartRight = 880;
    var index;

    for (index = 0; index < points.length; index++) {
        maxValue = Math.max(maxValue, points[index].qps);
    }

    var scale = Math.pow(10, Math.floor(Math.log(maxValue) / Math.LN10));
    var yMaximum = Math.max(scale, Math.ceil(maxValue / scale) * scale);

    for (index = 0; index < points.length; index++) {
        coordinates.push({
            x: points.length === 1
                ? chartRight
                : chartLeft + index * (chartRight - chartLeft) / (points.length - 1),
            y: chartBottom - points[index].qps / yMaximum * (chartBottom - chartTop)
        });
    }

    $('#myDashboardYAxisTop').text(myDashboardFormat(yMaximum, 0));
    $('#myDashboardYAxisMid').text(myDashboardFormat(yMaximum / 2, 0));

    if (coordinates.length === 0) {
        $('#myDashboardThroughputArea').attr('d', '');
        $('#myDashboardThroughputLine').attr('points', '');
        $('#myDashboardThroughputPoint').attr('visibility', 'hidden');
        $('#myDashboardXAxisStart').text('');
        $('#myDashboardXAxisEnd').text('');

        return;
    }

    var linePoints = coordinates.map(function (point) {
        return point.x + ',' + point.y;
    }).join(' ');
    var areaPath = 'M ' + coordinates[0].x + ' ' + chartBottom + ' ';
    areaPath += coordinates.map(function (point) {
        return 'L ' + point.x + ' ' + point.y;
    }).join(' ');
    areaPath += ' L ' + coordinates[coordinates.length - 1].x + ' ' + chartBottom + ' Z';

    $('#myDashboardThroughputArea').attr('d', areaPath);
    $('#myDashboardThroughputLine').attr('points', linePoints);
    $('#myDashboardThroughputPoint')
        .attr('cx', coordinates[coordinates.length - 1].x)
        .attr('cy', coordinates[coordinates.length - 1].y)
        .attr('visibility', 'visible');
    $('#myDashboardXAxisStart').text(new Date(points[0].timestamp).toLocaleTimeString());
    $('#myDashboardXAxisEnd').text(new Date(points[points.length - 1].timestamp).toLocaleTimeString());
    $('#myDashboardChartStatus').text(
        points.length === 1
            ? $('#myDashboardChartStatus').data('single-sample')
            : points.length + ' ' + $('#myDashboardChartStatus').data('samples-label')
    );
}

function myDashboardUpdateMetrics (response) {
    var data = response.message;
    var timestamp = myDashboardNumber(data.x) || Date.now();
    var questions = myDashboardPoint(data, '0', 0);
    var connections = myDashboardPoint(data, '0', 1);
    var connectionLimit = myDashboardPoint(data, '0', 2);

    if (connections !== null) {
        $('#myDashboardConnections').text(myDashboardFormat(connections, 0));
    }

    if (connectionLimit !== null && connectionLimit > 0) {
        var connectionPercentage = connections === null
            ? 0
            : Math.max(0, Math.min(100, connections / connectionLimit * 100));
        $('#myDashboardConnectionLimit').text('/ ' + myDashboardFormat(connectionLimit, 0));
        $('#myDashboardConnectionsBar')
            .css('width', connectionPercentage + '%')
            .closest('.progress')
            .attr('aria-valuemax', connectionLimit)
            .attr('aria-valuenow', connections === null ? 0 : connections);
    }

    if (questions !== null) {
        if (
            myDashboardRuntime.previousQuestions !== null
            && myDashboardRuntime.previousTimestamp !== null
        ) {
            if (
                timestamp > myDashboardRuntime.previousTimestamp
                && questions >= myDashboardRuntime.previousQuestions
            ) {
                var elapsedSeconds = (timestamp - myDashboardRuntime.previousTimestamp) / 1000;
                var qps = (questions - myDashboardRuntime.previousQuestions) / elapsedSeconds;
                myDashboardRuntime.points.push({ timestamp: timestamp, qps: qps });
                myDashboardRuntime.points = myDashboardRuntime.points.filter(function (point) {
                    return point.timestamp >= timestamp - 60 * 60 * 1000;
                });
                $('#myDashboardQps').text(myDashboardFormat(qps, 1));
                $('#myDashboardQpsStatus').text(
                    $('#myDashboardQpsStatus').data('live-label')
                );
                myDashboardUpdateChart();
            } else if (questions < myDashboardRuntime.previousQuestions) {
                myDashboardRuntime.points = [];
                $('#myDashboardQps').text('—');
                myDashboardUpdateChart();
            }
        }

        myDashboardRuntime.previousQuestions = questions;
        myDashboardRuntime.previousTimestamp = timestamp;
    }

    var cpuPoint = data['1'] && data['1'][0] && data['1'][0][0];
    if (cpuPoint) {
        if (cpuPoint.value !== undefined) {
            myDashboardSetCpu(myDashboardNumber(cpuPoint.value));
        } else if (cpuPoint.busy !== undefined && cpuPoint.idle !== undefined) {
            var busy = myDashboardNumber(cpuPoint.busy);
            var idle = myDashboardNumber(cpuPoint.idle);

            if (busy !== null && idle !== null && myDashboardRuntime.previousCpu !== null) {
                var busyDelta = busy - myDashboardRuntime.previousCpu.busy;
                var idleDelta = idle - myDashboardRuntime.previousCpu.idle;
                var totalDelta = busyDelta + idleDelta;
                if (totalDelta > 0 && busyDelta >= 0 && idleDelta >= 0) {
                    myDashboardSetCpu(busyDelta / totalDelta * 100);
                }
            }

            if (busy !== null && idle !== null) {
                myDashboardRuntime.previousCpu = { busy: busy, idle: idle };
            }
        }
    }

    var memoryUsed = myDashboardPoint(data, '2', 0);
    var memoryTotal = myDashboardPoint(data, '2', 1);
    if (memoryUsed !== null && memoryTotal !== null && memoryTotal > 0) {
        var memoryMultiplier = Number($('#myDashboard').data('memory-multiplier')) || 1;
        myDashboardSetMemory(memoryUsed * memoryMultiplier, memoryTotal * memoryMultiplier);
    }
}

function myDashboardRefresh () {
    if (!myDashboardRuntime.active) {
        return;
    }

    var requiredData = {
        '0': [
            [{ type: 'statusvar', name: 'Questions' }],
            [{ type: 'statusvar', name: 'Threads_connected' }],
            [{ type: 'servervar', name: 'max_connections' }]
        ]
    };

    if ($('#myDashboard').data('cpu-available')) {
        requiredData['1'] = [[{ type: 'cpu', name: 'loadavg' }]];
    }

    if ($('#myDashboard').data('system-info-available')) {
        requiredData['2'] = [
            [{ type: 'memory', name: 'MemUsed' }],
            [{ type: 'memory', name: 'MemTotal' }]
        ];
    }

    myDashboardRuntime.request = $.post('index.php?route=/server/status/monitor/chart', {
        ajax_request: true,
        requiredData: JSON.stringify(requiredData),
        server: CommonParams.get('server')
    }).done(function (response) {
        if (!myDashboardRuntime.active) {
            return;
        }

        if (!response || !response.message) {
            $('#myDashboardQpsStatus').text($('#myDashboardQpsStatus').data('error-label'));

            return;
        }

        myDashboardUpdateMetrics(response);
        $('#myDashboardQpsStatus').removeClass('text-danger');
    }).fail(function () {
        if (myDashboardRuntime.active) {
            $('#myDashboardQpsStatus')
                .addClass('text-danger')
                .text($('#myDashboardQpsStatus').data('error-label'));
        }
    }).always(function () {
        if (myDashboardRuntime.active) {
            myDashboardRuntime.timeout = setTimeout(myDashboardRefresh, 5000);
        }
    });
}

AJAX.registerTeardown('myDashboard.js', function () {
    myDashboardRuntime.active = false;
    clearTimeout(myDashboardRuntime.timeout);
    $('#myDashboardRange').off('change');
    if (myDashboardRuntime.request) {
        myDashboardRuntime.request.abort();
        myDashboardRuntime.request = null;
    }
});

AJAX.registerOnload('myDashboard.js', function () {
    var $dashboard = $('#myDashboard');
    if (!$dashboard.length) {
        return;
    }

    myDashboardRuntime.active = $dashboard.data('monitor-enabled') === 1;
    myDashboardRuntime.points = [];
    myDashboardRuntime.previousCpu = null;
    myDashboardRuntime.previousQuestions = null;
    myDashboardRuntime.previousTimestamp = null;

    var initialCpu = myDashboardNumber($dashboard.attr('data-initial-cpu'));
    if (initialCpu !== null) {
        myDashboardSetCpu(initialCpu);
    }

    var initialMemoryUsed = myDashboardNumber($dashboard.attr('data-initial-memory-used'));
    var initialMemoryTotal = myDashboardNumber($dashboard.attr('data-initial-memory-total'));
    myDashboardSetMemory(initialMemoryUsed, initialMemoryTotal);

    $('#myDashboardRange').on('change', myDashboardUpdateChart);
    if (myDashboardRuntime.active) {
        myDashboardRefresh();
    }
});
