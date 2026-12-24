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

    var data = {"OkPercent": 36.856368563685635, "KoPercent": 63.143631436314365};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.0, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "login-page"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-2"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-3"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 1107, 699, 63.143631436314365, 9468.233965672991, 1586, 44304, 10016.0, 13559.600000000004, 17399.399999999998, 27175.440000000024, 5.529912480517924, 136.15504497580974, 2.865410697158614], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 50, 31, 62.0, 8281.9, 1586, 15425, 10042.0, 10125.4, 10691.949999999997, 15425.0, 1.3214229081875364, 19.15632205884296, 0.08620219752629632], "isController": false}, {"data": ["login-submit-1", 17, 0, 0.0, 5721.705882352941, 4035, 8064, 5640.0, 7844.0, 8064.0, 8064.0, 0.4507848960543063, 0.725999847528638, 0.3953172232976241], "isController": false}, {"data": ["login-submit-2", 17, 0, 0.0, 18233.70588235294, 6078, 26209, 17895.0, 25780.2, 26209.0, 26209.0, 0.32464432349851996, 33.39756099016518, 0.28413837964289124], "isController": false}, {"data": ["login-submit", 50, 33, 66.0, 17326.68, 3927, 44304, 10056.0, 42236.5, 43520.649999999994, 44304.0, 0.8309927038840599, 32.00073374058901, 0.8314309226927488], "isController": false}, {"data": ["student-jobs", 301, 274, 91.0299003322259, 10171.378737541523, 2984, 27204, 10018.0, 13505.000000000002, 15935.499999999998, 22684.500000000007, 1.6400767185388607, 32.278272508145896, 0.6485301289176584], "isController": false}, {"data": ["student-recommendations", 279, 256, 91.75627240143369, 10542.132616487454, 2160, 26495, 10018.0, 12547.0, 18194.0, 25798.799999999992, 1.566491676258387, 46.34476502624857, 0.6169058894331996], "isController": false}, {"data": ["login-submit-0", 17, 0, 0.0, 8050.235294117647, 3764, 12708, 7278.0, 12400.8, 12708.0, 12708.0, 0.5087535537932066, 0.8475913698937603, 0.5420411398324106], "isController": false}, {"data": ["student-recommendations-1", 52, 3, 5.769230769230769, 4304.192307692308, 1723, 10025, 3585.0, 6843.600000000001, 10009.35, 10025.0, 0.32128315549486874, 9.575460464022465, 0.27300138321666223], "isController": false}, {"data": ["student-jobs-1", 59, 5, 8.474576271186441, 4563.0847457627115, 1840, 16106, 3566.0, 8923.0, 10011.0, 16106.0, 0.32888502402532976, 9.811455293585627, 0.2803709990300679], "isController": false}, {"data": ["student-recommendations-2", 1, 0, 0.0, 2158.0, 2158, 2158, 2158.0, 2158.0, 2158.0, 2158.0, 0.4633920296570899, 0.745771547729379, 0.5692843489341983], "isController": false}, {"data": ["student-recommendations-3", 1, 0, 0.0, 7077.0, 7077, 7077, 7077.0, 7077.0, 7077.0, 7077.0, 0.1413028119259573, 14.237362229758372, 0.17331673025293204], "isController": false}, {"data": ["employer-applicants", 134, 96, 71.64179104477611, 9974.783582089556, 4066, 22229, 10021.0, 14029.5, 16601.75, 21771.90000000001, 0.7713517651867073, 27.393055666485342, 0.2696942942994802], "isController": false}, {"data": ["employer-applicants-0", 9, 0, 0.0, 6652.666666666667, 2203, 12883, 6073.0, 12883.0, 12883.0, 12883.0, 0.07181958919194982, 0.11490666695261503, 0.047178362952263915], "isController": false}, {"data": ["employer-applicants-1", 9, 1, 11.11111111111111, 4628.0, 2629, 10014, 3535.0, 10014.0, 10014.0, 10014.0, 0.07593014426727411, 2.1935127842107485, 0.05892495570741584], "isController": false}, {"data": ["student-jobs-0", 59, 0, 0.0, 6926.491525423727, 2307, 18280, 4134.0, 14464.0, 15720.0, 18280.0, 0.3261037783820831, 0.5217304209916871, 0.24369262093475713], "isController": false}, {"data": ["student-recommendations-0", 52, 0, 0.0, 5863.173076923076, 2159, 16085, 3636.0, 12715.5, 15265.399999999998, 16085.0, 0.31467663949554914, 0.5034010701275046, 0.2586945968659417], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 580, 82.97567954220315, 52.39385727190605], "isController": false}, {"data": ["500/Internal Server Error", 8, 1.1444921316165952, 0.7226738934056007], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 8, 1.1444921316165952, 0.7226738934056007], "isController": false}, {"data": ["419/unknown status", 1, 0.1430615164520744, 0.09033423667570009], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 54, 7.725321888412017, 4.878048780487805], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 48, 6.866952789699571, 4.336043360433604], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 1107, 699, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 580, "Test failed: text expected to contain /Verified jobs/", 54, "Test failed: text expected to contain /Recommendations/", 48, "500/Internal Server Error", 8, "Test failed: text expected to contain /People who applied/", 8], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 50, 31, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 30, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 50, 33, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 31, "500/Internal Server Error", 1, "419/unknown status", 1, "", "", "", ""], "isController": false}, {"data": ["student-jobs", 301, 274, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 217, "Test failed: text expected to contain /Verified jobs/", 54, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 279, 256, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 207, "Test failed: text expected to contain /Recommendations/", 48, "500/Internal Server Error", 1, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 52, 3, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 3, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs-1", 59, 5, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 3, "500/Internal Server Error", 2, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants", 134, 96, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 88, "Test failed: text expected to contain /People who applied/", 8, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 9, 1, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
