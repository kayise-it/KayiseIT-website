<!DOCTYPE html>
<html>
<head>
    <title>New contact form submission</title>
</head>
<body>
    <h1>New contact form submission</h1>
    <p>Name: {{ $data['name'] }}</p>
<p>Email: {{ $data['email'] }}</p>
<p>Subject: {{ $data['subject'] }}</p>
<p style="white-space: pre-line;">Message: {{ $data['message'] }}</p>

</body>
</html>
