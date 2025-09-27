<!DOCTYPE html>
<html>
<head>
    <style>
        body { text-align: center; font-family: Arial, sans-serif; }
        .certificate { border: 10px solid #4CAF50; padding: 40px; margin: 20px; }
        h1 { font-size: 40px; }
        h2 { font-size: 28px; margin-top: 20px; }
        p { font-size: 18px; }
    </style>
</head>
<body>
    <div class="certificate">
        <h1>Certificate of Completion</h1>
        <p>This is to certify that</p>
        <h2>{{ $data->full_name }}</h2>
        <p>has successfully completed the project:</p>
        <h3>{{ $data->project->project_name }}</h3>
        <p>under the guidance of <strong>{{ $data->owner->name }}</strong>.</p>
        <p><i>Skills:</i> {{ $data->skills }}</p>
        <br><br>
        <p>Issued on: {{ \Carbon\Carbon::now()->format('M d, Y') }}</p>
    </div>
</body>
</html>
