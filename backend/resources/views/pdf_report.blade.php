<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title></title>

    <style>
      table.table-bordered{
        border-collapse: collapse;
      }
      table.table-bordered tr td{
        border: 1px solid black;
      }
      html {
        font-family: Arial, Helvetica, sans-serif;
      }
    </style>
  </head>
  <body>
    <br>
    <b>Report</b>
    <br>
    <table class="table table-bordered" width="90%">
    <thead>
  <tr>
    <th>Merchant Name</th>
    <th>Account Number</th>
    <th>Amount in USD</th>
    <th>Amount in HKD</th>
  </tr>
</thead>
  <tbody>
    @foreach ($reports as $rp)
          <tr>
            <td >{{ $rp['merchantName']}}</td>
            <td >{{ $rp['acctNumber']}}</td>
            <td >{{ $rp['billAmount']}}</td>
            <td >{{ $rp['billAmount']}}</td>
          </tr>
      @endforeach
  </tbody>
    </table>
    
  </body>
</html>
