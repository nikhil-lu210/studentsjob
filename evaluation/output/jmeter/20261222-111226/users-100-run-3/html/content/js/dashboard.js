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

    var data = {"OkPercent": 25.34965034965035, "KoPercent": 74.65034965034965};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.01791958041958042, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "login-page"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.09278350515463918, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.105, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0625, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.075, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.08, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.08247422680412371, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 2288, 1708, 74.65034965034965, 8342.071678321694, 1189, 27299, 10013.0, 10039.0, 12468.549999999994, 17052.850000000006, 11.967779056386652, 172.69556177424417, 4.655681777317188], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 100, 87, 87.0, 9140.490000000002, 2260, 10096, 10031.5, 10061.8, 10074.9, 10095.96, 2.6047093144405085, 19.669523435872055, 0.07221454827828713], "isController": false}, {"data": ["login-submit-1", 13, 0, 0.0, 4274.0, 3734, 5864, 4021.0, 5763.6, 5864.0, 5864.0, 0.9667583847698371, 1.5566030062467466, 0.8478017866438612], "isController": false}, {"data": ["login-submit-2", 13, 0, 0.0, 13388.76923076923, 4764, 15742, 14544.0, 15491.6, 15742.0, 15742.0, 0.5372122814992355, 54.93923754597297, 0.4701414572916236], "isController": false}, {"data": ["login-submit", 100, 87, 87.0, 11841.37, 10005, 27299, 10031.0, 23922.800000000003, 25467.649999999994, 27297.559999999998, 2.187944426211574, 36.587494701072096, 0.8013987460343508], "isController": false}, {"data": ["student-jobs", 651, 628, 96.46697388632873, 9420.13056835638, 2255, 17084, 10015.0, 10031.0, 10053.8, 16321.640000000001, 3.814110451014167, 46.119557541583184, 1.0625399591784723], "isController": false}, {"data": ["student-recommendations", 607, 586, 96.54036243822075, 9680.766062602963, 2576, 19336, 10014.0, 10032.0, 13472.400000000005, 17450.159999999996, 3.7816722841425197, 63.91099655942583, 1.1042370149086356], "isController": false}, {"data": ["login-submit-0", 13, 0, 0.0, 6305.3076923076915, 5690, 6912, 6116.0, 6901.2, 6912.0, 6912.0, 0.9786945720093353, 1.6305204490702403, 1.0427302520138524], "isController": false}, {"data": ["student-recommendations-1", 97, 6, 6.185567010309279, 2858.680412371134, 1266, 10015, 2709.0, 3867.0, 10006.1, 10015.0, 0.8433315945053034, 25.609039800143453, 0.7044291210224309], "isController": false}, {"data": ["student-jobs-1", 100, 6, 6.0, 2731.8700000000003, 1280, 10018, 2651.5, 3351.9, 4294.299999999997, 10017.95, 0.8680932332132472, 26.483862960631974, 0.7367263119058988], "isController": false}, {"data": ["employer-applicants", 317, 305, 96.21451104100946, 9511.659305993686, 2657, 17836, 10014.0, 10031.2, 10045.2, 15169.499999999996, 1.833101063429923, 20.270853602737507, 0.431795909567978], "isController": false}, {"data": ["employer-applicants-0", 40, 0, 0.0, 4068.5, 1228, 14483, 2597.0, 12257.4, 12576.699999999999, 14483.0, 0.31776547319251025, 0.5083549355929107, 0.24446064027756814], "isController": false}, {"data": ["employer-applicants-1", 40, 3, 7.5, 2811.5249999999996, 1250, 10017, 2714.0, 3290.8, 9683.74999999997, 10017.0, 0.348116688714057, 10.489853894337882, 0.28872607785629745], "isController": false}, {"data": ["student-jobs-0", 100, 0, 0.0, 4386.9800000000005, 1189, 13768, 2580.0, 12571.6, 12878.6, 13762.829999999998, 0.7891040512601992, 1.2623892418485552, 0.593423199955021], "isController": false}, {"data": ["student-recommendations-0", 97, 0, 0.0, 4006.030927835052, 1246, 13073, 2546.0, 12327.4, 12691.199999999999, 13073.0, 0.7672472434467593, 1.2274271980249316, 0.5990411386898264], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1470, 86.06557377049181, 64.24825174825175], "isController": false}, {"data": ["500/Internal Server Error", 16, 0.936768149882904, 0.6993006993006993], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 37, 2.1662763466042154, 1.617132867132867], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 94, 5.503512880562061, 4.108391608391608], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 91, 5.327868852459017, 3.977272727272727], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 2288, 1708, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1470, "Test failed: text expected to contain /Verified jobs/", 94, "Test failed: text expected to contain /Recommendations/", 91, "Test failed: text expected to contain /People who applied/", 37, "500/Internal Server Error", 16], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 100, 87, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 83, "500/Internal Server Error", 4, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 100, 87, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 87, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs", 651, 628, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 530, "Test failed: text expected to contain /Verified jobs/", 94, "500/Internal Server Error", 4, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 607, 586, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 492, "Test failed: text expected to contain /Recommendations/", 91, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 97, 6, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 5, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs-1", 100, 6, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 4, "500/Internal Server Error", 2, "", "", "", "", "", ""], "isController": false}, {"data": ["employer-applicants", 317, 305, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 267, "Test failed: text expected to contain /People who applied/", 37, "500/Internal Server Error", 1, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 40, 3, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 2, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
