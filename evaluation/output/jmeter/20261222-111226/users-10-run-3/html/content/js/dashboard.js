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

    var data = {"OkPercent": 82.04419889502762, "KoPercent": 17.955801104972377};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.0055248618784530384, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.05, 500, 1500, "login-page"], "isController": false}, {"data": [0.125, 500, 1500, "login-submit-1"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-2"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-2"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-3"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations"], "isController": false}, {"data": [0.0, 500, 1500, "login-submit-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-2"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-1"], "isController": false}, {"data": [0.0, 500, 1500, "student-jobs-3"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-0"], "isController": false}, {"data": [0.0, 500, 1500, "employer-applicants-1"], "isController": false}, {"data": [0.038461538461538464, 500, 1500, "student-jobs-0"], "isController": false}, {"data": [0.0, 500, 1500, "student-recommendations-0"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 362, 65, 17.955801104972377, 6046.516574585637, 914, 20564, 4686.0, 10749.499999999998, 11157.099999999999, 18821.780000000002, 1.9519875763000667, 186.2878591478523, 2.198213478083278], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["login-page", 10, 2, 20.0, 3550.0, 996, 5875, 4016.0, 5804.400000000001, 5875.0, 5875.0, 0.3295870274545994, 9.307743647210046, 0.05375100936027158], "isController": false}, {"data": ["login-submit-1", 8, 1, 12.5, 2810.5, 914, 4055, 3376.5, 4055.0, 4055.0, 4055.0, 0.22143489813994685, 0.6764414460390833, 0.1941880259078831], "isController": false}, {"data": ["login-submit-2", 7, 0, 0.0, 8790.714285714286, 4110, 10778, 10115.0, 10778.0, 10778.0, 10778.0, 0.1739260069073471, 17.748799599970184, 0.15220952027480308], "isController": false}, {"data": ["employer-applicants-2", 1, 0, 0.0, 4141.0, 4141, 4141, 4141.0, 4141.0, 4141.0, 4141.0, 0.24148756339048538, 0.38982318582468, 0.29667124486838925], "isController": false}, {"data": ["login-submit", 10, 3, 30.0, 12171.0, 1066, 19646, 12242.0, 19582.1, 19646.0, 19646.0, 0.23301332836238234, 17.86099498875711, 0.5200702753635008], "isController": false}, {"data": ["employer-applicants-3", 1, 0, 0.0, 3652.0, 3652, 3652, 3652.0, 3652.0, 3652.0, 3652.0, 0.2738225629791895, 29.60492538335159, 0.33612789225082146], "isController": false}, {"data": ["student-jobs", 85, 15, 17.647058823529413, 4992.047058823528, 2585, 20564, 4420.0, 6887.200000000001, 7145.9, 20564.0, 0.4831961435263086, 51.94590037383748, 0.5156497815669198], "isController": false}, {"data": ["student-recommendations", 84, 15, 17.857142857142858, 9768.809523809512, 2469, 11685, 10400.0, 11232.0, 11389.5, 11685.0, 0.4845268652842269, 107.40827697343754, 0.5091655430738615], "isController": false}, {"data": ["login-submit-0", 8, 0, 0.0, 4313.5, 1501, 5848, 5108.0, 5848.0, 5848.0, 5848.0, 0.2342194636374283, 0.39021328609907485, 0.24954436994964282], "isController": false}, {"data": ["student-recommendations-1", 13, 0, 0.0, 3398.230769230769, 1878, 4045, 3381.0, 4023.4, 4045.0, 4045.0, 0.07721090455544337, 2.4713579560640255, 0.06740873893805309], "isController": false}, {"data": ["student-jobs-2", 1, 0, 0.0, 3804.0, 3804, 3804, 3804.0, 3804.0, 3804.0, 3804.0, 0.2628811777076761, 0.4230743953732913, 0.3229536343322818], "isController": false}, {"data": ["student-jobs-1", 13, 0, 0.0, 3724.384615384616, 3073, 4334, 3842.0, 4317.2, 4334.0, 4334.0, 0.07722558186505721, 2.291300185489907, 0.06950998511922442], "isController": false}, {"data": ["student-jobs-3", 1, 0, 0.0, 9987.0, 9987, 9987, 9987.0, 9987.0, 9987.0, 9987.0, 0.10013016921998598, 10.092808150595774, 0.12281591068388906], "isController": false}, {"data": ["employer-applicants", 48, 26, 54.166666666666664, 6301.124999999998, 3270, 14246, 5770.5, 7830.400000000001, 9609.049999999996, 14246.0, 0.2904022070567736, 19.638933728552587, 0.497958960269348], "isController": false}, {"data": ["employer-applicants-0", 23, 0, 0.0, 3585.4782608695655, 2752, 4543, 3533.0, 4258.8, 4496.4, 4543.0, 0.14525887658047973, 0.23233279045459715, 0.15647153952304566], "isController": false}, {"data": ["employer-applicants-1", 23, 3, 13.043478260869565, 3578.391304347826, 2817, 5369, 3472.0, 4047.6000000000004, 5129.999999999996, 5369.0, 0.1452845682521635, 4.101272572405407, 0.16015106831533069], "isController": false}, {"data": ["student-jobs-0", 13, 0, 0.0, 2866.2307692307695, 1182, 3698, 3001.0, 3504.3999999999996, 3698.0, 3698.0, 0.0781315735698917, 0.12496238978940537, 0.0666630418124121], "isController": false}, {"data": ["student-recommendations-0", 13, 0, 0.0, 3810.461538461538, 2611, 5041, 3651.0, 4937.8, 5041.0, 5041.0, 0.07771401243424199, 0.12432373864179819, 0.06921404232424677], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["500/Internal Server Error", 17, 26.153846153846153, 4.696132596685083], "isController": false}, {"data": ["Test failed: text expected to contain /People who applied/", 20, 30.76923076923077, 5.524861878453039], "isController": false}, {"data": ["419/unknown status", 2, 3.076923076923077, 0.5524861878453039], "isController": false}, {"data": ["Test failed: text expected to contain /Verified jobs/", 13, 20.0, 3.591160220994475], "isController": false}, {"data": ["Test failed: text expected to contain /Recommendations/", 13, 20.0, 3.591160220994475], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 362, 65, "Test failed: text expected to contain /People who applied/", 20, "500/Internal Server Error", 17, "Test failed: text expected to contain /Verified jobs/", 13, "Test failed: text expected to contain /Recommendations/", 13, "419/unknown status", 2], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["login-page", 10, 2, "500/Internal Server Error", 2, "", "", "", "", "", "", "", ""], "isController": false}, {"data": ["login-submit-1", 8, 1, "500/Internal Server Error", 1, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["login-submit", 10, 3, "419/unknown status", 2, "500/Internal Server Error", 1, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["student-jobs", 85, 15, "Test failed: text expected to contain /Verified jobs/", 13, "500/Internal Server Error", 2, "", "", "", "", "", ""], "isController": false}, {"data": ["student-recommendations", 84, 15, "Test failed: text expected to contain /Recommendations/", 13, "500/Internal Server Error", 2, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants", 48, 26, "Test failed: text expected to contain /People who applied/", 20, "500/Internal Server Error", 6, "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": ["employer-applicants-1", 23, 3, "500/Internal Server Error", 3, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
