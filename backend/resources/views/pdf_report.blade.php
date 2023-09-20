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
      .tx_hash{
        width: 120px !important;
        word-break: break-word;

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
        <th>Card No.</th>  
        <th>Amount Sent[USD]</th>
        <th>Service Charges 3% [USD]</th>
        <th>Amount Received[USD]</th>        
        <th>Transaction Date</th>
        </tr>
      </thead>
      <tbody>
      @foreach ($topups as $rp)
          <tr> 
            <td >{{ $rp['card_no']}}</td>       
            <td >{{ $rp['amount']}}</td>
            <td >{{ $rp['service_charges_value']}}</td>
            <td >{{ $rp['amount_received']}}</td>              
            <td >{{ $rp['trans_date']}}</td>
          </tr>
          @endforeach
      </tbody>
  </table> 
  @elseif($data_type=='cryptotopup')
  <table class="table table-bordered" width="90%">
  <thead>
    <tr>  
    <th  width="10%">Network</th>
    <th  width="10%">Card No.</th>
    <th  width="10%">Crypto Amount Send[USDT]</th>
    <th  width="10%">Service Charges 1.5% [USDT]</th>
    <th  width="10%">Crypto Amount Received[USDT]</th>
    <th  width="10%">Fiat Amount Received[USD]</th>        
    <th  width="10%">Fiat Amount Received[HKD]</th>  
    <th  width="10%">Transaction Hash</th> 
    <th  width="10%">Sending Wallet Address</th>                                                       
    <th  width="10%">Transaction Date</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($topups as $rp)
        <tr>
          <td >{{ $rp['crypto_network']}}</td> 
          <td >{{ $rp['card_no']}}</td>        
          <td >{{ $rp['amount']}}</td>
          <td >{{ $rp['service_charges_value']}}</td>
          <td >{{ $rp['amount_received']}}</td> 
          <td >{{ $rp['amount_received_usd']}}</td>       
          <td >{{ $rp['amount_received_hkd']}}</td>    
          <td>{{ wordwrap($rp['transaction_hash'],15,"\n",TRUE)}}</td>  
         <td>{{ wordwrap($rp['sending_wallet_address'],15,"\n",TRUE)}}</td>         
          <td >{{ $rp['trans_date']}}</td>
      </tr>
      @endforeach
  </tbody>
</table>
@elseif($data_type=='topup_summary')
<table class="table table-bordered" width="90%">
  <thead>
    <tr>  
    <th>Total Top-Up Amount[USD]</th>
    <th>Total Service Charges[USD]</th>                                                       
    <th>Date</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($reports as $rp)
        <tr>        
          <td >{{ $rp['amount']}}</td>
          <td >{{ $rp['service_charges_value']}}</td>             
          <td >{{ $rp['trans_date']}}</td>
      </tr>
      @endforeach
  </tbody>
</table>
@elseif($data_type=='crypto_summary')
<table class="table table-bordered" width="90%">
  <thead>
    <tr>  
    <th>Total Crypto Amount Send[USDT]</th>
    <th>Total Service Charges[USDT]</th>
    <th>Total Top-Up Amount[USD]</th>
    <th>Total Service Charges[USD]</th>                                                       
    <th>Date</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($reports as $rp)
        <tr>        
          <td >{{ $rp['amount']}}</td>
          <td >{{ $rp['service_charges_value']}}</td>
          <td >{{ $rp['amount_usd']}}</td> 
          <td >{{ $rp['service_charges_value_usd']}}</td>             
          <td >{{ $rp['trans_date']}}</td>
      </tr>
      @endforeach
  </tbody>
</table>
@elseif($data_type=='all_summary')
<table class="table table-bordered" width="90%">
  <thead>
    <tr>  
    <th>Total Top-Up Amount[USD]</th>
    <th>Total Service Charges[USD]</th>                                                       
    <th>Date</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($reports as $rp)
        <tr>        
          <td >{{ $rp['amount']}}</td>
          <td >{{ $rp['service_charges_value']}}</td>             
          <td >{{ $rp['trans_date']}}</td>
      </tr>
      @endforeach
  </tbody>
</table>
@elseif($data_type=='pendin_topup')
<table class="table table-bordered" width="90%">
  <thead>
    <tr>  
    <th>Total Top-Up Amount[USD]</th>                                                      
    <th>Date</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($topups as $rp)
        <tr>        
          <td >{{ $rp['amount']}}</td>            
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
        <th>Card No.</th>
        <th>Amount in USD</th>
        <th>Amount in HKD</th>
        @if($sm==1)
        <th>Merchant Name</th>
        <th>Refference No.</th>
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
              <td>{{$rp['refNumber']}}</td> 
              @endif
              <td >{{ $rp['transDate'] }}</td>
            </tr>
        @endforeach
    </tbody>
  </table>
  @endif
  </body>
</html>
