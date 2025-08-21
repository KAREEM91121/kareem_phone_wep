<?php
include 'config.php';
$res = $conn->query("SELECT * FROM products WHERE section='الإكسسوارات' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"><title>الإكسسوارات 🎧 - متجر الهواتف</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>



.dark body,.dark{
    background:#1e1e1e;
    color:#ddd;
}

header{
    background:#ff7f50;
    color:#fff;
    padding:10px 16px;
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
    padding:8px 12px;
    cursor:pointer;
    text-decoration:none;
    font-weight:700;
    transition: 0.3s ease;
}

nav .btn:hover, .cart:hover{
    background:#ff7f50;
    color:#fff;
    transform: scale(1.05);
     box-shadow:0 0 20px #ff9900ff;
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
    box-shadow:0 0 20px #ff9900ff;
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
    padding:10px;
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
     box-shadow:0 0 20px #ff9900ff;
}

.row-btns a.add{
    background:#ff7f50;
    color:#fff;
}

.row-btns a.add:hover{
    background:#ff5500;
    transform: scale(1.05);
     box-shadow:0 0 20px #ff9900ff;
}

/* الوضع الداكن */
.dark .card{background:#2c2c2c;border-color:#3a3a3a}
.dark .dropdown-content{background:#2c2c2c}
.dark .dropdown-content a{color:#ddd}

@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
*{box-sizing:border-box} body{margin:0;font-family:'Cairo',sans-serif;background:#fff8f0;color:#333}
.dark body,.dark{background:#1e1e1e;color:#ddd}
header{background:#ff7f50;color:#fff;padding:10px 16px}
nav{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.nav-center{margin-inline:auto;text-align:center}
.nav-center h1{margin:0}
nav .btn, .cart{background:#fff;color:#ff7f50;border:none;border-radius:30px;padding:8px 12px;cursor:pointer;text-decoration:none;font-weight:700}
.dropdown{position:relative}
.dropdown-content{display:none;position:absolute;right:0;top:110%;background:#fff;border-radius:30px;min-width:160px; box-shadow:0 0 20px #ff9900ff;}
.dropdown-content a{display:block;padding:10px 12px;text-decoration:none;color:#333}
.dropdown:hover .dropdown-content{display:block}
.container{padding:16px}
.products{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px}
.card{background:#fff;border:1px solid #eee;border-radius:30px;padding:10px;text-align:center;transition:.2s}
.card:hover{transform:translateY(-4px); box-shadow:0 0 20px #ff9900ff;}
.card img{width:100%;height:180px;object-fit:contain;background:#f7f7f7;border-radius:30px}
.card h3{margin:10px 0 4px;font-size:18px}
.price{color:#ff7f50;font-weight:700}
.row-btns{display:flex;gap:8px;justify-content:center;margin-top:8px;flex-wrap:wrap}
.row-btns a{border:none;border-radius:30px;padding:6px 10px;font-weight:700;cursor:pointer;text-decoration:none}
.spec{background:#4CAF50;color:#fff}
.add{background:#ff7f50;color:#fff}
.dark .card{background:#2c2c2c;border-color:#3a3a3a}
.dark .dropdown-content{background:#2c2c2c}
.dark .dropdown-content a{color:#ddd}
</style>
<script>
function toggleDark(){document.documentElement.classList.toggle('dark');localStorage.setItem('dark',document.documentElement.classList.contains('dark')?'1':'0')}
window.addEventListener('DOMContentLoaded',()=>{if(localStorage.getItem('dark')==='1'){document.documentElement.classList.add('dark')}})
</script>
</head>
<body>
<header>
  <nav>
    <div class="dropdown">
      <button class="btn">الأقسام ⬇️</button>
      <div class="dropdown-content">
        <a href="phones.php">الهواتف 📱</a>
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
  <h2>الإكسسوارات 🎧</h2>
  <div class="products">
    <?php if($res->num_rows): while($p=$res->fetch_assoc()): ?>
      <div class="card">
        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <div class="price"><?= htmlspecialchars($p['price']) ?>د.ع</div>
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
