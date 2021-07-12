@if($data_type=='topup')
<table>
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
<table>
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
<table>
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
