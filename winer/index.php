<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "win";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Database Error");
$conn->set_charset("utf8mb4");

$firstname = $lastname = $email = "";
$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname  = trim($_POST['lastname'] ?? '');
    $email     = trim($_POST['email'] ?? '');

    if ($firstname === '') $errors['firstname'] = "الرجاء إدخال الاسم الأول";
    if ($lastname === '')  $errors['lastname']  = "الرجاء إدخال الاسم الأخير";
    if ($email === '')     $errors['email']     = "الرجاء إدخال البريد الإلكتروني";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors['email'] = "البريد الإلكتروني غير صالح";

    // هنا منع التكرار بالإيميل
    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors['email'] = "هذا البريد مسجل مسبقاً في السحب";
        }
        $check->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $firstname, $lastname, $email);
        if ($stmt->execute()) {
            header("Location: draw.php");
            exit;
        } else {
            $errors['general'] = "حدث خطأ أثناء التسجيل. حاول مرة أخرى.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title> مشروع: سعود صالح التركي  </title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#050509;
  --card:#0b0b12;
  --gold:#f5c451;
  --gold-soft:#f1d28a;
  --muted:#9ca3af;
}
body{
  background:radial-gradient(circle at top,#1a1a25,#050509);
  color:#f9fafb;
  font-family:'Tajawal',sans-serif;
}
.hero{max-width:1100px;margin:40px auto;}
.card-main{
  background:linear-gradient(145deg,#0b0b12,#050509);
  border-radius:18px;
  border:1px solid rgba(245,196,81,0.25);
  box-shadow:0 20px 60px rgba(0,0,0,0.8);
}
.card-side{
  background:radial-gradient(circle at top,#14141f,#050509);
  border-radius:18px;
  border:1px solid rgba(148,163,184,0.25);
}
.badge-logo{
  background:linear-gradient(120deg,#f5c451,#f97316);
  color:#111827;
  padding:6px 14px;
  border-radius:999px;
  font-weight:700;
  font-size:14px;
}
.title-main{
  font-size:28px;
  font-weight:700;
}
.rules .list-group-item{
  background:transparent;
  border-color:rgba(148,163,184,0.25);
  color:#e5e7eb;
}
.label{font-weight:600;color:#e5e7eb;}
.form-control{
  background:#020617;
  border:1px solid #4b5563;
  color:#f9fafb;
  height:48px;
}
.form-control:focus{
  border-color:var(--gold);
  box-shadow:0 0 0 0.15rem rgba(245,196,81,0.35);
}
.btn-gold{
  background:linear-gradient(120deg,#f5c451,#f97316);
  border:none;
  color:#111827;
  font-weight:700;
}
.btn-gold:hover{
  filter:brightness(1.05);
}
.link-draw{
  color:var(--gold-soft);
  text-decoration:none;
  font-weight:600;
}
.link-draw:hover{text-decoration:underline;}
.small-muted{color:var(--muted);font-size:13px;}
</style>
</head>
<body>

<div class="container hero">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card card-main p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div class="badge-logo mb-2">سحب مشروع الفائز</div>
            <h1 class="title-main mb-1"  
                style="
        color: #ffffff;
        font-weight: 600;
        font-size: 1.35rem;
        letter-spacing: 0.5px;
        margin-bottom: 1.2rem;
        text-shadow: 0 1px 3px rgba(0,0,0,0.25);
    ">
            برنامج اربح مع سعود</h1>
            <p class="small-muted mb-0">سجل بياناتك بدقة، وادخل السحب على الجائزة الكبرى.</p>
          </div>
        </div>

        <hr class="border-secondary">
<!--
        هذا كود تنسيق اللون الابيض-->
        <h5 class="mb-2"

          style="
        color: #ffffff;
        font-weight: 600;
        font-size: 1.35rem;
        letter-spacing: 0.5px;
        margin-bottom: 1.2rem;
        text-shadow: 0 1px 3px rgba(0,0,0,0.25);
    ">

            شروط المشاركة</h5>
        <ul class="list-group list-group-flush rules" align="right">
          <li class="list-group-item">يجب متابعة حساب كلية التقنيه للمشاركة في المسابقة</li>
          <li class="list-group-item">إعادة نشر الإعلان (ريتويت / مشاركة) شرط أساسي للدخول في السحب</li>
          <li class="list-group-item">وضع إعجاب على منشور المسابقة</li>
          <li class="list-group-item">يحق للإدارة استبعاد أي مشاركة مخالفة للشروط</li>
          <li class="list-group-item">يجب أن تكون المعلومات المقدمة صحيحة لضمان استلام الجائزة</li>
        </ul>

        <div class="mt-3">
          <a class="link-draw" href="draw.php">الانتقال مباشرة إلى صفحة السحب ⬅</a>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card card-side p-4">
<h5 class="text-center"
    style="
        color: #ffffff;
        font-weight: 600;
        font-size: 1.35rem;
        letter-spacing: 0.5px;
        margin-bottom: 1.2rem;
        text-shadow: 0 1px 3px rgba(0,0,0,0.25);
    ">
    سجل بياناتك للدخول في السحب
</h5>

        <?php if (!empty($errors['general'])): ?>
          <div class="alert alert-danger py-2"><?php echo $errors['general']; ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
          <div class="mb-3">
            <label class="label mb-1">الاسم الأول</label>
            <input name="firstname" class="form-control <?php echo isset($errors['firstname'])?'is-invalid':''; ?>" value="<?php echo htmlspecialchars($firstname); ?>">
            <?php if(isset($errors['firstname'])): ?><div class="invalid-feedback"><?php echo $errors['firstname']; ?></div><?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="label mb-1">الاسم الأخير</label>
            <input name="lastname" class="form-control <?php echo isset($errors['lastname'])?'is-invalid':''; ?>" value="<?php echo htmlspecialchars($lastname); ?>">
            <?php if(isset($errors['lastname'])): ?><div class="invalid-feedback"><?php echo $errors['lastname']; ?></div><?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="label mb-1">البريد الإلكتروني</label>
            <input name="email" type="email" class="form-control <?php echo isset($errors['email'])?'is-invalid':''; ?>" value="<?php echo htmlspecialchars($email); ?>">
            <?php if(isset($errors['email'])): ?><div class="invalid-feedback"><?php echo $errors['email']; ?></div><?php endif; ?>
          </div>

          <button class="btn btn-gold w-100 mt-2" type="submit">تسجيل في السحب</button>
        </form>

        <p class="text-center mt-3 small-muted">لن يتم قبول أكثر من تسجيل واحد لكل بريد إلكتروني.</p>
      </div>
    </div>
  </div>
</div>

</body>
</html>