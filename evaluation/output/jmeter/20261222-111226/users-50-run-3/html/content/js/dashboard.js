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

    var data = {"OkPercent": 35.796972395369544, "KoPercent": 64.20302760463045};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.002226179875333927, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "login-page"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-3"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.008928571428571428, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.030612244897959183, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.017241379310344827, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 1123, 721, 64.20302760463045, 9620.09884238647, 1171, 54080, 10016.0, 14018.000000000002, 18764.199999999997, 40214.439999999995, 5.7362646343705945, 120.6980309843849, 2.991452189919907], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 50, 33, 66.0, 8895.3, 2293, 31757, 10045.5, 10765.699999999999, 12484.599999999991, 31757.0, 1.2592238144407788, 16.571532963331403, 0.06982297674213614], "isController": false}, {"data": ["login-submit-1", 17, 0, 0.0, 8284.70588235294, 3124, 19220, 6442.0, 18337.6, 19220.0, 19220.0, 0.31336983170196686, 0.5045995951538277, 0.2748106531917639], "isController": false}, {"data": ["login-submit-2", 17, 0, 0.0, 24892.117647058825, 7773, 34110, 27379.0, 33551.6, 34110.0, 34110.0, 0.24989342780284882, 25.61119097645857, 0.218699814601126], "isController": false}, {"data": ["employer-applicants-2", 1, 0, 0.0, 2856.0, 2856, 2856, 2856.0, 2856.0, 2856.0, 2856.0, 0.35014005602240894, 0.5652163209033614, 0.43015252976190477], "isController": false}, {"data": ["login-submit", 50, 33, 66.0, 21562.699999999997, 10023, 54080, 10276.0, 50835.8, 52866.35, 54080.0, 0.6643458850415881, 25.402679244671948, 0.6364225970609338], "isController": false}, {"data": ["employer-applicants-3", 1, 0, 0.0, 5637.0, 5637, 5637, 5637.0, 5637.0, 5637.0, 5637.0, 0.17739932588256163, 19.179916178818523, 0.2177646021820117], "isController": false}, {"data": ["student-jobs", 288, 266, 92.36111111111111, 9915.868055555553, 3453, 21535, 10018.0, 10505.900000000001, 13539.550000000001, 19587.02000000002, 1.7259047516315194, 30.6189145752057, 0.6082674227238133], "isController": false}, {"data": ["student-recommendations", 269, 252, 93.68029739776952, 10472.304832713751, 3102, 23183, 10018.0, 13509.0, 18640.0, 20440.200000000008, 1.7269050523207292, 43.72625831554535, 0.675732099008153], "isController": false}, {"data": ["login-submit-0", 17, 0, 0.0, 10358.117647058823, 4101, 26065, 8199.0, 25570.6, 26065.0, 26065.0, 0.32747096103095563, 0.5455717378113383, 0.3488972836765358], "isController": false}, {"data": ["student-recommendations-1", 56, 3, 5.357142857142857, 4145.375, 1435, 10022, 3915.5, 6585.900000000001, 10015.75, 10022.0, 0.4747170770991396, 14.480716936697325, 0.3922475681346162], "isController": false}, {"data": ["student-jobs-1", 49, 1, 2.0408163265306123, 3838.57142857143, 1171, 8051, 3906.0, 4902.0, 6975.5, 8051.0, 0.4145726517420512, 13.110166072304855, 0.36194135806386113], "isController": false}, {"data": ["employer-applicants", 145, 131, 90.34482758620689, 10150.972413793106, 3031, 24481, 10020.0, 12328.800000000003, 18370.299999999996, 22907.799999999974, 0.8309217500931205, 16.7174819041718, 0.3692699528666801], "isController": false}, {"data": ["employer-applicants-0", 29, 0, 0.0, 6188.827586206898, 2035, 15667, 3888.0, 15327.0, 15615.5, 15667.0, 0.22547563696867443, 0.3606957211138497, 0.16835504103267843], "isController": false}, {"data": ["employer-applicants-1", 29, 2, 6.896551724137931, 4149.793103448276, 1329, 10006, 3632.0, 5865.0, 10006.0, 10006.0, 0.24723564967560976, 7.175728332779185, 0.20395942031765518], "isController": false}, {"data": ["student-jobs-0", 49, 0, 0.0, 5955.469387755101, 2282, 16243, 3875.0, 14634.0, 15011.0, 16243.0, 0.3716879944777784, 0.5946370850748307, 0.2785733960525218], "isController": false}, {"data": ["student-recommendations-0", 56, 0, 0.0, 6701.857142857144, 2426, 16764, 3913.5, 14579.1, 14892.85, 16764.0, 0.4277780748458853, 0.6844046365223171, 0.3213333665943518], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 584, 80.998613037448, 52.00356188780054], "isController": false}, {"data": ["500/Internal Server Error", 9, 1.248266296809986, 0.8014247551202137], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 27, 3.7447988904299585, 2.404274265360641], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 53, 7.3509015256588075, 4.719501335707926], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 48, 6.657420249653259, 4.27426536064114], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 1123, 721, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 584, "Test failed: text expected to contain /Recommendations/", 53, "Test failed: text expected to contain /Verified jobs/", 48, "Test failed: text expected to contain /People who applied/", 27, "500/Internal Server Error", 9], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 50, 33, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 33, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 50, 33, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 33, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-jobs", 288, 266, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 214, "Test failed: text expected to contain /Verified jobs/", 48, "500/Internal Server Error", 4, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 269, 252, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 197, "Test failed: text expected to contain /Recommendations/", 53, "500/Internal Server Error", 2, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 56, 3, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 3, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs-1", 49, 1, "500/Internal Server Error", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["employer-applicants", 145, 131, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 102, "Test failed: text expected to contain /People who applied/", 27, "500/Internal Server Error", 2, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 29, 2, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 2, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
