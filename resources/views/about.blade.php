<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>About Page</title>
	<style>
		body {
			margin: 0;
			padding: 0;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			background: linear-gradient(135deg, #89f7fe, #66a6ff);
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			min-height: 100vh;
		}

		h1 {
			color: #333;
			background-color: #fff;
			padding: 20px 40px;
			border-radius: 10px;
			box-shadow: 0 4px 6px rgba(0,0,0,0.1);
		}

		a {
			margin-top: 20px;
			text-decoration: none;
			color: white;
			background-color: #ff6b6b;
			padding: 12px 25px;
			border-radius: 5px;
			font-weight: bold;
			transition: background 0.3s ease;
		}

		a:hover {
			background-color: #ee5253;
		}
	</style> <!-- ✅ This was missing -->
</head>
<body>
	<h1>This is About Page from Controller</h1>
	<a href="{{ route('contact.page') }}">Go to Contact</a>
</body>
</html>
