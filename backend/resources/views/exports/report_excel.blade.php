
    <table>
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
