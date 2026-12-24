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

    var data = {"OkPercent": 23.580786026200872, "KoPercent": 76.41921397379913};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [7.27802037845706E-4, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "login-page"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.007042253521126761, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.007042253521126761, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.007042253521126761, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 2061, 1575, 76.41921397379913, 9614.978651140229, 1240, 54543, 10016.0, 10227.0, 14136.8, 35047.31999999991, 10.804321728691477, 131.63309128236446, 3.829366763080778], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 100, 78, 78.0, 10038.849999999999, 5957, 15296, 10043.5, 10255.4, 13791.049999999996, 15295.4, 2.6670934016109245, 26.21823137535339, 0.10004204839440978], "isController": false}, {"data": ["login-submit-1", 21, 0, 0.0, 7922.333333333334, 6039, 16545, 6611.0, 10890.4, 15985.499999999993, 16545.0, 0.7153806847215125, 1.151814799437915, 0.6273553270311701], "isController": false}, {"data": ["login-submit-2", 21, 0, 0.0, 29288.0, 10058, 35521, 31950.0, 34507.6, 35444.6, 35521.0, 0.42456835550523636, 43.39752376192835, 0.3715565421434636], "isController": false}, {"data": ["login-submit", 100, 79, 79.0, 18043.829999999998, 6597, 54543, 10044.0, 49736.200000000004, 53629.84999999999, 54542.659999999996, 1.4957073199916242, 37.356926246672046, 0.900915349509408], "isController": false}, {"data": ["student-jobs", 586, 572, 97.61092150170649, 9987.754266211605, 3300, 24659, 10016.0, 10119.3, 12714.199999999997, 18653.469999999983, 3.531439453289783, 34.94253242363112, 0.7664524927985151], "isController": false}, {"data": ["student-recommendations", 552, 548, 99.27536231884058, 9934.271739130434, 4724, 23645, 10016.0, 10078.0, 10202.400000000001, 18581.070000000003, 3.5408675125405726, 32.01249351522509, 0.7374740107861752], "isController": false}, {"data": ["login-submit-0", 21, 0, 0.0, 11050.904761904761, 10548, 11604, 11003.0, 11518.2, 11595.5, 11604.0, 0.8877615726062144, 1.479024651236525, 0.9458475348763474], "isController": false}, {"data": ["student-recommendations-1", 71, 4, 5.633802816901408, 3490.549295774648, 1253, 10022, 2816.0, 5373.199999999998, 8213.199999999999, 10022.0, 0.6144419828302409, 18.85496153787905, 0.5213257613455413], "isController": false}, {"data": ["student-jobs-1", 71, 3, 4.225352112676056, 3370.535211267606, 1240, 10011, 3226.0, 5158.4, 6132.399999999993, 10011.0, 0.6141762253248213, 19.08965033314735, 0.5286524562723828], "isController": false}, {"data": ["employer-applicants", 290, 285, 98.27586206896552, 10123.010344827579, 4828, 25228, 10016.0, 10097.5, 14131.4, 24204.069999999985, 1.7084349557574259, 15.898990486152838, 0.43008883493572747], "isController": false}, {"data": ["employer-applicants-0", 43, 0, 0.0, 6010.232558139534, 1767, 19075, 3573.0, 14771.800000000005, 18606.999999999996, 19075.0, 0.3421659902920347, 0.5474096343598313, 0.26054877108697383], "isController": false}, {"data": ["employer-applicants-1", 43, 6, 13.953488372093023, 3754.069767441861, 1513, 10036, 3395.0, 5906.800000000001, 9645.999999999995, 10036.0, 0.3735070575461455, 10.812856270358306, 0.3109222312703583], "isController": false}, {"data": ["student-jobs-0", 71, 0, 0.0, 5902.887323943662, 1459, 19594, 3196.0, 12952.599999999999, 18305.199999999993, 19594.0, 0.5595706280589204, 0.8952329606803118, 0.4028302033172293], "isController": false}, {"data": ["student-recommendations-0", 71, 0, 0.0, 5583.028169014085, 1574, 18127, 3420.0, 12722.0, 15301.8, 18127.0, 0.5593281759599175, 0.8948373787794041, 0.4030710981936063], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1382, 87.74603174603175, 67.05482775351771], "isController": false}, {"data": ["500/Internal Server Error", 21, 1.3333333333333333, 1.0189228529839884], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 37, 2.3492063492063493, 1.7952450266860747], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 68, 4.317460317460317, 3.299369238233867], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 67, 4.253968253968254, 3.2508491023774866], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 2061, 1575, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1382, "Test failed: text expected to contain /Verified jobs/", 68, "Test failed: text expected to contain /Recommendations/", 67, "Test failed: text expected to contain /People who applied/", 37, "500/Internal Server Error", 21], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 100, 78, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 77, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 100, 79, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 78, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs", 586, 572, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 499, "Test failed: text expected to contain /Verified jobs/", 68, "500/Internal Server Error", 5, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 552, 548, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 479, "Test failed: text expected to contain /Recommendations/", 67, "500/Internal Server Error", 2, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 71, 4, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 2, "500/Internal Server Error", 2, "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs-1", 71, 3, "500/Internal Server Error", 2, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 1, "", "", "", "", "", ""], "isController": false}, {"data": ["employer-applicants", 290, 285, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 244, "Test failed: text expected to contain /People who applied/", 37, "500/Internal Server Error", 4, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 43, 6, "500/Internal Server Error", 4, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 2, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
