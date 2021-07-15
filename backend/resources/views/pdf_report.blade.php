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
        font-size:12px;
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
        <th>Amount Sent[USD]</th>
        <th>Amount Sent[HKD]</th>
        <th>Service Charges 3% [USD]</th>
        <th>Service Charges 3% [HKD]</th>
        <th>Amount Received[USD]</th>
        <th>Amount Received[HKD]</th>
        <th>Account Number</th>
        <th>Transaction Date</th>
        </tr>
      </thead>
      <tbody>
      @foreach ($topups as $rp)
          <tr>        
              <td >{{ $rp['amount']}}</td>
              <td >{{ $rp['amounthkd']}}</td>
              <td >{{ $rp['service_charges_value']}}</td>
              <td >{{ $rp['service_charges_value_hkd']}}</td>
              <td >{{ $rp['amount_received']}}</td>
              <td >{{ $rp['amount_received_hkd']}}</td>
              <td >{{ $rp['card_no']}}</td>
              <td >{{ $rp['trans_date']}}</td>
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
      @if($sm==1)
      <th>Merchant Code</th>
      <th>Merchant Name</th>
      @endif
      <th>Local Currency</th>
      <th>Spending Amount</th>
      @if($sm==1)
      <th>Refference No.</th>
      @endif
      <th>Transaction Date</th>  
      @if($sm==1)
      <th>Description</th>  
      @endif
    </tr>
  </thead>
  <tbody>
  @foreach ($reports as $rp)
          <tr>        
              <td >{{ $rp['acctNumber']}}</td>
              <td >{{ $rp['billAmountusd']}}</td>
              <td >{{ $rp['billAmount']}}</td> 
              @if($sm==1)             
              <td >{{ $rp['merchCode']}}</td>
              <td >{{ $rp['merchantName']}}</td>
              @endif
              <td>{{ $rp['transCurrency']}}</td>
              <td>{{ $rp['transAmount']}}</td>
              @if($sm==1)
              <td>{{$rp['refNumber']}}</td> 
              @endif
              <td>{{$rp['transDate']}}</td>  
              @if($sm==1)
              <td>{{$rp['transDescription']}}</td>  
              @endif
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
        @if($sm==1)
        <th>Merchant Name</th>
        @endif
        <th>Transaction Date</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($reports as $rp)
            <tr>            
              <td >{{ $rp['acctNumber']}}</td>              
              <td >{{ $rp['billAmountusd']}}</td>
              <td >{{ $rp['billAmount']}}</td>
              @if($sm==1)
              <td >{{ $rp['merchantName'] }}</td>
              @endif
              <td >{{ $rp['transDate'] }}</td>
            </tr>
        @endforeach
    </tbody>
  </table>
  @endif
  </body>
</html>
