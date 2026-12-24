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

    var data = {"OkPercent": 38.7906976744186, "KoPercent": 61.2093023255814};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [4.6511627906976747E-4, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "login-page"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.02, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 1075, 658, 61.2093023255814, 10050.908837209287, 1473, 50117, 10020.0, 14609.8, 19322.399999999983, 28498.92000000001, 5.6304831740212125, 142.81898569464448, 3.097625049103051], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 50, 34, 68.0, 8499.139999999998, 1913, 15128, 10023.0, 10147.7, 12729.899999999987, 15128.0, 1.328374070138151, 16.72282852351222, 0.06932452178533476], "isController": false}, {"data": ["login-submit-1", 16, 0, 0.0, 5248.625, 2814, 10577, 3645.0, 9282.000000000002, 10577.0, 10577.0, 0.42544139544777704, 0.6850842490294619, 0.3730921612422889], "isController": false}, {"data": ["login-submit-2", 16, 0, 0.0, 18375.25, 4147, 26172, 18222.5, 25890.6, 26172.0, 26172.0, 0.2643186361158376, 27.10527599615086, 0.23132720478912328], "isController": false}, {"data": ["login-submit", 50, 34, 68.0, 16842.880000000005, 10005, 50117, 10086.5, 37485.899999999994, 47877.7, 50117.0, 0.7433286255853713, 26.91579886921133, 0.6702007684159667], "isController": false}, {"data": ["student-jobs", 272, 245, 90.07352941176471, 10607.132352941178, 3853, 27109, 10028.0, 12769.500000000002, 15539.649999999985, 26846.309999999998, 1.6475562258848042, 35.50499401284428, 0.6965238437577608], "isController": false}, {"data": ["student-recommendations", 251, 222, 88.44621513944223, 11753.45019920319, 3487, 30810, 10027.0, 17031.000000000004, 25725.8, 28698.839999999993, 1.617924801949245, 63.868812827533084, 0.7267958622862373], "isController": false}, {"data": ["login-submit-0", 16, 0, 0.0, 7594.937499999999, 3885, 15463, 4933.5, 15121.4, 15463.0, 15463.0, 0.4602859526480826, 0.7668435890797157, 0.49040231869048645], "isController": false}, {"data": ["student-recommendations-1", 53, 2, 3.7735849056603774, 5854.207547169813, 2131, 10474, 5319.0, 8886.4, 10168.8, 10474.0, 0.4551739537440205, 14.166257721317601, 0.38989030737124164], "isController": false}, {"data": ["student-jobs-1", 56, 0, 0.0, 5760.214285714285, 1504, 10948, 5358.5, 8955.100000000002, 10659.3, 10948.0, 0.47980533612077386, 15.357527602194253, 0.41889254930856623], "isController": false}, {"data": ["employer-applicants", 136, 120, 88.23529411764706, 10692.00735294118, 5919, 26575, 10026.0, 13113.599999999999, 17509.45, 26303.42, 0.769862160708726, 16.62055697369166, 0.3170573469474399], "isController": false}, {"data": ["employer-applicants-0", 25, 0, 0.0, 6938.5199999999995, 2843, 18991, 4754.0, 15623.200000000008, 18697.6, 18991.0, 0.20060985395602632, 0.32094442103996146, 0.150770843363826], "isController": false}, {"data": ["employer-applicants-1", 25, 1, 4.0, 5366.12, 1473, 10031, 4894.0, 8985.6, 9719.9, 10031.0, 0.2148763171918244, 6.636438269257216, 0.1800932133463978], "isController": false}, {"data": ["student-jobs-0", 56, 0, 0.0, 7404.821428571429, 3113, 19504, 5631.0, 14170.200000000003, 19211.3, 19504.0, 0.43768122738321336, 0.7002258503520989, 0.3240706479049919], "isController": false}, {"data": ["student-recommendations-0", 53, 0, 0.0, 7426.8867924528295, 3072, 19517, 5673.0, 14736.2, 19263.7, 19517.0, 0.4146423514133045, 0.6633574735372122, 0.3081931348330869], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 519, 78.87537993920972, 48.27906976744186], "isController": false}, {"data": ["500/Internal Server Error", 8, 1.21580547112462, 0.7441860465116279], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 24, 3.6474164133738602, 2.2325581395348837], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 51, 7.750759878419453, 4.744186046511628], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 56, 8.51063829787234, 5.209302325581396], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 1075, 658, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 519, "Test failed: text expected to contain /Verified jobs/", 56, "Test failed: text expected to contain /Recommendations/", 51, "Test failed: text expected to contain /People who applied/", 24, "500/Internal Server Error", 8], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 50, 34, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 34, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 50, 34, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 34, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs", 272, 245, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 188, "Test failed: text expected to contain /Verified jobs/", 56, "500/Internal Server Error", 1, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 251, 222, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 168, "Test failed: text expected to contain /Recommendations/", 51, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 53, 2, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants", 136, 120, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 93, "Test failed: text expected to contain /People who applied/", 24, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 25, 1, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
