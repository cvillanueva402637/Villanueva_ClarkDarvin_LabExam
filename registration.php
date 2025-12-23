<?php
// Registration page layout matching provided design.
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register - Skills Clinic</title>
	<style>
		:root{--accent:#e7a33a;--bg:#f3e0c7}
		*{box-sizing:border-box;font-family:Inter,Segoe UI,Arial,sans-serif}
		body,html{height:100%;margin:0}
		.wrap{display:flex;height:100vh}
		.left{flex:1;background:#fff;display:flex;align-items:center;justify-content:center;padding:40px}
		.right{flex:1;background:var(--bg);display:flex;align-items:center;justify-content:center}
		.card{max-width:420px;width:100%}
		.logo{display:flex;align-items:center;justify-content:center;margin-bottom:18px}
		.logo img{width:88px;height:88px;object-fit:contain}
		h1{letter-spacing:1px;margin:0 0 18px;font-size:28px;text-align:center}
		.field{margin-bottom:14px}
		label{display:block;font-size:13px;color:#333;margin-bottom:6px}
		input[type="text"],input[type="email"],input[type="password"]{width:100%;padding:12px 14px;border:1px solid #e6e6e6;border-radius:10px;background:#fbfbfb}
		.btn{display:inline-block;padding:12px 24px;border-radius:10px;border:0;background:var(--accent);color:#111;font-weight:600;cursor:pointer;width:100%}
		.small{font-size:12px;color:#777;text-align:center;margin-top:10px}
		.right-inner{text-align:center}
		.avatar{width:240px;height:240px;border-radius:16px;background:rgba(0,0,0,0.06);display:inline-flex;align-items:center;justify-content:center;margin-bottom:18px}
		.brand{font-size:22px;font-weight:700;letter-spacing:1px}
		a.back{color:var(--accent);font-weight:600;text-decoration:none}
		@media(max-width:800px){.wrap{flex-direction:column}.right{height:320px}}
	</style>
</head>
<body>
	<div class="wrap">
		<div class="left">
			<div class="card">
				<div class="logo">
					<img src="https://via.placeholder.com/88x88.png?text=SC" alt="Skills Clinic">
				</div>
				<h1>REGISTER</h1>

				<form method="post" action="registration.php">
					<div class="field">
						<label for="fullname">Full Name</label>
						<input id="fullname" name="fullname" type="text" placeholder="Enter your full name" required>
					</div>
					<div class="field">
						<label for="email">Email</label>
						<input id="email" name="email" type="email" placeholder="Enter your email" required>
					</div>
					<div class="field">
						<label for="username">Username</label>
						<input id="username" name="username" type="text" placeholder="Enter your username" required>
					</div>
					<div class="field">
						<label for="password">Password</label>
						<input id="password" name="password" type="password" placeholder="Enter your password" required>
					</div>

					<div style="margin-top:12px">
						<button class="btn" type="submit">Register</button>
					</div>
				</form>

				<div class="small">Already have an account? <a class="back" href="login.php">Back to Login</a></div>
			</div>
		</div>

		<div class="right">
			<div class="right-inner">
				<div class="avatar" aria-hidden="true">
					<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect x="6" y="24" width="52" height="26" rx="3" fill="#222"/>
						<rect x="10" y="28" width="44" height="18" rx="2" fill="#444"/>
						<rect x="18" y="34" width="28" height="2" rx="1" fill="#C6B280"/>
						<circle cx="32" cy="16" r="14" fill="#111"/>
						<rect x="26" y="10" width="12" height="6" rx="1" fill="#0b0b0b"/>
					</svg>
				</div>
				<div class="brand">SKILLS CLINIC</div>
			</div>
		</div>
	</div>
</body>
</html>

