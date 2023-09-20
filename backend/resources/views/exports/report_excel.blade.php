@if($data_type=='topup')
<table>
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
<table>
  <thead>
    <tr>  
    <th>Network</th>
    <th>Card No.</th>
    <th>Crypto Amount Send[USDT]</th>
    <th>Service Charges 1.5% [USDT]</th>
    <th>Crypto Amount Received[USDT]</th>
    <th>Fiat Amount Received[USD]</th>        
    <th>Fiat Amount Received[HKD]</th>  
    <th>Transaction Hash</th> 
    <th>Sending Wallet Address</th>                                                       
    <th>Transaction Date</th>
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
          <td style="width:100px;word-break: break-word;">{{ $rp['transaction_hash']}}</td>  
          <td >{{ $rp['sending_wallet_address']}}</td>               
          <td >{{ $rp['trans_date']}}</td>
      </tr>
      @endforeach
  </tbody>
</table>
@elseif($data_type=='topup_summary')
<table>
  <thead>
    <tr>  
    <th>Total Top-Up Amount[USD]</th>
    <th>Total Service Charges[USD]</th>                                                       
    <th>Date</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($data as $rp)
        <tr>        
          <td >{{ $rp['amount']}}</td>
          <td >{{ $rp['service_charges_value']}}</td>             
          <td >{{ $rp['trans_date']}}</td>
      </tr>
      @endforeach
  </tbody>
</table>
@elseif($data_type=='crypto_summary')
<table>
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
  @foreach ($data as $rp)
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
<table>
  <thead>
    <tr>  
    <th>Total Top-Up Amount[USD]</th>
    <th>Total Service Charges[USD]</th>                                                       
    <th>Date</th>
    </tr>
  </thead>
  <tbody>
  @foreach ($data as $rp)
        <tr>        
          <td >{{ $rp['amount']}}</td>
          <td >{{ $rp['service_charges_value']}}</td>             
          <td >{{ $rp['trans_date']}}</td>
      </tr>
      @endforeach
  </tbody>
</table>
@elseif($data_type=='pendin_topup')
<table>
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
<table>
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
<table>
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
              <td >{{ $rp['merchantName']}}</td>
              <td>{{$rp['refNumber']}}</td> 
              @endif
              <td >{{ $rp['transDate']}}</td>
          </tr>
      @endforeach
  </tbody>
</table>
@endif
