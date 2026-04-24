<!DOCTYPE html>
<html>
<head>
    <title>Login Test</title>
</head>
<body>

<h2>Login User Test</h2>

@if(session('success'))
<p style="color:green;">{{ session('success') }}</p>
@endif

@if(session('error'))
<p style="color:red;">{{ session('error') }}</p>
@endif

<form method="POST" action="/login-test">
    @csrf

    <label>Email</label><br>
    <input type="email" name="email"><br><br>

    <label>Password</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>