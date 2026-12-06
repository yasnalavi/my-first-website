<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ورود به پنل مدیریت</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700&display=swap">
<style>
:root{
  --ink:#1d2433;
  --ink-soft:#5b6578;
  --line:#d3ccd8;
  --bg:#f6f4f7;
  --side:#2a1f2d;
  --accent:#c2410c;
  --accent-dark:#9a3412;
  --radius:10px;
}
*{box-sizing:border-box;margin:0;padding:0}
body{
  font-family:"Vazirmatn",Tahoma,Arial,sans-serif;
  background:var(--bg);
  color:var(--ink);
  line-height:1.7;
  min-height:100vh;
}
a{color:var(--accent)}
a:hover{color:var(--accent-dark)}
button,input{font:inherit;color:inherit}
:focus-visible{outline:3px solid #f5b48f;outline-offset:2px}

.page{display:grid;grid-template-columns:1fr 1fr;min-height:100vh}

/* ---------- Brand panel ---------- */
.brand{
  background:var(--side);
  color:#d6cbd9;
  display:flex;flex-direction:column;
  justify-content:center;align-items:center;
  padding:48px 40px;
  text-align:center;
}
.brand svg{width:min(260px,60%);height:auto;margin-bottom:32px}
.brand h2{color:#fff;font-size:1.6rem;margin-bottom:8px}
.brand p{max-width:340px;font-size:.95rem;color:#a898ad}

/* ---------- Form panel ---------- */
.panel{display:grid;place-items:center;padding:32px 20px}
.box{
  width:100%;max-width:400px;
  background:#fff;
  border:1px solid #e3dfe6;
  border-radius:var(--radius);
  padding:32px 28px;
}
.box h1{font-size:1.4rem;margin-bottom:4px}
.box .sub{font-size:.9rem;color:var(--ink-soft);margin-bottom:24px}

.alert{
  display:none;
  background:#fdeeee;border:1px solid #f1c3c3;color:#9d2b2b;
  border-radius:8px;padding:10px 12px;font-size:.88rem;margin-bottom:16px;
}
.alert.show{display:block}

.field{margin-bottom:16px}
.field label{display:block;font-size:.88rem;font-weight:500;margin-bottom:6px}
.field input[type=text],
.field input[type=password]{
  width:100%;padding:11px 12px;
  background:#fff;border:1px solid var(--line);border-radius:8px;
  transition:border-color .15s, box-shadow .15s;
}
.field input:focus{
  outline:none;border-color:var(--accent);
  box-shadow:0 0 0 3px rgba(194,65,12,.18);
}
.pass{position:relative}
.pass input{padding-inline-end:64px!important}
.pass button{
  position:absolute;inset-block:6px;inset-inline-end:6px;
  background:#f1ecf3;border:0;border-radius:6px;
  padding:0 10px;font-size:.78rem;cursor:pointer;color:var(--ink-soft);
}
.pass button:hover{background:#e6dfe9}

.row{
  display:flex;justify-content:space-between;align-items:center;
  flex-wrap:wrap;gap:8px;
  font-size:.88rem;margin-bottom:20px;
}
.row label{display:flex;align-items:center;gap:8px;cursor:pointer}
.row input{width:16px;height:16px;accent-color:var(--accent)}

.btn{
  width:100%;cursor:pointer;
  padding:12px;border:0;border-radius:8px;
  background:var(--accent);color:#fff;font-weight:500;
  transition:background .15s;
}
.btn:hover{background:var(--accent-dark)}

/* ---------- Responsive ---------- */
@media (max-width:860px){
  .page{grid-template-columns:1fr}
  .brand{padding:28px 20px}
  .brand svg{width:90px;margin-bottom:14px}
  .brand h2{font-size:1.2rem;margin-bottom:0}
  .brand p{display:none}
}
@media (max-width:420px){
  .box{padding:24px 18px}
}
@media (prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>
<div class="page">

  <section class="brand">
    <svg viewBox="0 0 240 200" fill="none" stroke="#e8875a" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" role="img" aria-label="لباس">
      <path d="M120 40v-8a10 10 0 1 1 10 10" />
      <path d="M120 40L18 112a8 8 0 0 0 5 14h194a8 8 0 0 0 5-14z" fill="#38293c"/>
      <path d="M40 126v0" />
    </svg>
    <h2>پنل مدیریت فروشگاه لباس</h2>
    <p>محصولات، موجودی و سفارش‌ها را از یک‌جا مدیریت کنید.</p>
  </section>

  <section class="panel">
    <div class="box">
      <h1>ورود مدیر</h1>
      <p class="sub">برای ادامه، اطلاعات حساب خود را وارد کنید.</p>

      <!-- پیام خطا: در PHP کلاس show را اضافه کنید -->
      <div class="alert" id="alert" role="alert">نام کاربری یا رمز عبور اشتباه است.</div>

      <form action="index.php?page=login&&action=login" method="post" id="loginForm" novalidate>
        <div class="field">
          <label for="username">نام کاربری یا کد مدیر</label>
          <input id="username" name="user" type="text" autocomplete="username" required>
        </div>

        <div class="field">
          <label for="password">رمز عبور</label>
          <div class="pass">
            <input id="password" name="pass" type="password" autocomplete="current-password" required>
            
          </div>
        </div>

        <div class="row">
          <label><input type="checkbox" name="remember"> مرا به خاطر بسپار</label>
          <a href="#">رمز را فراموش کرده‌اید؟</a>
        </div>

        <button type="submit" class="btn">ورود به پنل</button>
      </form>
    </div>
  </section>

</div>

<script>
  var pass = document.getElementById('password');

  // بررسی ساده سمت کاربر؛ اعتبارسنجی اصلی باید در PHP انجام شود
  document.getElementById('loginForm').addEventListener('submit', function (e) {
    var u = document.getElementById('username').value.trim();
    var alertBox = document.getElementById('alert');
    if (!u || !pass.value) {
      e.preventDefault();
      alertBox.textContent = 'نام کاربری و رمز عبور را وارد کنید.';
      alertBox.classList.add('show');
    }
  });
</script>
</body>
</html>
