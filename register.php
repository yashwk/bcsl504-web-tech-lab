<?php
$submitted = false;
$data = [];
$appId = '';
$timestamp = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $submitted = true;
    $appId = 'MVIT-' . date('Y') . '-' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);
    $timestamp = date('d M Y, h:i A');
    $fields = ['name', 'usn', 'email', 'phone', 'branch', 'semester', 'gender', 'address'];
    foreach ($fields as $field) {
        $data[$field] = htmlspecialchars(trim($_POST[$field] ?? ''), ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration Portal | BCSL504</title>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Segoe UI', system-ui, sans-serif;
      background: #f4f7f6;
      color: #1e293b;
    }
    .topbar {
      background: #0f172a;
      color: #5eead4;
      padding: 14px 28px;
      font-weight: 800;
      letter-spacing: 0.8px;
      font-size: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .topbar span.sub { color: #cbd5e1; font-weight: 500; font-size: 13px; }
    .wrapper {
      max-width: 980px;
      margin: 28px auto 40px;
      padding: 0 20px;
      display: grid;
      grid-template-columns: 1.05fr 0.95fr;
      gap: 24px;
      align-items: start;
    }
    .panel {
      background: #ffffff;
      border-top: 6px solid #0f766e;
      border-radius: 10px;
      padding: 26px 28px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    }
    h2 {
      margin: 0 0 6px;
      font-size: 20px;
      color: #0f172a;
    }
    .hint {
      margin: 0 0 18px;
      font-size: 13px;
      color: #475569;
    }
    label {
      display: block;
      margin-top: 12px;
      font-size: 13px;
      font-weight: 700;
      color: #0f766e;
    }
    input, select, textarea {
      width: 100%;
      margin-top: 5px;
      padding: 9px 11px;
      border: 1.5px solid #cbd5e1;
      border-radius: 7px;
      font-size: 14px;
      font-family: inherit;
      outline: none;
      transition: border-color 0.2s;
    }
    input:focus, select:focus, textarea:focus {
      border-color: #0f766e;
    }
    .row-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .error-banner {
      display: none;
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #991b1b;
      padding: 10px 12px;
      border-radius: 7px;
      font-size: 13px;
      margin-top: 14px;
    }
    button[type="submit"] {
      width: 100%;
      margin-top: 18px;
      padding: 12px;
      background: #0f766e;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
    }
    button[type="submit"]:hover { background: #115e59; }
    .badge {
      background: #ecfdf5;
      border: 1px solid #a7f3d0;
      color: #065f46;
      padding: 12px 14px;
      border-radius: 8px;
      margin-bottom: 16px;
      font-size: 13.5px;
    }
    .badge strong { display: block; font-size: 15px; margin-bottom: 2px; }
    .receipt-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13.5px;
    }
    .receipt-table td {
      padding: 9px 10px;
      border-bottom: 1px solid #e2e8f0;
    }
    .receipt-table td.key {
      width: 36%;
      font-weight: 700;
      color: #0f766e;
      background: #f0fdfa;
    }
    .meta-note {
      margin-top: 14px;
      font-size: 12px;
      color: #64748b;
    }
  </style>
</head>
<body>
  <div class="topbar">
    <span>SIR MVIT // STUDENT PORTAL</span>
    <span class="sub">Course Registration System (PHP + jQuery)</span>
  </div>

  <div class="wrapper">
    <div class="panel">
      <h2>Online Registration Form</h2>
      <p class="hint">Complete the form below and submit to generate your formatted receipt.</p>

      <form id="regForm" method="POST" action="" novalidate>
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="e.g. Kuruva Yashwanth Kumar" required>

        <div class="row-2">
          <div>
            <label for="usn">USN</label>
            <input type="text" id="usn" name="usn" placeholder="e.g. 1MV24CS094" required>
          </div>
          <div>
            <label for="semester">Semester</label>
            <select id="semester" name="semester" required>
              <option value="">Select</option>
              <option value="3rd Semester">3rd Semester</option>
              <option value="5th Semester" selected>5th Semester</option>
              <option value="7th Semester">7th Semester</option>
            </select>
          </div>
        </div>

        <div class="row-2">
          <div>
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="student@example.com" required>
          </div>
          <div>
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" placeholder="10-digit mobile" required>
          </div>
        </div>

        <div class="row-2">
          <div>
            <label for="branch">Branch</label>
            <select id="branch" name="branch" required>
              <option value="CSE">Computer Science (CSE)</option>
              <option value="ISE">Information Science (ISE)</option>
              <option value="AIML">AI &amp; ML</option>
              <option value="ECE">Electronics (ECE)</option>
            </select>
          </div>
          <div>
            <label for="gender">Gender</label>
            <select id="gender" name="gender" required>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>

        <label for="address">Residential Address</label>
        <textarea id="address" name="address" rows="3" placeholder="Enter your address" required></textarea>

        <div class="error-banner" id="errorBanner"></div>
        <button type="submit" name="submit">Submit Application</button>
      </form>
    </div>

    <div class="panel">
      <h2>Submission Receipt</h2>
      <p class="hint">Server-side PHP output rendered securely after POST validation.</p>

      <?php if ($submitted): ?>
        <div class="badge">
          <strong>Application Submitted Successfully</strong>
          Reference ID: <?= $appId ?> &middot; <?= $timestamp ?>
        </div>
        <table class="receipt-table">
          <tr><td class="key">Full Name</td><td><?= $data['name'] ?></td></tr>
          <tr><td class="key">USN</td><td><?= $data['usn'] ?></td></tr>
          <tr><td class="key">Email</td><td><?= $data['email'] ?></td></tr>
          <tr><td class="key">Phone</td><td><?= $data['phone'] ?></td></tr>
          <tr><td class="key">Branch</td><td><?= $data['branch'] ?></td></tr>
          <tr><td class="key">Semester</td><td><?= $data['semester'] ?></td></tr>
          <tr><td class="key">Gender</td><td><?= $data['gender'] ?></td></tr>
          <tr><td class="key">Address</td><td><?= $data['address'] ?></td></tr>
        </table>
        <p class="meta-note">Values sanitized using PHP <code>htmlspecialchars()</code> prior to output.</p>
      <?php else: ?>
        <p class="hint" style="padding:18px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:8px;">
          No submission received yet. Fill out the form and click <strong>Submit Application</strong>
          to display the formatted confirmation card here.
        </p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    $(function () {
      $("#regForm").on("submit", function (e) {
        const name = $("#name").val().trim();
        const usn = $("#usn").val().trim().toUpperCase();
        const email = $("#email").val().trim();
        const phone = $("#phone").val().trim();
        const address = $("#address").val().trim();
        let error = "";

        if (!name || !address) {
          error = "Name and address are required.";
        } else if (!/^1MV\d{2}[A-Z]{2}\d{3}$/.test(usn)) {
          error = "Enter a valid Sir MVIT USN (for example, 1MV24CS094).";
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          error = "Enter a valid email address.";
        } else if (!/^\d{10}$/.test(phone)) {
          error = "Enter a valid 10-digit numeric phone number.";
        }

        if (error) {
          e.preventDefault();
          $("#errorBanner").text(error).slideDown(150);
        } else {
          $("#errorBanner").hide();
        }
      });
    });
  </script>
</body>
</html>
