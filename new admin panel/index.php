<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login — Admin Portal</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
*{
  box-sizing:border-box;
}

body{
  font-family:Poppins,sans-serif;
  margin:0;
  min-height:100vh;
  background: linear-gradient(180deg, #022027 0%, #031d22 40%, #000000 100%);
  overflow:hidden;
  position:relative;
}

/* ===== BACKGROUND ===== */
.wave{
  position:absolute;
  inset:0;
  background:radial-gradient(circle at center,
    rgba(0,200,220,0.22) 0%,
    rgba(0,0,0,0) 70%);
  filter:blur(80px);
  z-index:1;
}

.bg-curves{
  position:absolute;
  inset:0;
  pointer-events:none;
  z-index:2;
}
.bg-curves path{
  fill:rgba(0,190,225,0.16);
}

.shape{
  position:absolute;
  border-radius:50%;
  opacity:0.12;
  animation:float 6s ease-in-out infinite;
  z-index:2;
}
.shape1{width:180px;height:180px;background:#d4af37;top:6%;left:8%;}
.shape2{width:120px;height:120px;background:#b48c2c;bottom:8%;right:12%;}

@keyframes float{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-18px);}
}

/* ===== CENTER WRAPPER ===== */
.page-wrapper{
  position:relative;
  z-index:5;
  width:100%;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
}

/* ===== GLASS CARD ===== */
.glass-box{
  width:430px;
  padding:32px;
  border-radius:20px;
  backdrop-filter:blur(14px);
  background:rgba(10,20,22,0.35);
  border:1px solid rgba(212,175,55,0.45);
  color:#fff;
  animation:fadeIn .8s ease;
}

/* inputs */
.glass-box .form-control{
  background:rgba(255,255,255,0.15);
  border:none;
  color:#fff;
}
.glass-box .form-control::placeholder{
  color:#d1d5d6;
}
.glass-box .form-control:focus{
  background:rgba(255,255,255,0.20);
  box-shadow:none;
  color:#fff;
}

/* button */
.btn-custom{
  background:#d4af37;
  color:#0a1f28;
  font-weight:600;
  border-radius:10px;
}
.btn-custom:hover{
  background:#b48c2c;
}

.illustration img{
  width:42px;
  height:42px;
  border-radius:6px;
  display:block;
  margin:auto;
}

@keyframes fadeIn{
  from{opacity:0;transform:translateY(18px);}
  to{opacity:1;transform:translateY(0);}
}

/* mobile */
@media(max-width:480px){
  .glass-box{width:92%;}
}
</style>
</head>

<body>

<!-- BACKGROUND -->
<div class="wave"></div>

<svg class="bg-curves" viewBox="0 0 1920 1080" preserveAspectRatio="none">
  <path d="M0,700 C500,500 900,900 1920,400 L1920,1080 L0,1080 Z"/>
  <path d="M0,820 C600,620 1200,1000 1920,520 L1920,1080 L0,1080 Z"
        fill="rgba(0,190,225,0.10)"/>
</svg>

<div class="shape shape1"></div>
<div class="shape shape2"></div>

<!-- CENTER FORM -->
<div class="page-wrapper">
  <div class="glass-box shadow-lg">

    <div class="illustration mb-3">
      <img src="images/img10.jpg" alt="">
    </div>

    <h3 class="text-center fw-bold">Welcome Back</h3>
    <p class="text-center mb-4">Login to continue</p>

    <form action="login" method="post">

      <div class="mb-3">
        <input type="email" name="email" class="form-control"
        placeholder="Email"
        value="<?php if(isset($_COOKIE['email'])) echo $_COOKIE['email']; ?>"
        required>
      </div>

      <div class="mb-3">
        <input type="password" name="password" class="form-control"
        placeholder="Password"
        value="<?php if(isset($_COOKIE['password'])) echo $_COOKIE['password']; ?>"
        required>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" value="rem" name="rem">
        <label class="form-check-label text-white">
          Remember this device
        </label>
      </div>

      <button type="submit" name="submit" class="btn btn-custom w-100 py-2">
        Login
      </button>

    </form>
  </div>
</div>

</body>
</html>
