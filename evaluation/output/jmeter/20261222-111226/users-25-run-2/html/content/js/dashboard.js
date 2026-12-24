/*
   Licensed to the Apache Software Foundation (ASF) under one or more
   contributor license agreements.  See the NOTICE file distributed with
   this work for additional information regarding copyright ownership.
   The ASF licenses this file to You under the Apache License, Version 2.0
   (the "License"); you may not use this file except in compliance with
   the License.  You may obtain a copy of the License at

       http://www.apache.org/licenses/LICENSE-2.0

   Unless required by applicable law or agreed to in writing, software
   distributed under the License is distributed on an "AS IS" BASIS,
   WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
   See the License for the specific language governing permissions and
   limitations under the License.
*/
var showControllersOnly = false;
var seriesFilter = "";
var filtersOnlySampleSeries = true;

/*
 * Add header in statistics table to group metrics by category
 * format
 *
 */
function summaryTableHeader(header) {
    var newRow = header.insertRow(-1);
    newRow.className = "tablesorter-no-sort";
    var cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 1;
    cell.innerHTML = "Requests";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 3;
    cell.innerHTML = "Executions";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 7;
    cell.innerHTML = "Response Times (ms)";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 1;
    cell.innerHTML = "Throughput";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 2;
    cell.innerHTML = "Network (KB/sec)";
    newRow.appendChild(cell);
}

/*
 * Populates the table identified by id parameter with the specified data and
 * format
 *
 */
function createTable(table, info, formatter, defaultSorts, seriesIndex, headerCreator) {
    var tableRef = table[0];

    // Create header and populate it with data.titles array
    var header = tableRef.createTHead();

    // Call callback is available
    if(headerCreator) {
        headerCreator(header);
    }

    var newRow = header.insertRow(-1);
    for (var index = 0; index < info.titles.length; index++) {
        var cell = document.createElement('th');
        cell.innerHTML = info.titles[index];
        newRow.appendChild(cell);
    }

    var tBody;

    // Create overall body if defined
    if(info.overall){
        tBody = document.createElement('tbody');
        tBody.className = "tablesorter-no-sort";
        tableRef.appendChild(tBody);
        var newRow = tBody.insertRow(-1);
        var data = info.overall.data;
        for(var index=0;index < data.length; index++){
            var cell = newRow.insertCell(-1);
            cell.innerHTML = formatter ? formatter(index, data[index]): data[index];
        }
    }

    // Create regular body
    tBody = document.createElement('tbody');
    tableRef.appendChild(tBody);

    var regexp;
    if(seriesFilter) {
        regexp = new RegExp(seriesFilter, 'i');
    }
    // Populate body with data.items array
    for(var index=0; index < info.items.length; index++){
        var item = info.items[index];
        if((!regexp || filtersOnlySampleSeries && !info.supportsControllersDiscrimination || regexp.test(item.data[seriesIndex]))
                &&
                (!showControllersOnly || !info.supportsControllersDiscrimination || item.isController)){
            if(item.data.length > 0) {
                var newRow = tBody.insertRow(-1);
                for(var col=0; col < item.data.length; col++){
                    var cell = newRow.insertCell(-1);
                    cell.innerHTML = formatter ? formatter(col, item.data[col]) : item.data[col];
                }
            }
        }
    }

    // Add support of columns sort
    table.tablesorter({sortList : defaultSorts});
}

$(document).ready(function() {

    // Customize table sorter default options
    $.extend( $.tablesorter.defaults, {
        theme: 'blue',
        cssInfoBlock: "tablesorter-no-sort",
        widthFixed: true,
        widgets: ['zebra']
    });

    var data = {"OkPercent": 64.64646464646465, "KoPercent": 35.35353535353536};
    var dataset = [
        {
            "label" : "FAIL",
            "data" : data.KoPercent,
            "color" : "#FF6347"
        },
        {
            "label" : "PASS",
            "data" : data.OkPercent,
            "color" : "#9ACD32"
        }];
    $.plot($("#flot-requests-summary"), dataset, {
        series : {
            pie : {
                show : true,
                radius : 1,
                label : {
                    show : true,
                    radius : 3 / 4,
                    formatter : function(label, series) {
                        return '<div style="font-size:8pt;text-align:center;padding:2px;color:white;">'
                            + label
                            + '<br/>'
                            + Math.round10(series.percent, -2)
                            + '%</div>';
                    },
                    background : {
                        opacity : 0.5,
                        color : '#000'
                    }
                }
            }
        },
        legend : {
            show : true
        }
    });

    // Creates APDEX table
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.008417508417508417, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.1, 500, 1500, "login-page"], "isController": false}, {"data": [0.1, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.016129032258064516, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.022727272727272728, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
        switch(index){
            case 0:
                item = item.toFixed(3);
                break;
            case 1:
            case 2:
                item = formatDuration(item);
                break;
        }
        return item;
    }, [[0, 0]], 3);

    // Create statistics table
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 594, 210, 35.35353535353536, 9373.693602693616, 898, 33364, 9478.0, 15806.5, 18604.5, 30369.199999999997, 3.1544736171297476, 192.36510198435775, 2.6953330369376114], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 25, 9, 36.0, 6238.080000000001, 918, 11418, 6123.0, 10060.2, 11013.9, 11418.0, 0.6630244523418024, 14.663718141675064, 0.0735283757889991], "isController": false}, {"data": ["login-submit-1", 15, 1, 6.666666666666667, 4219.266666666667, 924, 6916, 4825.0, 6712.6, 6916.0, 6916.0, 0.36035170326238414, 0.8579701914068131, 0.3160115522750204], "isController": false}, {"data": ["login-submit-2", 14, 0, 0.0, 10879.214285714284, 3363, 16293, 11426.5, 16258.5, 16293.0, 16293.0, 0.2496745314144062, 25.63864501966187, 0.21851746272715925], "isController": false}, {"data": ["login-submit", 25, 11, 44.0, 15786.159999999996, 2489, 32120, 10081.0, 30394.0, 31603.1, 32120.0, 0.42660660045732224, 26.285049065091638, 0.7300305450325928], "isController": false}, {"data": ["student-jobs", 127, 70, 55.118110236220474, 9301.677165354327, 2672, 26930, 10013.0, 14352.0, 16827.99999999999, 26152.439999999995, 0.7125904064009696, 45.71319950111658, 0.6130125162717494], "isController": false}, {"data": ["student-recommendations", 123, 62, 50.40650406504065, 13548.040650406503, 4242, 33364, 12309.0, 20325.4, 24851.799999999996, 33131.920000000006, 0.7084478081315985, 98.40957764379186, 0.596211658142254], "isController": false}, {"data": ["login-submit-0", 15, 0, 0.0, 5762.333333333334, 1601, 9480, 5857.0, 9477.6, 9480.0, 9480.0, 0.41307520722606234, 0.6881897495387327, 0.4401025889488613], "isController": false}, {"data": ["student-recommendations-1", 28, 1, 3.5714285714285716, 5504.249999999999, 1780, 12216, 5339.0, 7336.500000000005, 11225.099999999993, 12216.0, 0.16757736987317987, 5.195775161293219, 0.15159813824534524], "isController": false}, {"data": ["student-jobs-1", 31, 2, 6.451612903225806, 5614.419354838709, 903, 10029, 5706.0, 9173.800000000001, 10020.6, 10029.0, 0.17664220267128594, 5.334000222939554, 0.1582901996341797], "isController": false}, {"data": ["employer-applicants", 88, 51, 57.95454545454545, 10066.488636363634, 3194, 20729, 10016.0, 14448.7, 16361.5, 20729.0, 0.5056628492952324, 27.839132594280265, 0.39114911343799025], "isController": false}, {"data": ["employer-applicants-0", 22, 0, 0.0, 6422.954545454546, 4119, 12820, 5157.0, 11420.599999999999, 12667.599999999999, 12820.0, 0.18051578282310274, 0.28879480329933616, 0.14382447558113773], "isController": false}, {"data": ["employer-applicants-1", 22, 3, 13.636363636363637, 5849.136363636364, 898, 10034, 5687.0, 10008.5, 10030.4, 10034.0, 0.19825356631131216, 5.586714744095198, 0.14948220336310142], "isController": false}, {"data": ["student-jobs-0", 31, 0, 0.0, 6920.225806451613, 2092, 19681, 5081.0, 15271.2, 18155.799999999996, 19681.0, 0.17482517482517482, 0.2796905400547034, 0.16174522931705393], "isController": false}, {"data": ["student-recommendations-0", 28, 0, 0.0, 6038.6785714285725, 2404, 15408, 5265.5, 11371.800000000001, 13922.99999999999, 15408.0, 0.1666755957164372, 0.26664491140894453, 0.14200444517861074], "isController": false}]}, function(index, item){
        switch(index){
            // Errors pct
            case 3:
                item = item.toFixed(2) + '%';
                break;
            // Mean
            case 4:
            // Mean
            case 7:
            // Median
            case 8:
            // Percentile 1
            case 9:
            // Percentile 2
            case 10:
            // Percentile 3
            case 11:
            // Throughput
            case 12:
            // Kbytes/s
            case 13:
            // Sent Kbytes/s
                item = item.toFixed(2);
                break;
        }
        return item;
    }, [[0, 0]], 0, summaryTableHeader);

    // Create error table
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 126, 60.0, 21.21212121212121], "isController": false}, {"data": ["500/Internal Server Error", 7, 3.3333333333333335, 1.1784511784511784], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 19, 9.047619047619047, 3.1986531986531985], "isController": false}, {"data": ["419/unknown status", 2, 0.9523809523809523, 0.3367003367003367], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 29, 13.80952380952381, 4.882154882154882], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 27, 12.857142857142858, 4.545454545454546], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 594, 210, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 126, "Test failed: text expected to contain /Verified jobs/", 29, "Test failed: text expected to contain /Recommendations/", 27, "Test failed: text expected to contain /People who applied/", 19, "500/Internal Server Error", 7], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 25, 9, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 8, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": ["login-submit-1", 15, 1, "500/Internal Server Error", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 25, 11, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 8, "419/unknown status", 2, "500/Internal Server Error", 1, "", "", "", ""], "isController": false}, {"data": ["student-jobs", 127, 70, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 38, "Test failed: text expected to contain /Verified jobs/", 29, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 123, 62, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 35, "Test failed: text expected to contain /Recommendations/", 27, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 28, 1, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs-1", 31, 2, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 2, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["employer-applicants", 88, 51, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 31, "Test failed: text expected to contain /People who applied/", 19, "500/Internal Server Error", 1, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 22, 3, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 3, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
