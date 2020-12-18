<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>
    <table class="table table-bordered">
      <tbody>
        <tr>
          <td colspan="5">&nbsp;</td>
        </tr>
        <tr>
          <td colspan="5"><b>Company Details</b></td>
        </tr>
        <tr>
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
        <tr>
          <td colspan="5">&nbsp;</td>
        </tr>
        <tr>
          <td colspan="5"><b>Application Details</b></td>
        </tr>
        <tr>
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
        <tr>
          <td colspan="5">&nbsp;</td>
        </tr>
        <tr>
          <td colspan="5"><b>Person Incharge</b></td>
        </tr>
        <tr>
          <td><b>Name</b></td>
          <td><b>Phone</b></td>
          <td><b>Email</b></td>
          <td><b>User Type</b></td>
          <td><b></b></td>
        </tr>
        <tr>
          <td>{{$application->first_name}} {{$application->last_name}}</td>
          <td>{{$application->phone}}</td>
          <td>{{$application->email}}</td>
          <td>{{$application->application_type}}</td>
          <td></td>
        </tr>
        <tr>
          <td colspan="5">&nbsp;</td>
        </tr>
        <tr>
          <td colspan="5"><b>Additional Information</b></td>
        </tr>
        <tr>
          <td><b>DOB</b></td>
          <td><b>Gender</b></td>
          <td><b>Present Address</b></td>
          <td><b>Present Country</b></td>
          <td><b>Permanent Country</b></td>
          <td><b></b></td>
        </tr>
        <tr>
          <td>{{date('d M, Y', strtotime($application->birth_date))}}</td>
          <td>{{ucfirst($application->gender)}}</td>
          <td>{{$application->present_address}}</td>
          <td>{{$application->present_country}}</td>
          <td>{{$application->perm_country}}</td>
          <td></td>
        </tr>
        <tr>
          <td colspan="5">&nbsp;</td>
        </tr>
        <tr>
          <td colspan="5"><b>Media</b></td>
        </tr>
        @foreach($media_link as $application_id => $row) 
        <tr>
          <td><b>{{$row['title']}}</b></td>
          <td colspan="4">
            <img src="{{$row['url']}}" alt="Test" width="400">
          </td>
        </tr>
        @endforeach
        </tbody>
    </table>
  </body>
</html>
