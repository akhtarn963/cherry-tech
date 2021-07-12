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
        font-size:12px;
      }
      table.table-bordered tr th{
        font-size:14px;
      }
      html {
        font-family: Arial, Helvetica, sans-serif;
      }
    </style>
  </head>
  <body>
    <br>
    <b></b>
    <br>
    @if($data_type=='topup')
    <table class="table table-bordered" width="90%">
      <thead>
        <tr>  
        <th>Amount in USD</th>
          <th>Amount in HKD</th>          
          <th>Transaction Date</th>
          <th>Account Number</th>
        </tr>
      </thead>
      <tbody>
      @foreach ($topups as $rp)
              <tr>        
                  <td >{{ $rp['amount']}}</td>
                  <td >{{ $rp['amount']}}</td>
                  <td >{{ $rp['trans_date']}}</td>
                  <td >{{ $rp['card_no']}}</td>
              </tr>
          @endforeach
      </tbody>
  </table> 
  @elseif($data_type=='admin')
  <table class="table table-bordered" width="90%">
  <thead>
    <tr>  
      <th>Account Number</th>
      <th>Amount in USD</th>
      <th>Amount in HKD</th>
      <th>Merchant Name</th>
      <th>Transaction Date</th>
      <th>Description</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($reports as $rp)
          <tr>        
              <td >{{ $rp['acctNumber']}}</td>
              <td >{{ $rp['billAmount']}}</td>
              <td >{{ $rp['billAmount']}}</td>
              <td >{{ $rp['merchantName']}}</td>
              <td >{{ $rp['transDate']}}</td>
              <td >{{ $rp['transDescription']}}</td>
          </tr>
      @endforeach
  </tbody>
</table>
  @else
    <table class="table table-bordered" width="90%">
      <thead>
      <tr>    
        <th>Account Number</th>
        <th>Amount in USD</th>
        <th>Amount in HKD</th>
        <th>Merchant Name</th>
        <th>Transaction Date</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($reports as $rp)
            <tr>            
              <td >{{ $rp['acctNumber']}}</td>
              <td >{{ $rp['billAmount']}}</td>
              <td >{{ $rp['billAmount']}}</td>
              <td >{{ $rp['merchantName']}}</td>
              <td >{{ $rp['transDate']}}</td>
            </tr>
        @endforeach
    </tbody>
  </table>
  @endif
  </body>
</html>
