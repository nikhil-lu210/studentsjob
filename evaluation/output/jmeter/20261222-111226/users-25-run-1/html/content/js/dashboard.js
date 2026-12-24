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

    var data = {"OkPercent": 63.064516129032256, "KoPercent": 36.935483870967744};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.0064516129032258064, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.06, 500, 1500, "login-page"], "isController": false}, {"data": [0.09375, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-2"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-3"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.016129032258064516, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.014285714285714285, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 620, 229, 36.935483870967744, 8835.777419354836, 930, 32957, 8935.5, 15018.9, 17030.35, 30626.909999999967, 3.297854798644688, 185.49128915039014, 2.7220184334125883], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 25, 8, 32.0, 6020.200000000001, 930, 10996, 5781.0, 10092.4, 10733.199999999999, 10996.0, 0.6637638062871708, 15.180304178061277, 0.07361036898629991], "isController": false}, {"data": ["login-submit-1", 16, 0, 0.0, 4422.875, 1117, 7415, 5128.5, 6643.6, 7415.0, 7415.0, 0.39776258545680543, 0.6403919359850839, 0.34881914232442507], "isController": false}, {"data": ["login-submit-2", 16, 0, 0.0, 13027.0, 3927, 16719, 15300.0, 16601.4, 16719.0, 16719.0, 0.28762493708204506, 29.391339708644928, 0.2517069304127418], "isController": false}, {"data": ["login-submit", 25, 9, 36.0, 18720.88, 1004, 32957, 10604.0, 31994.8, 32685.8, 32957.0, 0.4283242243048298, 29.60863145591687, 0.790609553557661], "isController": false}, {"data": ["student-jobs", 151, 86, 56.95364238410596, 8618.264900662252, 3104, 19373, 9916.0, 11428.0, 13995.0, 17391.79999999996, 0.8327818221928083, 50.69439776706927, 0.6160928796464814], "isController": false}, {"data": ["student-recommendations", 140, 86, 61.42857142857143, 12185.471428571433, 4075, 28286, 10052.5, 17076.3, 18603.8, 27969.070000000003, 0.7780673917513741, 84.70517823821923, 0.6162232956155903], "isController": false}, {"data": ["login-submit-0", 16, 0, 0.0, 6714.125000000001, 1620, 11420, 6355.0, 11014.7, 11420.0, 11420.0, 0.43986254295532645, 0.7328178694158075, 0.4686426116838488], "isController": false}, {"data": ["student-recommendations-1", 35, 2, 5.714285714285714, 4938.0, 1731, 10013, 4987.0, 7872.399999999999, 10009.8, 10013.0, 0.20089657270446967, 5.933556507900976, 0.16738765217915383], "isController": false}, {"data": ["student-jobs-1", 31, 2, 6.451612903225806, 4320.354838709677, 1608, 10019, 4009.0, 7340.000000000001, 10017.8, 10019.0, 0.1722566735569336, 5.201571998427463, 0.14068568922117758], "isController": false}, {"data": ["student-recommendations-2", 1, 0, 0.0, 4631.0, 4631, 4631, 4631.0, 4631.0, 4631.0, 4631.0, 0.21593608291945585, 0.34752213344849925, 0.2652808518678471], "isController": false}, {"data": ["student-recommendations-3", 1, 0, 0.0, 12970.0, 12970, 12970, 12970.0, 12970.0, 12970.0, 12970.0, 0.07710100231303006, 7.771088328835774, 0.09456919814957594], "isController": false}, {"data": ["employer-applicants", 63, 35, 55.55555555555556, 9446.555555555555, 2973, 23479, 9122.0, 13668.8, 16353.8, 23479.0, 0.3704378810953201, 21.883822246411754, 0.32586153450952265], "isController": false}, {"data": ["employer-applicants-0", 17, 0, 0.0, 6427.117647058823, 3519, 15759, 5025.0, 12341.399999999998, 15759.0, 15759.0, 0.1539799282634687, 0.246343118229412, 0.12472834147766386], "isController": false}, {"data": ["employer-applicants-1", 17, 1, 5.882352941176471, 4690.176470588235, 2030, 7719, 4752.0, 7278.2, 7719.0, 7719.0, 0.16840520273014553, 5.203651111474338, 0.147025635977295], "isController": false}, {"data": ["student-jobs-0", 31, 0, 0.0, 5169.612903225808, 1355, 12079, 4758.0, 9733.2, 11585.199999999999, 12079.0, 0.17250013911301543, 0.2759600102248066, 0.143878723012075], "isController": false}, {"data": ["student-recommendations-0", 35, 0, 0.0, 5627.4285714285725, 1465, 15887, 4544.0, 11016.4, 12753.399999999983, 15887.0, 0.19909213984231905, 0.31849187348547764, 0.16116242078977008], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 141, 61.572052401746724, 22.741935483870968], "isController": false}, {"data": ["500/Internal Server Error", 11, 4.8034934497816595, 1.7741935483870968], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 16, 6.986899563318778, 2.5806451612903225], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 29, 12.663755458515285, 4.67741935483871], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 32, 13.973799126637555, 5.161290322580645], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 620, 229, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 141, "Test failed: text expected to contain /Recommendations/", 32, "Test failed: text expected to contain /Verified jobs/", 29, "Test failed: text expected to contain /People who applied/", 16, "500/Internal Server Error", 11], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 25, 8, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 8, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 25, 9, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 8, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs", 151, 86, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 54, "Test failed: text expected to contain /Verified jobs/", 29, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 140, 86, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 51, "Test failed: text expected to contain /Recommendations/", 32, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-recommendations-1", 35, 2, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 2, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["student-jobs-1", 31, 2, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 2, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants", 63, 35, "Non HTTP response code: org.apache.http.conn.ConnectTimeoutException/Non HTTP response message: Connect to studentsjob.test:443 [studentsjob.test/127.0.0.1] failed: Read timed out", 16, "Test failed: text expected to contain /People who applied/", 16, "500/Internal Server Error", 3, "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 17, 1, "500/Internal Server Error", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
