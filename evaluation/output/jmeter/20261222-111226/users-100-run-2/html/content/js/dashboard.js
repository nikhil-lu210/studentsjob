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

    var data = {"OkPercent": 27.029520295202953, "KoPercent": 72.97047970479704};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.0013837638376383763, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "login-page"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.012195121951219513, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.00819672131147541, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.006097560975609756, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.011494252873563218, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 2168, 1582, 72.97047970479704, 9263.75046125458, 863, 44434, 10015.0, 10619.6, 13853.149999999985, 25741.649999999972, 11.45320457282928, 156.3708398846095, 4.637144803068804], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 100, 78, 78.0, 10200.900000000003, 5847, 19241, 10046.0, 10295.2, 17738.199999999997, 19240.92, 2.644453259288642, 25.738690830358326, 0.09488009057252414], "isController": false}, {"data": ["login-submit-1", 22, 0, 0.0, 7856.318181818183, 5495, 13048, 6028.5, 12820.8, 13022.199999999999, 13048.0, 0.7697690692792163, 1.2395304846046187, 0.6750513908327502], "isController": false}, {"data": ["login-submit-2", 22, 0, 0.0, 20925.954545454548, 7265, 25582, 24070.0, 25211.2, 25540.6, 25582.0, 0.5397316061921935, 55.31345737193641, 0.4723609884448369], "isController": false}, {"data": ["login-submit", 100, 78, 78.0, 16795.710000000003, 10006, 44434, 10038.5, 43021.7, 43828.0, 44429.1, 1.698975517762789, 44.10243455227747, 1.05313253920386], "isController": false}, {"data": ["student-jobs", 595, 574, 96.47058823529412, 9895.267226890752, 1998, 20289, 10016.0, 10089.2, 12474.599999999993, 14140.04, 3.6304838611263652, 41.77985114825493, 0.8993324886356704], "isController": false}, {"data": ["student-recommendations", 554, 547, 98.73646209386281, 9993.148014440425, 3337, 20615, 10015.0, 10046.0, 11692.0, 20233.9, 3.6384174854200597, 40.36899803753678, 0.9220083005503599], "isController": false}, {"data": ["login-submit-0", 22, 0, 0.0, 11937.863636363638, 9645, 13094, 12494.5, 12842.5, 13061.0, 13094.0, 0.7803909048987265, 1.3001434411691675, 0.8314516379340925], "isController": false}, {"data": ["student-recommendations-1", 87, 8, 9.195402298850574, 4061.839080459771, 1534, 10021, 4884.0, 5655.6, 10006.2, 10021.0, 0.7430816535702084, 22.10278395381363, 0.6144303040655962], "isController": false}, {"data": ["student-jobs-1", 82, 7, 8.536585365853659, 3948.231707317072, 863, 10038, 3666.0, 5619.700000000001, 10009.85, 10038.0, 0.6923804377195353, 20.502296082878782, 0.5558470525280329], "isController": false}, {"data": ["employer-applicants", 293, 286, 97.61092150170649, 9850.62116040956, 3353, 21655, 10015.0, 10090.0, 13540.0, 20026.260000000002, 1.8109447816359074, 21.544660957761103, 0.6392436137928477], "isController": false}, {"data": ["employer-applicants-0", 61, 0, 0.0, 5136.95081967213, 1163, 15652, 4421.0, 12178.0, 14690.0, 15652.0, 0.46993929308804044, 0.7518095792502543, 0.36522161537780035], "isController": false}, {"data": ["employer-applicants-1", 61, 4, 6.557377049180328, 3771.9180327868858, 1600, 10019, 2570.0, 5513.400000000001, 10009.8, 10019.0, 0.5212071499367716, 15.723226987849893, 0.4251996981697939], "isController": false}, {"data": ["student-jobs-0", 82, 0, 0.0, 5391.231707317074, 1171, 15110, 4780.5, 11689.0, 13882.049999999988, 15110.0, 0.6180469715698392, 0.9887662190222799, 0.46619237135955266], "isController": false}, {"data": ["student-recommendations-0", 87, 0, 0.0, 5925.632183908043, 1194, 15024, 4560.0, 14312.2, 14822.999999999998, 15024.0, 0.6681360540038245, 1.068899190653007, 0.4778078753657469], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1364, 86.21997471554994, 62.91512915129151], "isController": false}, {"data": ["500/Internal Server Error", 7, 0.4424778761061947, 0.32287822878228783], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 57, 3.6030341340075855, 2.629151291512915], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 75, 4.740834386852086, 3.459409594095941], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 79, 4.993678887484197, 3.643911439114391], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 2168, 1582, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1364, "Test failed: text expected to contain /Recommendations/", 79, "Test failed: text expected to contain /Verified jobs/", 75, "Test failed: text expected to contain /People who applied/", 57, "500/Internal Server Error", 7], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 100, 78, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 78, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 100, 78, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 78, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs", 595, 574, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 498, "Test failed: text expected to contain /Verified jobs/", 75, "500/Internal Server Error", 1, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 554, 547, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 465, "Test failed: text expected to contain /Recommendations/", 79, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 87, 8, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 5, "500/Internal Server Error", 3, "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs-1", 82, 7, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 7, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["employer-applicants", 293, 286, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 229, "Test failed: text expected to contain /People who applied/", 57, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 61, 4, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 4, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
