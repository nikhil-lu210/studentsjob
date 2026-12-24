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

    var data = {"OkPercent": 84.69055374592834, "KoPercent": 15.309446254071661};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.004885993485342019, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.05, 500, 1500, "login-page"], "isController": false}, {"data": [0.0625, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-3"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.02631578947368421, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 307, 47, 15.309446254071661, 6972.9315960912045, 1168, 25050, 5618.0, 13222.8, 14651.799999999996, 19675.080000000013, 1.6505642564127379, 154.5910350704581, 1.7078410958913315], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 10, 2, 20.0, 2838.7, 1168, 5317, 2487.0, 5240.700000000001, 5317.0, 5317.0, 0.33006568307093115, 9.321261180975014, 0.05382907136020068], "isController": false}, {"data": ["login-submit-1", 8, 1, 12.5, 3076.625, 1441, 5368, 2609.0, 5368.0, 5368.0, 5368.0, 0.2101723413198823, 0.6421647586958806, 0.1843112915090374], "isController": false}, {"data": ["login-submit-2", 7, 0, 0.0, 8219.714285714286, 3158, 12633, 6604.0, 12633.0, 12633.0, 12633.0, 0.14260104302477183, 14.702708655883312, 0.12481570088412647], "isController": false}, {"data": ["employer-applicants-2", 1, 0, 0.0, 3376.0, 3376, 3376, 3376.0, 3376.0, 3376.0, 3376.0, 0.2962085308056872, 0.4781569349822275, 0.3638968083530806], "isController": false}, {"data": ["login-submit", 10, 3, 30.0, 12269.599999999999, 1685, 25050, 10333.0, 24749.300000000003, 25050.0, 25050.0, 0.18894305256395721, 14.622642344972224, 0.42172679779314515], "isController": false}, {"data": ["employer-applicants-3", 1, 0, 0.0, 4776.0, 4776, 4776, 4776.0, 4776.0, 4776.0, 4776.0, 0.20938023450586266, 22.637602072864322, 0.2570224167713568], "isController": false}, {"data": ["student-jobs", 73, 20, 27.397260273972602, 5860.561643835616, 2283, 13203, 5319.0, 8526.6, 9285.8, 13203.0, 0.42309275004491737, 41.52429622795426, 0.4643934215597633], "isController": false}, {"data": ["student-recommendations", 69, 20, 28.985507246376812, 11844.30434782609, 4401, 18848, 12533.0, 14762.0, 16942.0, 18848.0, 0.39383786437137197, 77.4415862908036, 0.4404589566721271], "isController": false}, {"data": ["login-submit-0", 8, 0, 0.0, 4290.125, 2333, 8262, 3444.0, 8262.0, 8262.0, 8262.0, 0.22137362333277988, 0.3688119154352759, 0.23585803032818642], "isController": false}, {"data": ["student-recommendations-1", 18, 0, 0.0, 4545.61111111111, 2308, 6377, 4452.0, 6092.6, 6377.0, 6377.0, 0.10744921532225811, 3.4392201667999838, 0.09380820165829956], "isController": false}, {"data": ["student-jobs-1", 19, 0, 0.0, 4057.263157894736, 1889, 9119, 3760.0, 6868.0, 9119.0, 9119.0, 0.11094113113241699, 3.550982923824316, 0.09685680784412187], "isController": false}, {"data": ["employer-applicants", 44, 1, 2.272727272727273, 6717.886363636364, 4287, 19747, 6261.0, 8643.0, 9738.25, 19747.0, 0.2743193451249088, 30.231056086616334, 0.28560116655860146], "isController": false}, {"data": ["employer-applicants-0", 1, 0, 0.0, 5979.0, 5979, 5979, 5979.0, 5979.0, 5979.0, 5979.0, 0.16725204883759826, 0.26688461699280813, 0.14944885223281484], "isController": false}, {"data": ["employer-applicants-1", 1, 0, 0.0, 5615.0, 5615, 5615, 5615.0, 5615.0, 5615.0, 5615.0, 0.17809439002671418, 0.2883598619768477, 0.21809605966162066], "isController": false}, {"data": ["student-jobs-0", 19, 0, 0.0, 3859.0526315789466, 1276, 5781, 4082.0, 5559.0, 5781.0, 5781.0, 0.11275094503094717, 0.1803690590636924, 0.09509304363758285], "isController": false}, {"data": ["student-recommendations-0", 18, 0, 0.0, 4471.833333333333, 2093, 6965, 4782.0, 6105.500000000002, 6965.0, 6965.0, 0.10857370344902464, 0.17369318541674206, 0.09669845463428757], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["500/Internal Server Error", 7, 14.893617021276595, 2.2801302931596092], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 1, 2.127659574468085, 0.3257328990228013], "isController": false}, {"data": ["419/unknown status", 2, 4.25531914893617, 0.6514657980456026], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 19, 40.42553191489362, 6.188925081433225], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 18, 38.297872340425535, 5.863192182410423], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 307, 47, "Test failed: text expected to contain /Verified jobs/", 19, "Test failed: text expected to contain /Recommendations/", 18, "500/Internal Server Error", 7, "419/unknown status", 2, "Test failed: text expected to contain /People who applied/", 1], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 10, 2, "500/Internal Server Error", 2, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["login-submit-1", 8, 1, "500/Internal Server Error", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 10, 3, "419/unknown status", 2, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-jobs", 73, 20, "Test failed: text expected to contain /Verified jobs/", 19, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 69, 20, "Test failed: text expected to contain /Recommendations/", 18, "500/Internal Server Error", 2, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants", 44, 1, "Test failed: text expected to contain /People who applied/", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
