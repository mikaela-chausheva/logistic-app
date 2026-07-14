
@include('partials.navbar')

<html>
  <head>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {

        var data = google.visualization.arrayToDataTable([
          ['Statuses', 'Processed packages for the day'],
          ['Initialized',  289],
          ['Ready To Ship', 322],
          ['In Transit',  563],
          ['Delivered', 298],
          ['Cancelled',    45]
        ]);

        var options = {
          title: 'Processed packages in each for the day'
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));

        chart.draw(data, options);
      }
    </script>
    <script type="text/javascript">
      google.charts.load('current', {
        'packages':['geochart'],
      });
      google.charts.setOnLoadCallback(drawRegionsMap);

      function drawRegionsMap() {
        var data = google.visualization.arrayToDataTable([
          ['Country', 'Shipped packages today'],
          ['Germany', 200],
          ['Sweden', 300],
          ['Romania', 400],
          ['Bulgaria', 900],
          ['France', 600],
          ['Italy', 700],
          ['Switzerland', 300],
          ['Serbia', 400],
          ['Spain', 500],
          ['US', 600],
          ['Canada', 700],
        ]);

        var options = {};

        var chart = new google.visualization.GeoChart(document.getElementById('regions_div'));

        chart.draw(data, options);


      }
    </script>
  </head>
  <body>
  <div class="jumbotron">
  <h1 class="display-4">Hello, {{ $loggedUser }}!</h1>
  <p class="lead">Be healthy and take care of yourself, but be happy with the beautiful things that make you, you. </p>
  <hr class="my-4">
  <p>Welcome to the system! We are here to help you and provide convenience and efficiency in all our functionalities. If you have questions or need help, we are available. Successfully using the system!</p>
  <p class="lead">
    <a class="btn btn-primary btn-lg" href="#" role="button">Learn more</a>
  </p>
</div>
@can('admin')
    <div class="row">
    <div id="piechart" style="width: 900px; height: 500px;"></div>
    <div id="regions_div" style="width: 900px; height: 500px;"></div>
    </div>
    @endcan
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
  </body>
</html>
@include('partials.footer')
