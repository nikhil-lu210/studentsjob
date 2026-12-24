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

    var data = {"OkPercent": 64.68172484599589, "KoPercent": 35.318275154004105};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.006160164271047228, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.06, 500, 1500, "login-page"], "isController": false}, {"data": [0.09375, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 487, 172, 35.318275154004105, 11151.907597535925, 1040, 42319, 10033.0, 20698.199999999993, 24178.799999999996, 28477.36, 2.5896816871749606, 161.54319371031724, 2.118999479537792], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 25, 8, 32.0, 6180.68, 1105, 13457, 5354.0, 10116.6, 12483.499999999998, 13457.0, 0.6638871922882864, 15.441186233635182, 0.07795487890697614], "isController": false}, {"data": ["login-submit-1", 16, 2, 12.5, 3485.3125, 1040, 5729, 3938.5, 4849.100000000001, 5729.0, 5729.0, 0.34955104537609505, 1.068025227754353, 0.30653988158958334], "isController": false}, {"data": ["login-submit-2", 14, 0, 0.0, 9461.57142857143, 4331, 17329, 9397.0, 15142.0, 17329.0, 17329.0, 0.2631826299464235, 27.14858436530689, 0.23035823385656545], "isController": false}, {"data": ["login-submit", 25, 11, 44.0, 14134.76, 2942, 28093, 11375.0, 23650.4, 26817.1, 28093.0, 0.44586328048367246, 27.897508711053842, 0.7976424421715326], "isController": false}, {"data": ["student-jobs", 116, 69, 59.48275862068966, 11128.801724137928, 3635, 25829, 10036.5, 18498.7, 22178.799999999996, 25556.149999999998, 0.6612022480876435, 38.09680316194326, 0.4776716436148383], "isController": false}, {"data": ["student-recommendations", 104, 57, 54.80769230769231, 16429.673076923078, 3841, 42319, 14639.5, 27199.0, 28295.5, 41755.100000000035, 0.6055559760805389, 77.02900486664667, 0.5159530701396855], "isController": false}, {"data": ["login-submit-0", 16, 0, 0.0, 5476.874999999999, 1732, 8311, 6491.5, 7946.3, 8311.0, 8311.0, 0.38245488227560653, 0.637175809728696, 0.40747878570574875], "isController": false}, {"data": ["student-recommendations-1", 27, 3, 11.11111111111111, 8126.925925925925, 3343, 16087, 7871.0, 12609.6, 14885.799999999994, 16087.0, 0.1657448388898779, 4.8619265401225285, 0.1415017786876692], "isController": false}, {"data": ["student-jobs-1", 23, 2, 8.695652173913043, 7462.043478260871, 2569, 13298, 7771.0, 11384.6, 12959.799999999996, 13298.0, 0.1347590449685074, 3.984357834700454, 0.10948028050388164], "isController": false}, {"data": ["employer-applicants", 65, 20, 30.76923076923077, 11089.861538461537, 4129, 24557, 10022.0, 18033.199999999997, 22217.199999999983, 24557.0, 0.38448798031421544, 30.449917251901734, 0.2861420087870291], "isController": false}, {"data": ["employer-applicants-0", 3, 0, 0.0, 10797.0, 7087, 14662, 10642.0, 14662.0, 14662.0, 14662.0, 0.058171100597223295, 0.0930699737745288, 0.03821265657721244], "isController": false}, {"data": ["employer-applicants-1", 3, 0, 0.0, 11030.333333333334, 8642, 13916, 10533.0, 13916.0, 13916.0, 13916.0, 0.05902723122934047, 1.8893325495828743, 0.05153353976467811], "isController": false}, {"data": ["student-jobs-0", 23, 0, 0.0, 8693.521739130434, 3548, 16131, 7575.0, 15405.600000000002, 16068.4, 16131.0, 0.13408498656235243, 0.21451206728442926, 0.11800754082304864], "isController": false}, {"data": ["student-recommendations-0", 27, 0, 0.0, 10010.407407407409, 3404, 19190, 10048.0, 15119.599999999999, 18215.599999999995, 19190.0, 0.16525789412477582, 0.2644078488318715, 0.12326201868638337], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 101, 58.72093023255814, 20.739219712525667], "isController": false}, {"data": ["500/Internal Server Error", 22, 12.790697674418604, 4.517453798767967], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 3, 1.744186046511628, 0.6160164271047228], "isController": false}, {"data": ["419/unknown status", 1, 0.5813953488372093, 0.2053388090349076], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 21, 12.209302325581396, 4.312114989733059], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 24, 13.953488372093023, 4.9281314168377826], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 487, 172, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 101, "Test failed: text expected to contain /Recommendations/", 24, "500/Internal Server Error", 22, "Test failed: text expected to contain /Verified jobs/", 21, "Test failed: text expected to contain /People who applied/", 3], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 25, 8, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 7, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": ["login-submit-1", 16, 2, "500/Internal Server Error", 2, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 25, 11, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 7, "500/Internal Server Error", 3, "419/unknown status", 1, "", "", "", ""], "isController": false}, {"data": ["student-jobs", 116, 69, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 44, "Test failed: text expected to contain /Verified jobs/", 21, "500/Internal Server Error", 4, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 104, 57, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 27, "Test failed: text expected to contain /Recommendations/", 24, "500/Internal Server Error", 6, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 27, 3, "500/Internal Server Error", 2, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1, "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs-1", 23, 2, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 2, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["employer-applicants", 65, 20, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 13, "500/Internal Server Error", 4, "Test failed: text expected to contain /People who applied/", 3, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
