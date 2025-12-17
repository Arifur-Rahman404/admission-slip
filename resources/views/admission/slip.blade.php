<!DOCTYPE html>
<html>
<head>
    <title>Acknowledgement Slip</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2, h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 5px; text-align: center; }
        .no-border td { border: none; text-align: left; }
    </style>
</head>
<body>

<h3>Undergraduate Admission 2021-22</h3>
<h2>Acknowledgement Slip</h2>

<table class="no-border">
    <tr>
        <td><b>UNIT:</b> {{ $data['unit'] }}</td>
        <td style="text-align:right"><b>GST ROLL:</b> {{ $data['gst_roll'] }}</td>
    </tr>
</table>

<br>

<table class="no-border">
    <tr>
        <td width="70%">
            <b>Candidate:</b> {{ $data['candidate'] }}<br>
            <b>Father:</b> {{ $data['father'] }}<br>
            <b>Mother:</b> {{ $data['mother'] }}<br>
            <b>Quota:</b> {{ $data['quota'] }}<br>
            <b>Last Modified:</b> {{ $data['last_modified'] }}
        </td>

        <td width="30%" style="text-align:right">
            <img src="{{ $data['photo'] }}" width="120" height="140"
                 style="border:1px solid #000;">
        </td>
    </tr>
</table>

<br>

<table>
    <tr>
        <th>Status</th>
        <th>Bill No.</th>
        <th>Amount</th>
    </tr>
    @foreach($data['payments'] as $pay)
    <tr>
        <td>{{ $pay['status'] }}</td>
        <td>{{ $pay['bill'] }}</td>
        <td>{{ $pay['amount'] }}</td>
    </tr>
    @endforeach
</table>

<br>

<h3>Subject Choice Order</h3>

<table>
    <tr>
        <th>Subject</th>
        <th>Choice</th>
    </tr>
    @foreach($data['subjects'] as $sub)
    <tr>
        <td>{{ $sub['name'] }}</td>
        <td>{{ $sub['choice'] }}</td>
    </tr>
    @endforeach
</table>

<br>

<p><b>Note:</b> Pay your bill using DBBL Mobile Banking (Rocket).Please visit "Payment instruction" page on the website for detail instruction.</p>

</body>
</html>
