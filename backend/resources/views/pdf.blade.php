<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>
    <table class="table table-bordered">
      <thead>
        <tr>
          <td><b>User Details</b></td>
          <td><b></b></td>
          <td><b></b></td>     
          <td><b></b></td>     
          <td><b></b></td>     
        </tr>
        <tr>
          <td><b>Name</b></td>
          <td><b>Phone</b></td>
          <td><b>Country Code</b></td>
          <td><b>Email</b></td>
          <td><b>User Type</b></td>
        </tr>
      </thead>
      <tbody>
      <tr>
        <td>{{$user->first_name}} {{$user->last_name}}</td>
        <td>{{$user->phone}}</td>
        <td>{{$user->country_code}}</td>
        <td>{{$user->email}}</td>
        <td>{{$user->user_type}}</td>
      </tr>
      <tr>
        <td><b>Application Details</b></td>
        <td colspan="4">
        </td>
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
        <td><b>Media</b></td>
        <td colspan="4">
        </td>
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
