<?php
include 'config.php';
$res = $conn->query("SELECT * FROM products WHERE section='الهواتف' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الهواتف 📱 - متجر الهواتف</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');

*{box-sizing:border-box}

body{margin:0;font-family:'Tajawal','Cairo',sans-serif;background:#fff8f0;color:#333;transition:.3s;text-align:center;}
.dark body{background:#1e1e1e;color:#ddd;}
header{background:#ff5500;color:#fff;padding:10px 16px;}
nav{display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.nav-center{margin-inline:auto;text-align:center;}
.nav-center h1{margin:0;}
nav .btn, .cart{background:#fff;color:#ff5500;border:none;border-radius:30px;padding:6px 8px;cursor:pointer;text-decoration:none;font-weight:700;transition:0.3s ease;}
nav .btn:hover, .cart:hover{background:#ff5500;color:#fff;transform: scale(1.05);box-shadow:0 0 5px #ff9900ff;}
.dropdown{position:relative;}
.dropdown-content{display:none;position:absolute;right:0;top:110%;background:#fff;border-radius:30px;min-width:160px;box-shadow:0 0 20px #ff9900ff;overflow:hidden;z-index:999;}
.dropdown-content a{display:block;padding:6px 10px;text-decoration:none;color:#333;transition:0.3s;}
.dropdown-content a:hover{background:#ff5500;color:#fff;}
.dropdown:hover .dropdown-content{display:block;}
.container{padding:16px;}

/* سلايدر احترافي */
.banner-slider{position:relative;overflow:hidden;border-radius:30px;margin-bottom:20px;height:250px;}
.banner-slider img{width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;opacity:0;transition:opacity 1s ease;}
.banner-slider img.active{opacity:1;}
.banner-btn{position:absolute;top:50%;transform:translateY(-50%);background: rgba(0,0,0,0.4);color:#fff;border:none;font-size:24px;padding:10px 16px;border-radius:50%;cursor:pointer;z-index:100;transition:0.3s;}
.banner-btn:hover{background: rgba(0,0,0,0.7);}
.prev{left:10px;} .next{right:10px;}
.banner-dots{position:absolute;bottom:15px;width:100%;text-align:center;z-index:100;}
.banner-dots span{display:inline-block;width:12px;height:12px;margin:0 4px;background:rgba(255,255,255,0.6);border-radius:50%;cursor:pointer;transition:0.3s;}
.banner-dots span.active{background:#ff5500;}

/* المنتجات */
h2{margin:18px 0 8px;}
.products{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;}
.card{background:#fff;border:1px solid #eee;border-radius:30px;padding:10px;text-align:center;transition:.3s;}
.card:hover{transform:translateY(-4px); box-shadow:0 0 20px #ff6600ff;}
.card img{width:100%;height:180px;object-fit:contain;background:#f7f7f7;border-radius:30px;}
.card h3{margin:10px 0 4px;font-size:18px;}
.price{color:#e60000;font-weight:700;font-size:18px;}
.row-btns{display:flex;gap:8px;justify-content:center;margin-top:8px;flex-wrap:wrap;}
.row-btns a, .row-btns button{border:none;border-radius:30px;padding:6px 10px;font-weight:700;cursor:pointer;text-decoration:none;transition:0.3s;}
.spec{background:#4CAF50;color:#fff;}
.spec:hover{background:#45a049;transform:scale(1.05);}
.add{background:#ff5500;color:#fff;}
.add:hover{background:#e64b00;transform:scale(1.05);}

/* زر تسجيل الدخول */
.auth-buttons{position:absolute;top:15px;right:110px;}
.auth-buttons .btn{background:orange;color:white;padding:4px 8px;margin:5px;border-radius:30px;font-weight:bold;text-decoration:none;transition:0.3s;}
.auth-buttons .btn:hover{background:darkorange;transform:scale(1.05);}

/* الفوتر */
footer{background:#ff5500;color:#fff;padding:20px;text-align:center;font-size:24px;display:flex;justify-content:center;gap:20px;flex-wrap:wrap;position:fixed;bottom:0;left:0;width:100%;z-index:100;}

/* الوضع الداكن */
.dark .card{background:#2c2c2c;border-color:#3a3a3a;}
.dark .dropdown-content{background:#2c2c2c;}
.dark .dropdown-content a{color:#ddd;}

/* متجاوب */
@media(max-width:600px){
  nav{justify-content:center;}
  .banner-slider{height:150px;}
  .auth-buttons{left:20px;top:10px;}
}


body{
    margin:0;
    font-family:'Cairo',sans-serif;
    background:#fff8f0;
    color:#333;
    transition: background 0.3s, color 0.3s;
}

.dark body,.dark{
    background:#1e1e1e;
    color:#ddd;
}

header{
    background:#ff7f50;
    color:#fff;
    padding:5px 15px;
}

nav{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.nav-center{
    margin-inline:auto;
    text-align:center;
}

.nav-center h1{margin:0}

/* أزرار القوائم والسلة */
nav .btn, .cart{
    background:#fff;
    color:#ff7f50;
    border:none;
    border-radius:30px;
    padding:5px 12px;
    cursor:pointer;
    text-decoration:none;
    font-weight:700;
    transition: 0.3s ease;
}

nav .btn:hover, .cart:hover{
    background:#ff7f50;
    color:#fff;
    transform: scale(1.05);
    box-shadow: 0 5px 5px rgba(255,127,80,0.4);
}

/* القائمة المنسدلة */
.dropdown{position:relative}

.dropdown-content{
    display:none;
    position:absolute;
    right:0;
    top:110%;
    background:#fff;
    border-radius:30px;
    min-width:160px;
    box-shadow:0 0 20px #ff7300ff;
    transition: 0.3s;
}

.dropdown-content a{
    display:block;
    padding:10px 12px;
    text-decoration:none;
    color:#333;
    transition: 0.3s;
}

.dropdown-content a:hover{
    background:#ff7f50;
    color:#fff;
}

.dropdown:hover .dropdown-content{display:block}

.container{padding:16px}

.products{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(180px,1fr));
    gap:16px;
}

/* بطاقة المنتج */
.card{
    background:#fff;
    border:1px solid #eee;
    border-radius:30px;
    padding:8px;
    text-align:center;
    transition:.3s;
}

.card:hover{
    transform:translateY(-4px);
    box-shadow:0 0 20px #ff9900ff;
}

.card img{
    width:100%;
    height:180px;
    object-fit:contain;
    background:#f7f7f7;
    border-radius:30px;
}

.card h3{
    margin:10px 0 4px;
    font-size:18px;
}

.price{
    color:#ff7f50;
    font-weight:700;
}

.row-btns{
    display:flex;
    gap:8px;
    justify-content:center;
    margin-top:8px;
    flex-wrap:wrap;
}

.row-btns a{
    border:none;
    border-radius:30px;
    padding:6px 10px;
    font-weight:700;
    cursor:pointer;
    text-decoration:none;
    transition: 0.3s ease;
}

/* أزرار المنتج */
.row-btns a.spec{
    background:#ff5500;
    color:#fff;
}

.row-btns a.spec:hover{
    background:#ff7f50;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(255,85,0,0.4);
}

.row-btns a.add{
    background:#ff7f50;
    color:#fff;
}

.row-btns a.add:hover{
    background:#ff5500;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(255,85,0,0.4);
}

/* الوضع الداكن */
.dark .card{background:#2c2c2c;border-color:#3a3a3a}
.dark .dropdown-content{background:#2c2c2c}
.dark .dropdown-content a{color:#ddd}
</style>
<script>
function toggleDark(){
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('dark',document.documentElement.classList.contains('dark')?'1':'0');
}
window.addEventListener('DOMContentLoaded',()=>{
    if(localStorage.getItem('dark')==='1'){
        document.documentElement.classList.add('dark');
    }
});
</script>
</head>
<body>
<header>
  <nav>
    <div class="dropdown">
      <button class="btn">الأقسام ⬇️</button>
      <div class="dropdown-content">
        <a href="accessories.php">الإكسسوارات 🎧</a>
        <a href="computers.php">الحاسبات 💻</a>
        <a href="index.php">العروض 🔥</a>
      </div>
    </div>
    <div class="nav-center"><h1>متجر الهواتف</h1></div>
    <button class="btn" onclick="toggleDark()">🌙</button>
    <a class="cart" href="cart.php">🛒 السلة</a>
  </nav>
</header>

<main class="container">  
  <div class="products">
    <?php if($res->num_rows): while($p=$res->fetch_assoc()): ?>
      <div class="card">
        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <div class="price"><?= htmlspecialchars($p['price']) ?> د.ع</div>
        <div class="row-btns">
          <a class="spec" href="specs.php?id=<?= $p['id'] ?>">عرض المواصفات</a>
        </div>
      </div>
    <?php endwhile; else: ?>
      <p>لا يوجد منتجات ضمن هذا القسم حالياً.</p>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
