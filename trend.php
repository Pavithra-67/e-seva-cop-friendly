<!DOCTYPE html>
<html>
<head>
<title>📈 Crime Trend Prediction</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
    color:white;
    text-align:center;
}

canvas{
    background:white;
    margin-top:20px;
    border-radius:10px;
}
</style>

</head>

<body>

<h2>📈 Crime Trend Prediction (Linear Regression)</h2>

<canvas id="chart" width="800" height="400"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
fetch("trend_data.php")
.then(res => res.json())
.then(data => {

    let labels = data.map(d => d.date);
    let values = data.map(d => d.total);

    // Convert index as X
    let x = values.map((_, i) => i);
    let y = values;

    // Calculate Linear Regression
    let n = x.length;
    let sumX=0, sumY=0, sumXY=0, sumXX=0;

    for(let i=0;i<n;i++){
        sumX += x[i];
        sumY += y[i];
        sumXY += x[i]*y[i];
        sumXX += x[i]*x[i];
    }

    let m = (n*sumXY - sumX*sumY) / (n*sumXX - sumX*sumX);
    let b = (sumY - m*sumX)/n;

    // Predicted values
    let trend = x.map(val => m*val + b);

    // Chart
    new Chart(document.getElementById("chart"), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: "Actual Complaints",
                    data: values,
                    borderWidth: 2
                },
                {
                    label: "Predicted Trend",
                    data: trend,
                    borderDash: [5,5],
                    borderWidth: 2
                }
            ]
        }
    });

});
</script>

</body>
</html>