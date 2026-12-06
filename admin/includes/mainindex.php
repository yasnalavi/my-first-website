<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>پنل مدیریت | افزودن لباس</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700&display=swap">
<style>
:root{
  --ink:#1d2433;
  --ink-soft:#5b6578;
  --line:#e3dfe6;
  --bg:#f6f4f7;
  --card:#ffffff;
  --side:#2a1f2d;
  --side-text:#d6cbd9;
  --accent:#c2410c;
  --accent-dark:#9a3412;
  --danger:#d64545;
  --radius:10px;
  --side-w:260px;
}
*{box-sizing:border-box;margin:0;padding:0}
body{
  font-family:"Vazirmatn",Tahoma,Arial,sans-serif;
  background:var(--bg);
  color:var(--ink);
  line-height:1.7;
}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit;color:inherit}
:focus-visible{outline:3px solid #f5b48f;outline-offset:2px}

.layout{display:flex;min-height:100vh}
.toggle{position:absolute;opacity:0;pointer-events:none}

/* ---------- Sidebar ---------- */
.sidebar{
  width:var(--side-w);
  background:var(--side);
  color:var(--side-text);
  display:flex;flex-direction:column;
  position:sticky;top:0;height:100vh;
  flex-shrink:0;
}
.manager{padding:28px 22px 22px;border-bottom:1px solid #3d2f41}
.avatar{
  width:56px;height:56px;border-radius:50%;
  background:var(--accent);color:#fff;
  display:grid;place-items:center;
  font-weight:700;font-size:1.3rem;margin-bottom:12px;
}
.manager strong{display:block;color:#fff;font-size:1.05rem}
.manager span{font-size:.85rem;color:#a898ad}
.nav{list-style:none;padding:14px 12px;flex:1;overflow-y:auto}
.nav a{
  display:flex;align-items:center;gap:12px;
  padding:11px 14px;border-radius:8px;font-size:.95rem;
  transition:background .15s,color .15s;
}
.nav a:hover{background:#38293c;color:#fff}
.nav a.active{background:var(--accent);color:#fff}
.nav svg{width:20px;height:20px;flex-shrink:0;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.nav .sep{height:1px;background:#3d2f41;margin:10px 6px}

/* ---------- Main ---------- */
.main{flex:1;min-width:0;display:flex;flex-direction:column}
.topbar{
  background:var(--card);
  border-bottom:1px solid var(--line);
  padding:14px 28px;
  display:flex;align-items:center;gap:14px;
  position:sticky;top:0;z-index:5;
}
.burger{
  display:none;cursor:pointer;
  width:42px;height:42px;border-radius:8px;
  border:1px solid var(--line);place-items:center;
}
.burger svg{width:22px;height:22px;stroke:var(--ink);fill:none;stroke-width:2;stroke-linecap:round}
.topbar h1{font-size:1.2rem;font-weight:700}
.topbar .crumb{font-size:.85rem;color:var(--ink-soft);margin-inline-start:auto}
.content{padding:28px;max-width:900px;width:100%}

/* ---------- Cards & form ---------- */
.card{
  background:var(--card);
  border:1px solid var(--line);
  border-radius:var(--radius);
  padding:24px;margin-bottom:22px;
}
.card h2{font-size:1.05rem;margin-bottom:4px}
.card .hint{font-size:.85rem;color:var(--ink-soft);margin-bottom:18px}

.grid{display:grid;gap:16px 18px;grid-template-columns:repeat(2,1fr)}
.grid .span2{grid-column:1/-1}

.field label,.field .lbl{display:block;font-size:.88rem;font-weight:500;margin-bottom:6px}
.field .req{color:var(--danger)}
.field input[type=text],.field input[type=number],.field select,.field textarea{
  width:100%;padding:10px 12px;background:#fff;
  border:1px solid #d3ccd8;border-radius:8px;
  transition:border-color .15s, box-shadow .15s;
}
.field input:focus,.field select:focus,.field textarea:focus{
  outline:none;border-color:var(--accent);
  box-shadow:0 0 0 3px rgba(194,65,12,.18);
}
.field textarea{min-height:110px;resize:vertical}
.unit{position:relative}
.unit input{padding-inline-end:58px!important}
.unit em{
  position:absolute;inset-block:0;inset-inline-end:12px;
  display:flex;align-items:center;
  font-style:normal;font-size:.8rem;color:var(--ink-soft);pointer-events:none;
}

/* ---------- Sizes ---------- */
.sizes{display:flex;flex-wrap:wrap;gap:8px}
.sizes label{margin:0;cursor:pointer}
.sizes input{position:absolute;opacity:0}
.sizes span{
  display:inline-block;min-width:46px;text-align:center;
  padding:7px 12px;border:1px solid #d3ccd8;border-radius:8px;
  font-size:.88rem;background:#fff;transition:all .15s;
}
.sizes input:checked + span{background:var(--accent);border-color:var(--accent);color:#fff}
.sizes input:focus-visible + span{outline:3px solid #f5b48f;outline-offset:2px}

/* ---------- Upload ---------- */
.upload{
  border:2px dashed #cbbfd0;border-radius:var(--radius);
  padding:26px;display:flex;flex-wrap:wrap;gap:18px;align-items:center;
  background:#fbf9fc;
}
.upload input[type=file]{display:none}
.preview{
  width:110px;height:130px;border-radius:8px;background:#eee8f0;overflow:hidden;
  display:grid;place-items:center;color:var(--ink-soft);font-size:.8rem;text-align:center;
}
.preview img{width:100%;height:100%;object-fit:cover}
.upload p{font-size:.88rem;color:var(--ink-soft)}

/* ---------- Buttons ---------- */
.btn{
  display:inline-block;cursor:pointer;
  padding:10px 22px;border-radius:8px;border:1px solid transparent;
  font-weight:500;transition:background .15s;
}
.btn-primary{background:var(--accent);color:#fff}
.btn-primary:hover{background:var(--accent-dark)}
.btn-ghost{background:#fff;border-color:#d3ccd8}
.btn-ghost:hover{background:#f4f0f6}
.actions{display:flex;gap:12px;flex-wrap:wrap}

/* ---------- Responsive ---------- */
@media (max-width:860px){
  .burger{display:grid}
  .sidebar{
    position:fixed;top:0;bottom:0;inset-inline-start:0;z-index:20;
    transform:translateX(100%);transition:transform .25s ease;
  }
  .toggle:checked ~ .layout .sidebar{transform:translateX(0)}
  .backdrop{display:none;position:fixed;inset:0;background:rgba(20,10,25,.5);z-index:15}
  .toggle:checked ~ .layout .backdrop{display:block}
  .topbar{padding:12px 16px}
  .content{padding:18px 14px}
  .card{padding:18px}
}
@media (max-width:560px){
  .grid{grid-template-columns:1fr}
  .topbar .crumb{display:none}
  .actions .btn{flex:1;text-align:center}
}
@media (prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>

<input type="checkbox" id="menu" class="toggle" aria-hidden="true">

<div class="layout">

  <!-- ===== Sidebar ===== -->
  <aside class="sidebar">
    <div class="manager">
      <div class="avatar">م</div>
      <strong> <?php echo $_SESSION["yasnaAdmin"] ; ?></strong>
      <span>کد مدیر: 1001</span>
    </div>

    <ul class="nav">
      <li><a href="#">
        <svg viewBox="0 0 24 24"><path d="M3 12l9-8 9 8M5 10v10h14V10"/></svg>داشبورد</a></li>
      <li><a href="#" class="active">
        <svg viewBox="0 0 24 24"><path d="M8 3l-5 3 2 4 3-1v12h8V9l3 1 2-4-5-3a4 4 0 0 1-8 0z"/></svg>افزودن لباس</a></li>
      <li><a href="#">
        <svg viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>لیست محصولات</a></li>
      <li><a href="#">
        <svg viewBox="0 0 24 24"><path d="M6 6h15l-2 9H8L6 3H3M9 20h.01M18 20h.01"/></svg>سفارش‌ها</a></li>
      <li><a href="#">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>کاربران</a></li>
      <li class="sep"></li>
      <!-- ثبت عکس: آخرین آیتم سایدبار -->
      <li><a href="#upload">
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg>ثبت عکس</a></li>
    </ul>
  </aside>
  <label for="menu" class="backdrop" aria-label="بستن منو"></label>

  <!-- ===== Main ===== -->
  <div class="main">
    <header class="topbar">
      <label for="menu" class="burger" aria-label="باز کردن منو">
        <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </label>
      <h1>افزودن لباس جدید</h1>
      <span class="crumb">محصولات / افزودن لباس</span>
    </header>

    <main class="content">
      <form action="index.php?action=insert" method="post" enctype="multipart/form-data">

        <!-- اطلاعات اصلی -->
        <section class="card">
          <h2>اطلاعات اصلی</h2>
          <p class="hint">نام، دسته‌بندی و قیمتی که در فروشگاه نمایش داده می‌شود.</p>
          <div class="grid">
            <div class="field span2">
              <label for="name">نام محصول <span class="req">*</span></label>
              <input id="name" name="name" type="text" required placeholder="مثلاً پیراهن مردانه کتان">
            </div>
            <div class="field">
              <label for="category">دسته‌بندی <span class="req">*</span></label>
              <select id="category" name="category" required>
                <option value="">انتخاب کنید</option>
                <option>مردانه</option>
                <option>زنانه</option>
                <option>بچگانه</option>
              </select>
            </div>
            <div class="field">
              <label for="brand">برند</label>
              <input id="brand" name="brand" type="text">
            </div>
            <div class="field">
              <label for="price">قیمت <span class="req">*</span></label>
              <div class="unit">
                <input id="price" name="price" type="number" min="0" required>
                <em>تومان</em>
              </div>
            </div>
            <div class="field">
              <label for="stock">موجودی</label>
              <div class="unit">
                <input id="stock" name="stock" type="number" min="0" value="1">
                <em>عدد</em>
              </div>
            </div>
            <div class="field">
              <label for="color">رنگ</label>
              <input id="color" name="color" type="text" placeholder="مثلاً سرمه‌ای">
            </div>
            <div class="field">
              <label for="fabric">جنس پارچه</label>
              <input id="fabric" name="fabric" type="text" placeholder="مثلاً کتان">
            </div>
            <div class="field span2">
              <span class="lbl">سایزها</span>
              <div class="sizes">
                <label><input type="hidden" name="size" value="free"></label>
                <span>فری سایز</span>
              </div>
            </div>
            <div class="field span2">
              <label for="desc">توضیحات</label>
              <textarea id="desc" name="description"></textarea>
            </div>
          </div>
        </section>

        <!-- ثبت عکس -->
        <section class="card" id="upload">
          <h2>تصویر محصول</h2>
          <p class="hint">فرمت‌های JPG، PNG و WEBP.</p>
          <div class="upload">
            <div class="preview" id="preview">بدون تصویر</div>
            <div>
              <label for="image" class="btn btn-ghost">ثبت عکس</label>
              <input id="image" name="image" type="file" accept="image/*">
              <p id="fileName">فایلی انتخاب نشده است.</p>
            </div>
          </div>
        </section>

        <div class="actions">
          <button type="submit" class="btn btn-primary">ذخیره محصول</button>
          <button type="reset" class="btn btn-ghost" id="resetBtn">پاک کردن فرم</button>
        </div>

      </form>
    </main>
  </div>
</div>

<script>
  var input = document.getElementById('image');
  var preview = document.getElementById('preview');
  var fileName = document.getElementById('fileName');

  input.addEventListener('change', function () {
    var f = input.files[0];
    if (!f) return;
    fileName.textContent = f.name;
    var reader = new FileReader();
    reader.onload = function (e) {
      preview.innerHTML = '<img alt="پیش‌نمایش" src="' + e.target.result + '">';
    };
    reader.readAsDataURL(f);
  });

  document.getElementById('resetBtn').addEventListener('click', function () {
    preview.textContent = 'بدون تصویر';
    fileName.textContent = 'فایلی انتخاب نشده است.';
  });
</script>
</body>
</html>
