<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "win";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Database Error");
$conn->set_charset("utf8mb4");

$res = $conn->query("SELECT * FROM users ORDER BY id ASC");
$participants = [];
if ($res) {
    while ($row = $res->fetch_assoc()) $participants[] = $row;
}

$winner = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pick_winner']) && count($participants) > 0) {
    $winner = $participants[array_rand($participants)];
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>سحب سعود التركي  </title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#050509;
  --gold:#f5c451;
  --gold-soft:#f1d28a;
  --muted:#9ca3af;
}
body{
  background:radial-gradient(circle at top,#111827,#020617);
  color:#f9fafb;
  font-family:'Tajawal',sans-serif;
}
.wrap{max-width:1100px;margin:32px auto;}
.panel{
  background:radial-gradient(circle at top,#020617,#020617 40%,#000 100%);
  border-radius:20px;
  border:1px solid rgba(245,196,81,0.25);
  box-shadow:0 24px 70px rgba(0,0,0,0.9);
  padding:24px;
}
.counter-wrap{
  display:flex;justify-content:center;align-items:center;margin-top:10px;margin-bottom:18px;
}
.circle-outer{
  width:280px;height:280px;border-radius:50%;position:relative;
  display:flex;align-items:center;justify-content:center;
}
.ring{
  position:absolute;inset:0;border-radius:50%;
  border:12px solid rgba(245,196,81,0.18);
  box-shadow:0 0 40px rgba(245,196,81,0.35);
  animation:spin 6s linear infinite;
}
.counter{
  width:220px;height:220px;border-radius:50%;
  border:8px solid var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-size:70px;font-weight:800;
  background:radial-gradient(circle,#1f2937,#020617);
  color:#fefce8;
  text-shadow:0 0 18px rgba(245,196,81,0.8);
}
@keyframes spin{
  from{transform:rotate(0deg);}
  to{transform:rotate(360deg);}
}
.btn-gold{
  background:linear-gradient(120deg,#f5c451,#f97316);
  border:none;
  color:#111827;
  font-weight:700;
}
.btn-gold:hover{filter:brightness(1.05);}
.btn-outline-gold{
  border:1px solid var(--gold);
  color:var(--gold-soft);
}
.btn-outline-gold:hover{
  background:rgba(245,196,81,0.1);
}
.muted{color:var(--muted);}
.winner-card{
  margin-top:18px;
  border-radius:14px;
  border:1px solid rgba(245,196,81,0.3);
  background:radial-gradient(circle at top,#111827,#020617);
  padding:18px;
}
.participants{
  max-height:260px;
  overflow:auto;
  background:rgba(15,23,42,0.7);
  border-radius:12px;
  border:1px solid rgba(148,163,184,0.35);
}
.participants-item{
  border-bottom:1px solid rgba(148,163,184,0.2);
  padding:6px 0;
}
</style>
</head>
<body>

<div class="container wrap">
  <div class="panel text-center">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <a href="index.php" class="btn btn-outline-gold btn-sm">⬅ الرجوع لصفحة التسجيل</a>
      <div>
        <h2 class="mb-0"> اربح مع سعود </h2>
        <div class="muted">سيتم الاعلان عن الفائز بمجرد ضغط الزر </div>
      </div>
      <div style="width:120px"></div>
    </div>

    <div class="counter-wrap">
      <div class="circle-outer">
        <div class="ring"></div>
        <div id="counter" class="counter">0</div>
      </div>
    </div>

    <div class="mb-3">
      <button id="startBtn" class="btn btn-gold btn-lg me-2">بدء العد (1 → 100)</button>
      <form method="post" style="display:inline">
        <button id="pickBtn" name="pick_winner" class="btn btn-success btn-lg" style="display:none">اختيار الفائز</button>
      </form>
      <button id="resetBtn" class="btn btn-outline-gold btn-lg ms-2" style="display:none">إعادة السحب</button>
    </div>

    <?php if ($winner): ?>
      <div class="winner-card">
        <h3 class="mb-1">🎊 الفائز في هذا السحب 🎊</h3>
        <h2 class="mb-0"><?php echo htmlspecialchars($winner['firstname'].' '.$winner['lastname']); ?></h2>
        <p class="muted mb-0"><?php echo htmlspecialchars($winner['email']); ?></p>
      </div>
    <?php endif; ?>

    <div class="row mt-4 g-3 text-start">
      <div class="col-md-6">
        <h6>قائمة المشاركين (<?php echo count($participants); ?>)</h6>
        <div class="participants p-3">
          <?php if (!count($participants)): ?>
            <p class="muted mb-0">لا يوجد مشاركين بعد. قم بالتسجيل من صفحة التسجيل.</p>
          <?php else: ?>
            <?php foreach ($participants as $p): ?>
              <div class="participants-item">
                <strong><?php echo htmlspecialchars($p['firstname'].' '.$p['lastname']); ?></strong><br>
                <small class="muted"><?php echo htmlspecialchars($p['email']); ?></small>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-md-6">
        <h6>تعليمات السحب</h6>
        <ul class="muted">
          <li>تأكد من وجود المشاركين قبل الضغط على اختيار الفائز.</li>
          <li>اضغط "بدء العد" ليبدأ العداد من 1 إلى 100.</li>
          <li>بعد انتهاء العداد يظهر زر "اختيار الفائز".</li>
          <li>يمكنك إعادة السحب بالضغط على "إعادة السحب".</li>
          <li>بأمكانك الرجوع الى خانه التسجيل عبر السهم اللذي في الاعلى.</li>
        </ul>
      </div>
    </div>

  </div>
</div>

<audio id="winSound" preload="auto">
  <source src="https://actions.google.com/sounds/v1/cartoon/clang_and_wobble.ogg" type="audio/ogg">
</audio>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

<script>
  
const counterEl = document.getElementById('counter');
const startBtn  = document.getElementById('startBtn');
const pickBtn   = document.getElementById('pickBtn');
const resetBtn  = document.getElementById('resetBtn');
const winSound  = document.getElementById('winSound');

startBtn.addEventListener('click', () => {
  let n = 0;
  counterEl.textContent = '0';
  startBtn.disabled = true;
  resetBtn.style.display = 'none';
  pickBtn.style.display = 'none';

  const interval = setInterval(() => {
    n++;
    counterEl.textContent = n;
    if (n >= 100) {
      clearInterval(interval);
      pickBtn.style.display = 'inline-block';
      startBtn.style.display = 'none';
      resetBtn.style.display = 'inline-block';
    }
  }, 30);
});

resetBtn.addEventListener('click', () => {
  counterEl.textContent = '0';
  startBtn.style.display = 'inline-block';
  startBtn.disabled = false;
  pickBtn.style.display = 'none';
  resetBtn.style.display = 'none';
});

<?php if ($winner): ?>
window.addEventListener('load', () => {
  try { winSound.play(); } catch(e){}
  const duration = 2 * 1000;
  const end = Date.now() + duration;
  (function frame() {
    confetti({ particleCount: 12, angle: 60, spread: 55, origin: { x: 0 } });
    confetti({ particleCount: 12, angle: 120, spread: 55, origin: { x: 1 } });
    if (Date.now() < end) requestAnimationFrame(frame);
  })();
});
<?php endif; ?>
</script>

</body>
</html>