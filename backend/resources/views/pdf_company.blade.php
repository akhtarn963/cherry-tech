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
    <b>Company Details</b>
    <br>
    <table class="table table-bordered" width="90%">
        <tr style="background-color:lightred">
          <td><b>Reg No</b></td>
          <td><b>Name</b></td>
          <td><b>Phone</b></td>
          <td><b>Email</b></td>
          <td><b>Country</b></td>
        </tr>
        <tr>
          <td>{{$application->company_name}}</td>
          <td>{{$application->reg_no}}</td>
          <td>{{$application->company_phone}}</td>
          <td>{{$application->company_email}}</td>
          <td>{{$application->country}}</td>
        </tr>
    </table>
    <br>
    <b>Application Details</b>
    <br>
    <table class="table table-bordered" width="90%">
        <tr style="background-color:lightyellow">
          <td><b>Ref No</b></td>
          <td><b>Application_date</b></td>
          <td><b>Meeting Time</b></td>
          <td><b>Status</b></td>
          <td><b>Completion Date</b></td>
        </tr>
        <tr>
          <td>{{$application->ref_no}}</td>
          <td>{{$application->application_date}}</td>
          <td>{{$application->meeting_time_from}}</td>
          <td>{{$application->meeting_status}}</td>
          <td>{{$application->completion_date}}</td>
        </tr>
    </table>
    <br>
    <b>Person Incharge</b>
    <br>
    <table class="table table-bordered" width="90%">
        <tr style="background-color:#ccffcc">
          <td><b>Name</b></td>
          <td><b>Phone</b></td>
          <td><b>Email</b></td>
          <td><b>User Type</b></td>
        </tr>
        <tr>
          <td>{{$application->first_name}} {{$application->last_name}}</td>
          <td>{{$application->phone}}</td>
          <td>{{$application->email}}</td>
          <td>{{$application->application_type}}</td>
        </tr>
    </table>
    <br>
    <b>Additional Information</b>
    <br>
    <table class="table table-bordered" width="90%">
        <tr style="background-color:lightblue">
          <td><b>DOB</b></td>
          <td><b>Gender</b></td>
          <td><b>Present Address</b></td>
          <td><b>Present Country</b></td>
          <td><b>Permanent Country</b></td>
        </tr>
        <tr>
          <td>{{date('d M, Y', strtotime($application->birth_date))}}</td>
          <td>{{ucfirst($application->gender)}}</td>
          <td>{{$application->present_address}}</td>
          <td>{{$application->present_country}}</td>
          <td>{{$application->perm_country}}</td>
        </tr>
    </table>
    <br>
    <table>
      @foreach($media_link as $application_id => $row) 
      @if($row['name'] == 'company_verification') 
        @continue;
      @endif
      <tr>
        <td><b>{{$row['title']}}</b><br></td>
      </tr>
      <tr>
        <td>&nbsp;&nbsp;&nbsp;&nbsp;<img src="{{$row['url']}}" alt="Test" width="400"><br></td>
      </tr>
      @endforeach
    </table>
  </body>
</html>
